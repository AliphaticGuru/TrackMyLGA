<?php
/**
 * Main Dashboard Page
 * This template is included by public/index.php after application bootstrap.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo APP_DESCRIPTION; ?>">
    <title><?php echo APP_NAME; ?> - Local Government Transparency</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div id="app">
        <!-- Header -->
        <header class="header">
            <div class="container">
                <h1 class="logo"><?php echo APP_NAME; ?></h1>
                <p class="subtitle">Local Governance Transparency Portal</p>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main">
            <!-- View: LGA Selection -->
            <section id="lga-view" class="view active">
                <div class="container">
                    <h2>Select Your Local Government Area</h2>
                    <div id="lga-list" class="lga-list loading">
                        <p class="loading-text">Loading LGAs...</p>
                    </div>
                </div>
            </section>

            <!-- View: Projects -->
            <section id="projects-view" class="view">
                <div class="container">
                    <button class="btn-back" onclick="app.showLGAs()">← Back to LGAs</button>
                    <h2 id="lga-title">Projects</h2>
                    
                    <div class="filter-tabs">
                        <button class="tab-btn active" data-filter="">All Projects</button>
                        <button class="tab-btn" data-filter="In Progress">In Progress</button>
                        <button class="tab-btn" data-filter="Completed">Completed</button>
                    </div>

                    <div id="projects-list" class="projects-list loading">
                        <p class="loading-text">Loading projects...</p>
                    </div>
                </div>
            </section>

            <!-- View: Project Detail -->
            <section id="project-detail-view" class="view">
                <div class="container">
                    <button class="btn-back" onclick="app.showProjects()">← Back to Projects</button>
                    <div id="project-detail" class="project-detail">
                        <!-- Project details will be loaded here -->
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="footer">
            <div class="container">
                <p>&copy; 2024 <?php echo APP_NAME; ?>. All rights reserved.</p>
                <p class="privacy-note">Your submissions are anonymous and secure.</p>
            </div>
        </footer>
    </div>

    <!-- CSRF Token (hidden) -->
    <script>
        const csrfToken = '<?php echo AppSession::csrf_token(); ?>';
        const sessionId = '<?php echo AppSession::getSessionId(); ?>';
    </script>

    <script src="/assets/js/app.js"></script>
</body>
</html>
