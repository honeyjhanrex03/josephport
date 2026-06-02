<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 
require_once 'includes/mail_helper.php';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_contact'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);
        
        // 1. Email the user (Acknowledgement)
        $userSubject = "Thank you for reaching out!";
        $userHtml = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333;'>
            <h2 style='color: #2c3e50;'>Hello {$name},</h2>
            <p>Thank you for reaching out to me! I have received your message regarding <strong>\"{$subject}\"</strong>.</p>
            <p>I will review your inquiry and get back to you as soon as possible.</p>
            <br>
            <p>Best regards,</p>
            <p><strong>Joseph Renz Binondo</strong><br><small>josephrenzb@gmail.com</small></p>
        </div>";
        sendBrevoEmail($email, $name, $userSubject, $userHtml);

        // 2. Email Joshua (Notification)
        $adminSubject = "New Portfolio Message: {$subject}";
        $adminHtml = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333;'>
            <h2 style='color: #2c3e50;'>New Message Received</h2>
            <p>You have received a new message from your portfolio contact form.</p>
            <div style='background-color: #f8f9fa; padding: 15px; border-left: 4px solid #007bff; margin: 20px 0;'>
                <p><strong>From:</strong> {$name} ({$email})</p>
                <p><strong>Subject:</strong> {$subject}</p>
                <p><strong>Message:</strong></p>
                <p>".nl2br(htmlspecialchars($message))."</p>
            </div>
        </div>";
        sendBrevoEmail('josephrenzb@gmail.com', 'Joseph Renz Binondo', $adminSubject, $adminHtml);
        
        // Use SweetAlert to notify user
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Message Sent!',
                    text: 'Thank you for reaching out. I will get back to you soon!',
                    background: '#1E1E1E',
                    color: '#fff',
                    confirmButtonColor: '#D4D4D4'
                });
            });
        </script>";
    } catch (PDOException $e) {
        // Just in case the table hasn't been created by the admin yet, create it on the fly
        $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            subject VARCHAR(255) DEFAULT NULL,
            message TEXT NOT NULL,
            status ENUM('unread', 'read') DEFAULT 'unread',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Retry insert
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);
        
        // 1. Email the user (Acknowledgement)
        $userSubject = "Thank you for reaching out!";
        $userHtml = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333;'>
            <h2 style='color: #2c3e50;'>Hello {$name},</h2>
            <p>Thank you for reaching out to me! I have received your message regarding <strong>\"{$subject}\"</strong>.</p>
            <p>I will review your inquiry and get back to you as soon as possible.</p>
            <br>
            <p>Best regards,</p>
            <p><strong>Joseph Renz Binondo</strong><br><small>josephrenzb@gmail.com</small></p>
        </div>";
        sendBrevoEmail($email, $name, $userSubject, $userHtml);

        // 2. Email Joshua (Notification)
        $adminSubject = "New Portfolio Message: {$subject}";
        $adminHtml = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333;'>
            <h2 style='color: #2c3e50;'>New Message Received</h2>
            <p>You have received a new message from your portfolio contact form.</p>
            <div style='background-color: #f8f9fa; padding: 15px; border-left: 4px solid #007bff; margin: 20px 0;'>
                <p><strong>From:</strong> {$name} ({$email})</p>
                <p><strong>Subject:</strong> {$subject}</p>
                <p><strong>Message:</strong></p>
                <p>".nl2br(htmlspecialchars($message))."</p>
            </div>
        </div>";
        sendBrevoEmail('josephrenzb@gmail.com', 'Joseph Renz Binondo', $adminSubject, $adminHtml);

        
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Message Sent!',
                    text: 'Thank you for reaching out. I will get back to you soon!',
                    background: '#1E1E1E',
                    color: '#fff',
                    confirmButtonColor: '#D4D4D4'
                });
            });
        </script>";
    }
}
?>

<section class="page-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center animate-fade-up">
                <h2 class="section-title">Get In Touch</h2>
                <p class="text-mid mt-4 fs-5" style="max-width: 600px; margin: 0 auto;">
                    Have a project in mind or just want to say hi? Feel free to reach out. I'm always open to discussing new projects, creative ideas, or opportunities.
                </p>
            </div>
        </div>

        <div class="row g-5 mt-3">
            <!-- Contact Info Cards -->
            <div class="col-lg-5 animate-fade-up delay-100">
                <div class="premium-card mb-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-box d-flex align-items-center justify-content-center me-4" style="width: 60px; height: 60px; background: rgba(212, 212, 212, 0.1); border-radius: 50%; color: var(--color-white); font-size: 1.5rem;">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h5 class="text-white mb-1">Email Me</h5>
                            <a href="mailto:josephrenz.binondo@yahoo.com" class="text-mid text-decoration-none hover-white transition-smooth">josephrenz.binondo@yahoo.com</a>
                        </div>
                    </div>
                </div>

                <div class="premium-card mb-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-box d-flex align-items-center justify-content-center me-4" style="width: 60px; height: 60px; background: rgba(212, 212, 212, 0.1); border-radius: 50%; color: var(--color-white); font-size: 1.5rem;">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h5 class="text-white mb-1">Call Me</h5>
                            <p class="text-mid mb-0">09945866259</p>
                        </div>
                    </div>
                </div>

                <div class="premium-card">
                    <div class="d-flex align-items-center">
                        <div class="icon-box d-flex align-items-center justify-content-center me-4" style="width: 60px; height: 60px; background: rgba(212, 212, 212, 0.1); border-radius: 50%; color: var(--color-white); font-size: 1.5rem;">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h5 class="text-white mb-1">Location</h5>
                            <p class="text-mid mb-0">Darluz Subdivision Sto.Tomas Davao Del Norte</p>
                        </div>
                    </div>
                </div>
                
                <!-- Social Links -->
                <div class="mt-5 text-center text-lg-start">
                    <h6 class="text-white mb-3 text-uppercase" style="letter-spacing: 2px;">Social Profiles</h6>
                    <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                        <?php
                        if (!isset($profile)) {
                            $stmt_profile = $pdo->query("SELECT * FROM profile LIMIT 1");
                            $profile = $stmt_profile->fetch();
                        }
                        ?>
                        <?php if(!empty($profile['linkedin'])): ?>
                        <a href="<?= htmlspecialchars($profile['linkedin']) ?>" target="_blank" class="social-icon">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                        <?php endif; ?>
                        <?php if(!empty($profile['github'])): ?>
                        <a href="<?= htmlspecialchars($profile['github']) ?>" target="_blank" class="social-icon">
                            <i class="fa-brands fa-github"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7 animate-fade-up delay-200">
                <div class="premium-card h-100 p-lg-5">
                    <h3 class="text-white mb-4">Send a Message</h3>
                    <form action="#" method="POST" id="contactForm">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label text-light small text-uppercase" style="letter-spacing: 1px;">Your Name</label>
                                <input type="text" name="name" class="form-control form-premium" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-light small text-uppercase" style="letter-spacing: 1px;">Your Email</label>
                                <input type="email" name="email" class="form-control form-premium" placeholder="john@example.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-light small text-uppercase" style="letter-spacing: 1px;">Subject</label>
                                <input type="text" name="subject" class="form-control form-premium" placeholder="Project Inquiry" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-light small text-uppercase" style="letter-spacing: 1px;">Message</label>
                                <textarea name="message" class="form-control form-premium" rows="5" placeholder="Tell me about your project..." required></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" name="submit_contact" class="btn-premium w-100 border-0" style="padding: 18px;">
                                    Send Message <i class="fa-solid fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
