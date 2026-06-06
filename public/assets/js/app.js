/* ============================================
   TrackMyLGA - Client-side Application Logic
   Vanilla JavaScript - No dependencies
   ============================================ */

const app = {
    currentLGA: null,
    currentProject: null,
    lgas: [],
    projects: [],

    // Initialize application
    init() {
        this.attachEventListeners();
        this.loadLGAs();
        this.checkDatabase();
    },

    // Attach global event listeners
    attachEventListeners() {
        // Filter tabs
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('tab-btn')) {
                this.filterProjects(e.target.dataset.filter);
            }
        });

        // File upload drag-and-drop
        const fileInput = document.getElementById('file-input');
        if (fileInput) {
            const fileLabel = fileInput.parentElement;
            fileLabel.addEventListener('dragover', (e) => {
                e.preventDefault();
                fileLabel.classList.add('dragging');
            });
            fileLabel.addEventListener('dragleave', () => {
                fileLabel.classList.remove('dragging');
            });
            fileLabel.addEventListener('drop', (e) => {
                e.preventDefault();
                fileLabel.classList.remove('dragging');
                fileInput.files = e.dataTransfer.files;
                this.handleFileSelect();
            });
        }
    },

    // Check database connection
    async checkDatabase() {
        try {
            const response = await fetch('/api/check-db', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            });
            const data = await response.json();
            if (!data.success) {
                console.error('Database check failed');
            }
        } catch (error) {
            console.error('Database connection error:', error);
        }
    },

    // Load all LGAs
    async loadLGAs() {
        const lgaList = document.getElementById('lga-list');
        lgaList.classList.add('loading');

        try {
            const response = await fetch('/api/lgas');
            const data = await response.json();

            if (data.success) {
                this.lgas = data.data;
                this.renderLGAs();
            } else {
                this.showError(lgaList, 'Failed to load LGAs');
            }
        } catch (error) {
            console.error('Error loading LGAs:', error);
            this.showError(lgaList, 'Network error loading LGAs');
        }

        lgaList.classList.remove('loading');
    },

    // Render LGA list
    renderLGAs() {
        const lgaList = document.getElementById('lga-list');
        const currencyFormatter = new Intl.NumberFormat('en-NG', {
            style: 'currency',
            currency: 'NGN',
            minimumFractionDigits: 0
        });

        lgaList.innerHTML = this.lgas.map(lga => `
            <div class="lga-card" onclick="app.selectLGA(${lga.id}, '${lga.name}')">
                <div class="lga-name">${this.escapeHtml(lga.name)}</div>
                <div class="lga-info">
                    <span>${lga.state}</span> • 
                    <span>${lga.project_count || 0} projects</span>
                </div>
                <div class="lga-budget">
                    <div class="lga-budget-label">Budget Allocation</div>
                    <div class="lga-budget-amount">${currencyFormatter.format(lga.budget_allocation)}</div>
                </div>
            </div>
        `).join('');
    },

    // Select an LGA and load its projects
    async selectLGA(lga_id, lga_name) {
        this.currentLGA = lga_id;
        document.getElementById('lga-title').textContent = lga_name;
        this.showProjects();
        await this.loadProjects(lga_id);
    },

    // Load projects for selected LGA
    async loadProjects(lga_id) {
        const projectsList = document.getElementById('projects-list');
        projectsList.classList.add('loading');

        try {
            const response = await fetch(`/api/projects?lga_id=${lga_id}`);
            const data = await response.json();

            if (data.success) {
                this.projects = data.data;
                this.renderProjects(this.projects);
            } else {
                this.showError(projectsList, 'Failed to load projects');
            }
        } catch (error) {
            console.error('Error loading projects:', error);
            this.showError(projectsList, 'Network error loading projects');
        }

        projectsList.classList.remove('loading');
    },

    // Render projects list
    renderProjects(projects) {
        const projectsList = document.getElementById('projects-list');
        const currencyFormatter = new Intl.NumberFormat('en-NG', {
            style: 'currency',
            currency: 'NGN',
            minimumFractionDigits: 0
        });

        if (projects.length === 0) {
            projectsList.innerHTML = '<p class="text-center">No projects found</p>';
            return;
        }

        projectsList.innerHTML = projects.map(project => {
            const statusClass = `status-${project.status.toLowerCase().replace(' ', '-')}`;
            const startDate = project.start_date ? new Date(project.start_date).toLocaleDateString() : 'TBD';
            const endDate = project.expected_completion ? new Date(project.expected_completion).toLocaleDateString() : 'TBD';

            return `
                <div class="project-card" onclick="app.selectProject(${project.id})">
                    <div class="project-header">
                        <div class="project-title">${this.escapeHtml(project.title)}</div>
                        <span class="project-status ${statusClass}">${project.status}</span>
                    </div>
                    <div class="project-category">${this.escapeHtml(project.category)}</div>
                    <div class="project-budget">${currencyFormatter.format(project.allocated_budget)}</div>
                    <div class="project-dates">
                        ${startDate} - ${endDate}
                    </div>
                    <div class="project-description">${this.truncateText(project.description, 100)}</div>
                    <div class="project-footer">
                        <span>${project.photo_count || 0} photos</span>
                        <span>→</span>
                    </div>
                </div>
            `;
        }).join('');
    },

    // Filter projects by status
    filterProjects(filter) {
        // Update active tab
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.filter === filter);
        });

        // Filter and render
        const filtered = filter 
            ? this.projects.filter(p => p.status === filter)
            : this.projects;
        
        this.renderProjects(filtered);
    },

    // Select a project and show details
    async selectProject(project_id) {
        const project = this.projects.find(p => p.id === project_id);
        if (!project) return;

        this.currentProject = project_id;
        this.showProjectDetail();
        await this.loadProjectDetails(project_id);
    },

    // Load detailed project information and photos
    async loadProjectDetails(project_id) {
        const projectDetail = document.getElementById('project-detail');
        projectDetail.innerHTML = '<p class="loading-text">Loading project details...</p>';

        try {
            // Fetch project photos
            const response = await fetch(`/api/photos?project_id=${project_id}`);
            const data = await response.json();

            const project = this.projects.find(p => p.id === project_id);
            if (!project) return;

            const currencyFormatter = new Intl.NumberFormat('en-NG', {
                style: 'currency',
                currency: 'NGN',
                minimumFractionDigits: 0
            });

            const statusClass = `status-${project.status.toLowerCase().replace(' ', '-')}`;
            const startDate = project.start_date ? new Date(project.start_date).toLocaleDateString() : 'TBD';
            const endDate = project.expected_completion ? new Date(project.expected_completion).toLocaleDateString() : 'TBD';

            let photoGallery = '';
            if (data.success && data.data.length > 0) {
                photoGallery = `
                    <div class="photo-gallery">
                        <h3>Project Photos (${data.data.length})</h3>
                        <div class="gallery-grid">
                            ${data.data.map(photo => `
                                <div class="photo-item" onclick="app.viewPhoto('${this.escapeHtml(photo.file_path)}')">
                                    <img src="/uploads/thumbnails/${this.escapeHtml(photo.thumbnail_path)}" alt="Project photo">
                                    <div class="photo-item-meta">
                                        ${new Date(photo.submission_date).toLocaleDateString()}
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                `;
            }

            projectDetail.innerHTML = `
                <div class="project-detail-header">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <div>
                            <h2>${this.escapeHtml(project.title)}</h2>
                            <span class="project-status ${statusClass}">${project.status}</span>
                        </div>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <div class="project-category">${this.escapeHtml(project.category)}</div>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <h3>Budget Allocation</h3>
                        <p style="font-size: 1.5rem; color: #10b981; font-weight: 600;">
                            ${currencyFormatter.format(project.allocated_budget)}
                        </p>
                    </div>
                    <div style="margin-bottom: 1rem;">
                        <h3>Timeline</h3>
                        <p>Start: ${startDate}</p>
                        <p>Expected Completion: ${endDate}</p>
                    </div>
                    <div>
                        <h3>Description</h3>
                        <p>${this.escapeHtml(project.description)}</p>
                    </div>
                </div>

                ${photoGallery}

                <div class="upload-form">
                    <h3>Submit Project Status Photo</h3>
                    <p>Help us track project progress by uploading a photo of the current status.</p>
                    
                    <div class="form-group">
                        <div class="file-input-wrapper">
                            <label for="file-input" class="file-input-label">
                                <div>📷 Tap to select or drag a photo</div>
                                <div class="file-name" id="file-name"></div>
                            </label>
                            <input type="file" id="file-input" accept="image/*" onchange="app.handleFileSelect()">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Photo Description (optional)</label>
                        <textarea id="description" placeholder="e.g., Foundation work ongoing, good progress..."></textarea>
                    </div>

                    <button class="btn btn-primary" onclick="app.uploadPhoto(${project_id})">
                        Upload Photo
                    </button>
                </div>
            `;

            // Re-attach file input listeners
            const fileInput = document.getElementById('file-input');
            if (fileInput) {
                const fileLabel = fileInput.parentElement.querySelector('.file-input-label');
                fileLabel.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    fileLabel.classList.add('dragging');
                });
                fileLabel.addEventListener('dragleave', () => {
                    fileLabel.classList.remove('dragging');
                });
                fileLabel.addEventListener('drop', (e) => {
                    e.preventDefault();
                    fileLabel.classList.remove('dragging');
                    fileInput.files = e.dataTransfer.files;
                    app.handleFileSelect();
                });
            }
        } catch (error) {
            console.error('Error loading project details:', error);
            projectDetail.innerHTML = '<p class="alert alert-error">Error loading project details</p>';
        }
    },

    // Handle file selection
    handleFileSelect() {
        const fileInput = document.getElementById('file-input');
        const fileName = document.getElementById('file-name');
        
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            const maxSize = 5 * 1024 * 1024; // 5MB
            
            if (file.size > maxSize) {
                fileName.textContent = 'File too large (max 5MB)';
                fileInput.value = '';
                return;
            }
            
            fileName.textContent = file.name;
        }
    },

    // Upload photo
    async uploadPhoto(project_id) {
        const fileInput = document.getElementById('file-input');
        const description = document.getElementById('description').value;

        if (!fileInput.files.length) {
            this.showAlert('Please select a photo', 'error');
            return;
        }

        const formData = new FormData();
        formData.append('photo', fileInput.files[0]);
        formData.append('project_id', project_id);
        formData.append('description', description);
        formData.append('csrf_token', csrfToken);

        try {
            const response = await fetch('/api/photos/upload', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                this.showAlert('Photo uploaded successfully!', 'success');
                fileInput.value = '';
                document.getElementById('file-name').textContent = '';
                document.getElementById('description').value = '';
                // Reload project details
                await this.loadProjectDetails(project_id);
            } else {
                this.showAlert(data.error || 'Upload failed', 'error');
            }
        } catch (error) {
            console.error('Upload error:', error);
            this.showAlert('Network error during upload', 'error');
        }
    },

    // View photo in modal/lightbox
    viewPhoto(filename) {
        // Simple implementation - could be expanded with modal
        window.open(`/uploads/${filename}`, '_blank');
    },

    // Navigation helpers
    showLGAs() {
        this.switchView('lga-view');
        this.currentLGA = null;
    },

    showProjects() {
        this.switchView('projects-view');
    },

    showProjectDetail() {
        this.switchView('project-detail-view');
    },

    switchView(viewId) {
        document.querySelectorAll('.view').forEach(view => {
            view.classList.remove('active');
        });
        document.getElementById(viewId).classList.add('active');
        window.scrollTo(0, 0);
    },

    // Utility functions
    escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    },

    truncateText(text, length) {
        if (!text) return '';
        return text.length > length ? text.substring(0, length) + '...' : text;
    },

    showError(container, message) {
        container.innerHTML = `<p class="alert alert-error">${message}</p>`;
    },

    showAlert(message, type = 'info') {
        const alert = document.createElement('div');
        alert.className = `alert alert-${type}`;
        alert.textContent = message;
        document.body.insertBefore(alert, document.body.firstChild);
        
        setTimeout(() => {
            alert.remove();
        }, 5000);
    }
};

// Initialize app when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => app.init());
} else {
    app.init();
}
