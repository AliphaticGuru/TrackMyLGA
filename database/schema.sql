-- TrackMyLGA Database Schema

-- LGA (Local Government Areas) table
CREATE TABLE IF NOT EXISTS lgas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL UNIQUE,
    state VARCHAR(255) NOT NULL,
    budget_allocation DECIMAL(15, 2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Projects table
CREATE TABLE IF NOT EXISTS projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    lga_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL, -- e.g., 'Road', 'School', 'Clinic', 'Water'
    allocated_budget DECIMAL(15, 2) NOT NULL,
    start_date DATE,
    expected_completion DATE,
    status VARCHAR(50) DEFAULT 'Planned', -- 'Planned', 'In Progress', 'Completed', 'Abandoned'
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (lga_id) REFERENCES lgas(id) ON DELETE CASCADE
);

-- Project photos table (for citizen submissions)
CREATE TABLE IF NOT EXISTS project_photos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    project_id INT NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    thumbnail_path VARCHAR(500),
    file_size INT,
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    session_id VARCHAR(255), -- Anonymous session tracking
    description TEXT,
    verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
);

-- Budget allocations history
CREATE TABLE IF NOT EXISTS budget_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    lga_id INT NOT NULL,
    allocated_amount DECIMAL(15, 2) NOT NULL,
    fiscal_year INT,
    allocation_date DATE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lga_id) REFERENCES lgas(id) ON DELETE CASCADE
);

-- Create indexes for better query performance
CREATE INDEX idx_lga_state ON lgas(state);
CREATE INDEX idx_projects_lga ON projects(lga_id);
CREATE INDEX idx_photos_project ON project_photos(project_id);
CREATE INDEX idx_photos_session ON project_photos(session_id);
CREATE INDEX idx_budget_lga_year ON budget_history(lga_id, fiscal_year);
