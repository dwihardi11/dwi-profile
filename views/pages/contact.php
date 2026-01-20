<?php require_once 'views/layouts/header.php'; ?>

<!-- Page Header -->
<section class="page-header" id="contact">
    <div class="page-header-overlay"></div>
    <div class="container">
        <div class="page-header-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact</li>
                </ol>
            </nav>
            <h1 class="page-title">Get In Touch</h1>
            <p class="page-description">Let's discuss your project or just say hello</p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="section-subtitle">Contact Me</h6>
            <h2 class="section-title">Let's Work Together</h2>
            <p class="section-text">Feel free to reach out for collaborations or just a friendly hello</p>
        </div>

        <div class="row g-5">
            <div class="col-lg-4">
                <div class="contact-info-wrapper">
                    <div class="contact-info-card glossy-card mb-4">
                        <div class="contact-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h3 class="contact-info-title">Location</h3>
                        <p class="contact-info-text">
                            Jakarta, Indonesia<br>
                            Available for remote work worldwide
                        </p>
                    </div>

                    <div class="contact-info-card glossy-card mb-4">
                        <div class="contact-icon">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <h3 class="contact-info-title">Email</h3>
                        <p class="contact-info-text">
                            <a href="mailto:contact@dwi-hardiansyah.com">contact@dwi-hardiansyah.com</a><br>
                            <a href="mailto:dwi.hardiansyah@gmail.com">dwi.hardiansyah@gmail.com</a>
                        </p>
                    </div>

                    <div class="contact-info-card glossy-card mb-4">
                        <div class="contact-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <h3 class="contact-info-title">Phone</h3>
                        <p class="contact-info-text">
                            <a href="tel:+6281234567890">+62 812-3456-7890</a><br>
                            Mon - Fri, 9:00 AM - 6:00 PM
                        </p>
                    </div>

                    <div class="contact-info-card glossy-card">
                        <div class="contact-icon">
                            <i class="bi bi-share-fill"></i>
                        </div>
                        <h3 class="contact-info-title">Social Media</h3>
                        <div class="contact-social-links">
                            <a href="https://github.com/dwihardiansyah" target="_blank" class="social-link" title="GitHub">
                                <i class="bi bi-github"></i>
                            </a>
                            <a href="https://linkedin.com/in/dwihardiansyah" target="_blank" class="social-link" title="LinkedIn">
                                <i class="bi bi-linkedin"></i>
                            </a>
                            <a href="https://twitter.com/dwihardiansyah" target="_blank" class="social-link" title="Twitter">
                                <i class="bi bi-twitter"></i>
                            </a>
                            <a href="https://instagram.com/dwihardiansyah" target="_blank" class="social-link" title="Instagram">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="https://facebook.com/dwihardiansyah" target="_blank" class="social-link" title="Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="contact-form-wrapper">
                    <div class="contact-form-card glossy-card">
                        <h3 class="form-title mb-4">Send a Message</h3>

                        <?php
                        $message = '';
                        $messageType = '';

                        if (isset($_POST['submit_contact'])) {
                            require_once 'config/database.php';
                            require_once 'controllers/ContactController.php';

                            $database = new Database();
                            $db = $database->getConnection();
                            $contactController = new ContactController($database);

                            $result = $contactController->submit();

                            if ($result['success']) {
                                $message = $result['message'];
                                $messageType = 'success';
                            } else {
                                $message = $result['message'];
                                $messageType = 'danger';
                            }
                        }

                        if ($message):
                        ?>
                            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                                <i class="bi bi-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?> me-2"></i>
                                <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" id="contactForm" class="needs-validation" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name" class="form-label">
                                            <i class="bi bi-person me-2"></i>Your Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                               class="form-control"
                                               id="name"
                                               name="name"
                                               placeholder="John Doe"
                                               required>
                                        <div class="invalid-feedback">
                                            Please enter your name
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email" class="form-label">
                                            <i class="bi bi-envelope me-2"></i>Your Email <span class="text-danger">*</span>
                                        </label>
                                        <input type="email"
                                               class="form-control"
                                               id="email"
                                               name="email"
                                               placeholder="john@example.com"
                                               required>
                                        <div class="invalid-feedback">
                                            Please enter a valid email address
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="subject" class="form-label">
                                            <i class="bi bi-chat-dots me-2"></i>Subject <span class="text-danger">*</span>
                                        </label>
                                        <input type="text"
                                               class="form-control"
                                               id="subject"
                                               name="subject"
                                               placeholder="Project Inquiry"
                                               required>
                                        <div class="invalid-feedback">
                                            Please enter a subject
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="message" class="form-label">
                                            <i class="bi bi-textarea-t me-2"></i>Message <span class="text-danger">*</span>
                                        </label>
                                        <textarea class="form-control"
                                                  id="message"
                                                  name="message"
                                                  rows="6"
                                                  placeholder="Tell me about your project or just say hello..."
                                                  required></textarea>
                                        <div class="invalid-feedback">
                                            Please enter your message (minimum 10 characters)
                                        </div>
                                        <div class="form-text">Minimum 10 characters</div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   id="privacy"
                                                   required>
                                            <label class="form-check-label" for="privacy">
                                                I agree to the <a href="#" class="privacy-link">Privacy Policy</a>
                                                and consent to being contacted.
                                            </label>
                                            <div class="invalid-feedback">
                                                You must agree before submitting
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button type="submit"
                                            name="submit_contact"
                                            class="btn btn-primary btn-lg glossy-btn w-100">
                                        <i class="bi bi-send-fill me-2"></i>Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <div class="map-container">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126920.24097831165!2d106.759478!3d-6.2295712!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta%2C%20Indonesia!5e0!3m2!1sen!2s!4v1620000000000!5m2!1sen!2s"
            width="100%"
            height="450"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            title="Location Map">
        </iframe>
    </div>
</section>

<script>
// Form Validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');

    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
                            event.stopPropagation();
        }

                        form.classList.add('was-validated');
                    }, false);

    // Character counter for message
    const messageInput = document.getElementById('message');
    const minLength = 10;

    messageInput.addEventListener('input', function() {
        const currentLength = this.value.length;
        if (currentLength < minLength && currentLength > 0) {
            this.setCustomValidity(`Message must be at least ${minLength} characters`);
        } else {
            this.setCustomValidity('');
        }
    });
});
</script>

<?php require_once 'views/layouts/footer.php'; ?>
