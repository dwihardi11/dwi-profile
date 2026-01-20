<?php require_once 'views/layouts/header.php'; ?>

<!-- Page Header -->
<section class="page-header" id="projects">
    <div class="page-header-overlay"></div>
    <div class="container">
        <div class="page-header-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Projects</li>
                </ol>
            </nav>
            <h1 class="page-title">Projects Portfolio</h1>
            <p class="page-description">Showcase of my recent work and achievements</p>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section class="projects-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="section-subtitle">My Work</h6>
            <h2 class="section-title">Featured Projects</h2>
            <p class="section-text">A collection of projects that demonstrate my skills and expertise</p>
        </div>

        <!-- Project Filter -->
        <div class="project-filter mb-5">
            <button class="filter-btn active" data-filter="all">
                <i class="bi bi-grid-fill me-2"></i>All Projects
            </button>
            <button class="filter-btn" data-filter="web">
                <i class="bi bi-globe me-2"></i>Web Applications
            </button>
            <button class="filter-btn" data-filter="mobile">
                <i class="bi bi-phone me-2"></i>Mobile Apps
            </button>
            <button class="filter-btn" data-filter="ecommerce">
                <i class="bi bi-cart me-2"></i>E-Commerce
            </button>
        </div>

        <?php if (!empty($projects)): ?>
            <div class="row g-4" id="projectsGrid">
                <?php foreach ($projects as $project): ?>
                    <div class="col-lg-4 col-md-6 project-item"
                         data-category="<?php echo strtolower(str_replace(' ', '-', $project['category'])); ?>">
                        <div class="project-card glossy-card">
                            <div class="project-image-wrapper">
                                <?php if ($project['image']): ?>
                                    <img src="assets/img/projects/<?php echo htmlspecialchars($project['image']); ?>"
                                         alt="<?php echo htmlspecialchars($project['title']); ?>"
                                         class="project-img img-fluid">
                                <?php else: ?>
                                    <div class="project-placeholder">
                                        <i class="bi bi-image"></i>
                                        <span>No Image</span>
                                    </div>
                                <?php endif; ?>
                                <div class="project-overlay">
                                    <div class="project-actions">
                                        <?php if ($project['project_url']): ?>
                                            <a href="<?php echo htmlspecialchars($project['project_url']); ?>"
                                               target="_blank"
                                               class="btn btn-light btn-sm"
                                               title="View Live">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($project['github_url']): ?>
                                            <a href="<?php echo htmlspecialchars($project['github_url']); ?>"
                                               target="_blank"
                                               class="btn btn-dark btn-sm"
                                               title="View on GitHub">
                                                <i class="bi bi-github"></i>
                                            </a>
                                        <?php endif; ?>
                                        <button class="btn btn-primary btn-sm project-detail-btn"
                                                data-project-id="<?php echo $project['id']; ?>"
                                                title="View Details">
                                            <i class="bi bi-info-circle"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="project-content">
                                <div class="project-meta">
                                    <span class="project-category-badge">
                                        <i class="bi bi-tag-fill me-1"></i>
                                        <?php echo htmlspecialchars($project['category']); ?>
                                    </span>
                                </div>
                                <h3 class="project-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                                <p class="project-description">
                                    <?php echo substr(htmlspecialchars($project['description']), 0, 120) . '...'; ?>
                                </p>
                                <?php if ($project['technologies']): ?>
                                    <div class="project-technologies">
                                        <?php
                                        $techs = explode(',', $project['technologies']);
                                        foreach (array_slice($techs, 0, 4) as $tech):
                                        ?>
                                            <span class="tech-badge">
                                                <?php echo htmlspecialchars(trim($tech)); ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle me-2"></i>
                No projects found in the database.
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section py-5 bg-light">
    <div class="container">
        <div class="cta-card glossy-card">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="cta-title mb-3">Have a Project in Mind?</h2>
                    <p class="cta-text mb-0">
                        Let's discuss how I can help bring your ideas to life with my expertise.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="index.php?page=contact" class="btn btn-primary btn-lg glossy-btn">
                        <i class="bi bi-chat-dots me-2"></i>Get In Touch
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Project Detail Modal -->
<div class="modal fade" id="projectDetailModal" tabindex="-1" aria-labelledby="projectDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectDetailModalLabel">Project Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="projectDetailContent">
                <!-- Project details will be loaded here via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-2"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Project Filter Functionality
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const projectItems = document.querySelectorAll('.project-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');

            const filter = this.getAttribute('data-filter');

            projectItems.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'translateY(0)';
                    }, 50);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        });
    });

    // Project Detail Modal
    const detailBtns = document.querySelectorAll('.project-detail-btn');
    const modal = new bootstrap.Modal(document.getElementById('projectDetailModal'));

    detailBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const projectId = this.getAttribute('data-project-id');
            loadProjectDetails(projectId);
        });
    });

    function loadProjectDetails(projectId) {
        // In a real application, you would fetch this data via AJAX
        // For now, we'll use a placeholder
        const content = document.getElementById('projectDetailContent');
        content.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3">Loading project details...</p>
            </div>
        `;

        // Simulate AJAX call
        setTimeout(() => {
            // You can implement actual AJAX call here
            content.innerHTML = `
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Project detail functionality requires AJAX implementation.
                    <br><br>
                    Project ID: <strong>${projectId}</strong>
                </div>
            `;
        }, 500);

        modal.show();
    }
});
</script>

<?php require_once 'views/layouts/footer.php'; ?>
