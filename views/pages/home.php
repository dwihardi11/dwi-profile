<?php require_once 'views/layouts/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section" id="home">
    <div class="hero-background">
        <div class="hero-overlay"></div>
    </div>
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-8">
                <div class="hero-content">
                    <div class="hero-badge mb-3">
                        <i class="bi bi-circle-fill text-primary me-2"></i>
                        Available for Freelance
                    </div>
                    <h1 class="hero-title mb-4">
                        Hi, I'm <span class="text-primary">Dwi Hardiansyah</span>
                    </h1>
                    <h2 class="hero-subtitle mb-4">
                        Professional <span class="typewriter"></span>
                    </h2>
                    <p class="hero-text mb-5">
                        I specialize in building elegant, efficient, and user-friendly web applications
                        using modern technologies. Passionate about clean code, innovative solutions,
                        and delivering exceptional user experiences.
                    </p>
                    <div class="hero-buttons">
                        <a href="index.php?page=projects" class="btn btn-primary btn-lg glossy-btn me-3">
                            <i class="bi bi-briefcase me-2"></i>View My Work
                        </a>
                        <a href="index.php?page=contact" class="btn btn-outline-light btn-lg me-3">
                            <i class="bi bi-envelope me-2"></i>Contact Me
                        </a>
                        <a href="assets/cv/Dwi-Hardiansyah-CV.pdf" class="btn btn-outline-light btn-lg" download>
                            <i class="bi bi-download me-2"></i>Download CV
                        </a>
                    </div>
                    <div class="hero-social mt-5">
                        <a href="https://github.com/dwihardiansyah" target="_blank" class="social-icon">
                            <i class="bi bi-github"></i>
                        </a>
                        <a href="https://linkedin.com/in/dwihardiansyah" target="_blank" class="social-icon">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a href="https://twitter.com/dwihardiansyah" target="_blank" class="social-icon">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="https://instagram.com/dwihardiansyah" target="_blank" class="social-icon">
                            <i class="bi bi-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block">
                <div class="hero-image-wrapper">
                    <div class="hero-image">
                        <div class="hero-image-inner">
                            <img src="assets/img/profile/dwi-hardiansyah.jpg" alt="Dwi Hardiansyah" class="img-fluid">
                        </div>
                    </div>
                    <div class="hero-card card-1">
                        <i class="bi bi-code-slash"></i>
                        <span>5+ Years</span>
                        <small>Experience</small>
                    </div>
                    <div class="hero-card card-2">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>50+</span>
                        <small>Projects</small>
                    </div>
                    <div class="hero-card card-3">
                        <i class="bi bi-emoji-smile"></i>
                        <span>30+</span>
                        <small>Clients</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-scroll">
        <a href="#about" class="scroll-indicator">
            <span></span>
            <span></span>
            <span></span>
        </a>
    </div>
</section>

<!-- Quick Stats Section -->
<section class="stats-section py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="stat-card glossy-card">
                    <div class="stat-icon">
                        <i class="bi bi-briefcase-fill"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" data-target="50">0</h3>
                        <p class="stat-label">Projects Completed</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card glossy-card">
                    <div class="stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" data-target="30">0</h3>
                        <p class="stat-label">Happy Clients</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card glossy-card">
                    <div class="stat-icon">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" data-target="5">0</h3>
                        <p class="stat-label">Years Experience</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-card glossy-card">
                    <div class="stat-icon">
                        <i class="bi bi-award-fill"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number" data-target="15">0</h3>
                        <p class="stat-label">Awards Won</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects Section -->
<section class="featured-projects-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="section-subtitle">My Work</h6>
            <h2 class="section-title">Featured Projects</h2>
            <p class="section-text">Here are some of my recent projects that showcase my skills</p>
        </div>

        <div class="row g-4">
            <?php
            $featuredProjects = array_slice($projects, 0, 3);
            foreach ($featuredProjects as $project):
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="project-card glossy-card">
                    <div class="project-image">
                        <?php if ($project['image']): ?>
                            <img src="assets/img/projects/<?php echo htmlspecialchars($project['image']); ?>"
                                 alt="<?php echo htmlspecialchars($project['title']); ?>" class="img-fluid">
                        <?php else: ?>
                            <div class="project-placeholder">
                                <i class="bi bi-image"></i>
                            </div>
                        <?php endif; ?>
                        <div class="project-overlay">
                            <a href="index.php?page=projects" class="btn btn-light">
                                <i class="bi bi-arrow-right me-2"></i>View Details
                            </a>
                        </div>
                    </div>
                    <div class="project-content">
                        <div class="project-category">
                            <i class="bi bi-tag me-1"></i>
                            <?php echo htmlspecialchars($project['category']); ?>
                        </div>
                        <h3 class="project-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                        <p class="project-description">
                            <?php echo substr(htmlspecialchars($project['description']), 0, 100) . '...'; ?>
                        </p>
                        <?php if ($project['technologies']): ?>
                            <div class="project-technologies">
                                <?php
                                $techs = explode(',', $project['technologies']);
                                foreach (array_slice($techs, 0, 3) as $tech):
                                ?>
                                    <span class="tech-badge"><?php echo htmlspecialchars(trim($tech)); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <a href="index.php?page=projects" class="btn btn-primary btn-lg glossy-btn">
                View All Projects <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Skills Preview Section -->
<section class="skills-preview-section py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="skills-preview-content">
                    <h6 class="section-subtitle">My Expertise</h6>
                    <h2 class="section-title mb-4">Skills & Technologies</h2>
                    <p class="section-text mb-4">
                        I have expertise in various web technologies, from backend development
                        with PHP and MySQL to frontend with modern JavaScript frameworks.
                    </p>
                    <a href="index.php?page=skills" class="btn btn-primary btn-lg glossy-btn">
                        View All Skills <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="skills-preview-list">
                    <?php
                    $skillCount = 0;
                    foreach ($skills as $category => $categorySkills):
                        if ($skillCount >= 6) break;
                        foreach ($categorySkills as $skill):
                            if ($skillCount >= 6) break;
                    ?>
                    <div class="skill-preview-item">
                        <div class="skill-info">
                            <i class="<?php echo htmlspecialchars($skill['icon']); ?>"></i>
                            <span><?php echo htmlspecialchars($skill['name']); ?></span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar"
                                 style="width: <?php echo $skill['proficiency']; ?>%"
                                 data-bs-toggle="tooltip" data-bs-placement="top"
                                 title="<?php echo $skill['proficiency']; ?>%">
                            </div>
                        </div>
                    </div>
                    <?php
                        $skillCount++;
                        endforeach;
                    endforeach;
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5">
    <div class="container">
        <div class="cta-card glossy-card">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="cta-title mb-3">Let's Work Together!</h2>
                    <p class="cta-text mb-0">
                        Have a project in mind? Let's discuss how I can help bring your ideas to life.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <a href="index.php?page=contact" class="btn btn-light btn-lg">
                        <i class="bi bi-chat-dots me-2"></i>Get In Touch
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'views/layouts/footer.php'; ?>
