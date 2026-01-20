<?php require_once 'views/layouts/header.php'; ?>

<!-- Page Header -->
<section class="page-header" id="about">
    <div class="page-header-overlay"></div>
    <div class="container">
        <div class="page-header-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About Me</li>
                </ol>
            </nav>
            <h1 class="page-title">About Me</h1>
            <p class="page-description">Get to know me better</p>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="about-image-wrapper">
                    <div class="about-image glossy-card">
                        <img src="assets/img/profile/dwi-hardiansyah-about.jpg"
                             alt="Dwi Hardiansyah"
                             class="img-fluid">
                    </div>
                    <div class="experience-badge">
                        <span class="years">5+</span>
                        <span class="text">Years of<br>Experience</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="about-content">
                    <h6 class="section-subtitle">About Me</h6>
                    <h2 class="section-title mb-4">Professional Full Stack Web Developer</h2>
                    <p class="about-text mb-4">
                        Hello! I'm <strong>Dwi Hardiansyah</strong>, a passionate Full Stack Web Developer
                        based in Jakarta, Indonesia. With over 5 years of experience in web development,
                        I specialize in creating dynamic, user-friendly web applications using PHP Native,
                        MySQL, and modern web technologies.
                    </p>
                    <p class="about-text mb-4">
                        My journey in web development started with a curiosity about how websites work,
                        and it has evolved into a deep passion for crafting elegant solutions to complex
                        problems. I believe in writing clean, maintainable code and following best practices
                        to deliver high-quality applications.
                    </p>
                    <p class="about-text mb-4">
                        When I'm not coding, you can find me exploring new technologies, contributing to
                        open-source projects, or sharing knowledge with the developer community through
                        blog posts and tutorials.
                    </p>

                    <div class="row g-4 mb-5">
                        <div class="col-sm-6">
                            <div class="info-item">
                                <i class="bi bi-person-fill"></i>
                                <div>
                                    <strong>Name:</strong>
                                    <p>Dwi Hardiansyah</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-item">
                                <i class="bi bi-calendar-fill"></i>
                                <div>
                                    <strong>Birthday:</strong>
                                    <p>January 15, 1995</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-item">
                                <i class="bi bi-geo-alt-fill"></i>
                                <div>
                                    <strong>Location:</strong>
                                    <p>Jakarta, Indonesia</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-item">
                                <i class="bi bi-envelope-fill"></i>
                                <div>
                                    <strong>Email:</strong>
                                    <p>contact@dwi-hardiansyah.com</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-item">
                                <i class="bi bi-briefcase-fill"></i>
                                <div>
                                    <strong>Experience:</strong>
                                    <p>5+ Years</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-item">
                                <i class="bi bi-chat-right-fill"></i>
                                <div>
                                    <strong>Languages:</strong>
                                    <p>Indonesian, English</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="about-buttons">
                        <a href="index.php?page=contact" class="btn btn-primary btn-lg glossy-btn me-3">
                            <i class="bi bi-envelope me-2"></i>Contact Me
                        </a>
                        <a href="assets/cv/Dwi-Hardiansyah-CV.pdf" class="btn btn-outline-primary btn-lg" download>
                            <i class="bi bi-download me-2"></i>Download CV
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-section py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="section-subtitle">What I Do</h6>
            <h2 class="section-title">My Services</h2>
            <p class="section-text">Specialized services tailored to your needs</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="service-card glossy-card">
                    <div class="service-icon">
                        <i class="bi bi-code-square"></i>
                    </div>
                    <h3 class="service-title">Web Development</h3>
                    <p class="service-description">
                        Building responsive, dynamic, and user-friendly websites using PHP Native,
                        MySQL, and modern web technologies.
                    </p>
                    <ul class="service-features">
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Custom Web Applications</li>
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Database Design</li>
                        <li><i class="bi bi-check-circle-fill text-primary"></i> API Development</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card glossy-card">
                    <div class="service-icon">
                        <i class="bi bi-palette-fill"></i>
                    </div>
                    <h3 class="service-title">Frontend Design</h3>
                    <p class="service-description">
                        Creating beautiful and intuitive user interfaces with modern CSS frameworks
                        and JavaScript libraries.
                    </p>
                    <ul class="service-features">
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Responsive Design</li>
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Bootstrap 5</li>
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Modern UI/UX</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card glossy-card">
                    <div class="service-icon">
                        <i class="bi bi-database-fill-gear"></i>
                    </div>
                    <h3 class="service-title">Backend Development</h3>
                    <p class="service-description">
                        Developing robust backend systems with secure database management and
                        optimized performance.
                    </p>
                    <ul class="service-features">
                        <li><i class="bi bi-check-circle-fill text-primary"></i> PHP Native MVC</li>
                        <li><i class="bi bi-check-circle-fill text-primary"></i> MySQL Database</li>
                        <li><i class="bi bi-check-circle-fill text-primary"></i> RESTful APIs</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card glossy-card">
                    <div class="service-icon">
                        <i class="bi bi-phone-fill"></i>
                    </div>
                    <h3 class="service-title">Mobile Development</h3>
                    <p class="service-description">
                        Creating cross-platform mobile applications that work seamlessly on
                        Android and iOS devices.
                    </p>
                    <ul class="service-features">
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Android Apps</li>
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Progressive Web Apps</li>
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Mobile-First Design</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card glossy-card">
                    <div class="service-icon">
                        <i class="bi bi-tools-fill"></i>
                    </div>
                    <h3 class="service-title">Maintenance & Support</h3>
                    <p class="service-description">
                        Providing ongoing maintenance, updates, and technical support to keep
                        your applications running smoothly.
                    </p>
                    <ul class="service-features">
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Bug Fixes</li>
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Performance Tuning</li>
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Security Updates</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="service-card glossy-card">
                    <div class="service-icon">
                        <i class="bi bi-gear-fill"></i>
                    </div>
                    <h3 class="service-title">Custom Solutions</h3>
                    <p class="service-description">
                        Developing tailored solutions to meet your specific business requirements
                        and unique challenges.
                    </p>
                    <ul class="service-features">
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Business Analysis</li>
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Custom Development</li>
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Integration Services</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'views/layouts/footer.php'; ?>
