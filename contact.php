<?php
require 'vendor/autoload.php';  //

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $body = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($subject) || empty($body)) {
        $error = "All fields are required.";
    } else {
        $mail = new PHPMailer(true);

        try {
            // SMTP settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'mrpayad@tip.edu.ph'; // your Gmail
            $mail->Password = 'maod msxj oqhl exgl'; // your 16-digit app password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Sender and recipient
            $mail->setFrom($email, $name);
            $mail->addAddress('mrpayad@tip.edu.ph', 'Admin'); // admin receives the message

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = "<strong>Name:</strong> $name<br>
                           <strong>Email:</strong> $email<br><br>
                           <strong>Message:</strong><br>$body";

            $mail->send();
            $message = "✅ Your message has been sent successfully!";
        } catch (Exception $e) {
            $error = "❌ Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Us - Blood Donation System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.html">Blood Donation System</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavContact" aria-controls="navbarNavContact" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNavContact">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="index.html">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="registration.php">Register</a></li>
          <li class="nav-item"><a class="nav-link" href="worker_login.php">Worker</a></li>
          <li class="nav-item"><a class="nav-link" href="admin_login.php">Admin</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contact Form Section -->
  <section class="form-section d-flex align-items-center">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
          <div class="card p-4 shadow-lg">
            <h2 class="text-center mb-4 text-dark">Contact Us</h2>

            <?php if ($message): ?>
              <div class="alert alert-success text-center"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
              <div class="alert alert-danger text-center"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
              <div class="mb-3">
                <label for="name" class="form-label text-dark">Name</label>
                <input type="text" class="form-control" id="name" name="name" required />
              </div>
              <div class="mb-3">
                <label for="email" class="form-label text-dark">Email</label>
                <input type="email" class="form-control" id="email" name="email" required />
              </div>
              <div class="mb-3">
                <label for="subject" class="form-label text-dark">Subject</label>
                <input type="text" class="form-control" id="subject" name="subject" required />
              </div>
              <div class="mb-3">
                <label for="message" class="form-label text-dark">Message</label>
                <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
              </div>
              <button type="submit" class="btn btn-danger w-100">Send Message</button>
            </form>

          </div>
        </div>
      </div>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
