<?php require_once 'views/layouts/header.php'; ?>

<!-- Page Header -->
<section class="page-header" id="skills">
    <div class="page-header-overlay"></div>
    <div class="container">
        <div class="page-header-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Skills</li>
                </ol>
            </nav>
            <h1 class="page-title">Skills & Expertise</h1>
            <p class="page-description">My technical skills and competencies</p>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section class="skills-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="section-subtitle">What I Know</h6>
            <h2 class="section-title">Technical Skills</h2>
            <p class="section-text">Comprehensive skill set built over years of experience</p>
        </div>

        <?php if (!empty($skills)): ?>
            <?php foreach ($skills as $category => $categorySkills): ?>
                <div class="skill-category mb-5">
                    <div class="category-header mb-4">
                        <h3 class="category-title">
                            <i class="bi bi-folder-fill me-2"></i>
                            <?php echo isset($categories[$category]) ? $categories[$category] : ucfirst($category); ?>
                        </h3>
                    </div>

                    <div class="row g-4">
                        <?php foreach ($categorySkills as $skill): ?>
                            <div class="col-lg-6">
                                <div class="skill-card glossy-card">
                                    <div class="skill-header">
                                        <div class="skill-info">
                                            <?php if ($skill['icon']): ?>
                                                <i class="<?php echo htmlspecialchars($skill['icon']); ?> skill-icon"></i>
                                            <?php endif; ?>
                                            <h4 class="skill-name"><?php echo htmlspecialchars($skill['name']); ?></h4>
                                        </div>
                                        <span class="skill-percentage"><?php echo $skill['proficiency']; ?>%</span>
                                    </div>
                                    <div class="skill-progress">
                                        <div class="progress">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated"
                                                 role="progressbar"
                                                 style="width: <?php echo $skill['proficiency']; ?>%"
                                                 data-bs-toggle="tooltip"
                                                 title="<?php echo $skill['proficiency']; ?>% Proficiency">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info text-center">
                <i class="bi bi-info-circle me-2"></i>
                No skills found in the database.
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Tools & Technologies Section -->
<section class="tools-section py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="section-subtitle">What I Use</h6>
            <h2 class="section-title">Tools & Technologies</h2>
            <p class="section-text">Essential tools and technologies I work with daily</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="tool-card glossy-card">
                    <div class="tool-icon">
                        <i class="bi bi-github"></i>
                    </div>
                    <h4 class="tool-name">Git & GitHub</h4>
                    <p class="tool-description">Version control and collaboration</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="tool-card glossy-card">
                    <div class="tool-icon">
                        <i class="bi bi-terminal"></i>
                    </div>
                    <h4 class="tool-name">Command Line</h4>
                    <p class="tool-description">Terminal proficiency & automation</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="tool-card glossy-card">
                    <div class="tool-icon">
                        <i class="bi bi-palette2"></i>
                    </div>
                    <h4 class="tool-name">VS Code</h4>
                    <p class="tool-description">Preferred code editor</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="tool-card glossy-card">
                    <div class="tool-icon">
                        <i class="bi bi-diagram-3"></i>
                    </div>
                    <h4 class="tool-name">Postman</h4>
                    <p class="tool-description">API testing & documentation</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="tool-card glossy-card">
                    <div class="tool-icon">
                        <i class="bi bi-database"></i>
                    </div>
                    <h4 class="tool-name">phpMyAdmin</h4>
                    <p class="tool-description">MySQL administration</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="tool-card glossy-card">
                    <div class="tool-icon">
                        <i class="bi bi-cloud-arrow-up"></i>
                    </div>
                    <h4 class="tool-name">FileZilla</h4>
                    <p class="tool-description">FTP client for deployment</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="tool-card glossy-card">
                    <div class="tool-icon">
                        <i class="bi bi-browser-chrome"></i>
                    </div>
                    <h4 class="tool-name">Chrome DevTools</h4>
                    <p class="tool-description">Debugging & optimization</p>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="tool-card glossy-card">
                    <div class="tool-icon">
                        <i class="bi bi-server"></i>
                    </div>
                    <h4 class="tool-name">XAMPP/WAMP</h4>
                    <p class="tool-description">Local development environment</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Soft Skills Section -->
<section class="soft-skills-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="section-subtitle">Beyond Technical</h6>
            <h2 class="section-title">Soft Skills</h2>
            <p class="section-text">Essential interpersonal and professional skills</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="soft-skill-card glossy-card">
                    <div class="soft-skill-icon">
                        <i class="bi bi-chat-square-quote-fill"></i>
                    </div>
                    <h3 class="soft-skill-title">Communication</h3>
                    <p class="soft-skill-description">
                        Clear and effective communication with clients and team members
                        to ensure successful project outcomes.
                    </p>
                    <div class="soft-skill-rating">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="soft-skill-card glossy-card">
                    <div class="soft-skill-icon">
                        <i class="bi bi-lightbulb-fill"></i>
                    </div>
                    <h3 class="soft-skill-title">Problem Solving</h3>
                    <p class="soft-skill-description">
                        Analytical approach to identifying and resolving complex technical
                        challenges efficiently.
                    </p>
                    <div class="soft-skill-rating">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="soft-skill-card glossy-card">
                    <div class="soft-skill-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h3 class="soft-skill-title">Teamwork</h3>
                    <p class="soft-skill-description">
                        Collaborative mindset with experience working in diverse teams
                        and contributing to shared goals.
                    </p>
                    <div class="soft-skill-rating">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-half"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="soft-skill-card glossy-card">
                    <div class="soft-skill-icon">
                        <i class="bi bi-clock-fill"></i>
                    </div>
                    <h3 class="soft-skill-title">Time Management</h3>
                    <p class="soft-skill-description">
                        Efficiently managing time and priorities to meet deadlines and
                        deliver quality work.
                    </p>
                    <div class="soft-skill-rating">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="soft-skill-card glossy-card">
                    <div class="soft-skill-icon">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <h3 class="soft-skill-title">Adaptability</h3>
                    <p class="soft-skill-description">
                        Quick learner who adapts to new technologies, frameworks, and
                        changing project requirements.
                    </p>
                    <div class="soft-skill-rating">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="soft-skill-card glossy-card">
                    <div class="soft-skill-icon">
                        <i class="bi bi-book-fill"></i>
                    </div>
                    <h3 class="soft-skill-title">Continuous Learning</h3>
                    <p class="soft-skill-description">
                        Passion for learning and staying updated with the latest industry
                        trends and technologies.
                    </p>
                    <div class="soft-skill-rating">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Certifications Section -->
<section class="certifications-section py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="section-subtitle">Credentials</h6>
            <h2 class="section-title">Certifications & Achievements</h2>
            <p class="section-text">Professional certifications and notable achievements</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="cert-card glossy-card">
                    <div class="cert-icon">
                        <i class="bi bi-award-fill"></i>
                    </div>
                    <h3 class="cert-title">Certified PHP Developer</h3>
                    <p class="cert-issuer">Zend Technologies</p>
                    <p class="cert-year">2022</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="cert-card glossy-card">
                    <div class="cert-icon">
                        <i class="bi bi-database-fill-check"></i>
                    </div>
                    <h3 class="cert-title">MySQL Database Expert</h3>
                    <p class="cert-issuer">Oracle Corporation</p>
                    <p class="cert-year">2021</p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="cert-card glossy-card">
                    <div class="cert-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h3 class="cert-title">Web Security Specialist</h3>
                    <p class="cert-issuer">CompTIA</p>
                    <p class="cert-year">2023</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'views/layouts/footer.php'; ?>
