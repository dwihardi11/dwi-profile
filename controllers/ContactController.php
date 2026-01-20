<?php
/**
 * Contact Controller
 * Handles contact form submissions
 */

class ContactController {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    /**
     * Display contact form
     */
    public function index() {
        require_once 'views/pages/contact.php';
    }

    /**
     * Process contact form submission
     * @return array
     */
    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return ['success' => false, 'message' => 'Method not allowed'];
        }

        // Validate input
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        $errors = [];

        if (empty($name)) {
            $errors[] = 'Name is required';
        }

        if (empty($email)) {
            $errors[] = 'Email is required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format';
        }

        if (empty($subject)) {
            $errors[] = 'Subject is required';
        }

        if (empty($message)) {
            $errors[] = 'Message is required';
        } elseif (strlen($message) < 10) {
            $errors[] = 'Message must be at least 10 characters';
        }

        if (!empty($errors)) {
            return ['success' => false, 'message' => implode(', ', $errors)];
        }

        // Sanitize input
        $name = htmlspecialchars(strip_tags($name));
        $email = htmlspecialchars(strip_tags($email));
        $subject = htmlspecialchars(strip_tags($subject));
        $message = htmlspecialchars(strip_tags($message));
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';

        // Insert into database
        $query = "INSERT INTO contacts (name, email, subject, message, ip_address)
                  VALUES (:name, :email, :subject, :message, :ip_address)";

        try {
            $stmt = $this->db->query($query, [
                ':name' => $name,
                ':email' => $email,
                ':subject' => $subject,
                ':message' => $message,
                ':ip_address' => $ip_address
            ]);

            return ['success' => true, 'message' => 'Thank you! Your message has been sent successfully.'];
        } catch (PDOException $e) {
            error_log("Error saving contact: " . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred. Please try again.'];
        }
    }

    /**
     * Validate form data
     * @param array $data
     * @return array
     */
    private function validate($data) {
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'Name is required';
        } elseif (strlen($data['name']) < 2) {
            $errors['name'] = 'Name must be at least 2 characters';
        }

        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }

        if (empty($data['subject'])) {
            $errors['subject'] = 'Subject is required';
        }

        if (empty($data['message'])) {
            $errors['message'] = 'Message is required';
        } elseif (strlen($data['message']) < 10) {
            $errors['message'] = 'Message must be at least 10 characters';
        }

        return $errors;
    }
}
