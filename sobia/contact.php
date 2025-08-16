<?php
// Initialize variables
$name = $email = $phone = $subject = $message = "";
$nameErr = $emailErr = $subjectErr = $messageErr = "";
$successMsg = $errorMsg = "";

// Helper function to sanitize input
function test_input($data) {
  return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $isValid = true;

  // Validate name
  if (empty($_POST["name"])) {
    $nameErr = "Please enter your name.";
    $isValid = false;
  } else {
    $name = test_input($_POST["name"]);
  }

  // Validate email
  if (empty($_POST["email"])) {
    $emailErr = "Please enter your email address.";
    $isValid = false;
  } else {
    $email = test_input($_POST["email"]);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $emailErr = "Invalid email format.";
      $isValid = false;
    }
  }

  // Phone is optional, but sanitize
  if (!empty($_POST["phone"])) {
    $phone = test_input($_POST["phone"]);
  }

  // Validate subject
  if (empty($_POST["subject"])) {
    $subjectErr = "Please enter a subject.";
    $isValid = false;
  } else {
    $subject = test_input($_POST["subject"]);
  }

  // Validate message
  if (empty($_POST["message"])) {
    $messageErr = "Please enter your message.";
    $isValid = false;
  } else {
    $message = test_input($_POST["message"]);
  }

  // If all inputs are valid, send the email
  if ($isValid) {
    $to = "contact@lawfirmexample.com"; // Change this to your real email
    $email_subject = "New Feedback from Contact Page: " . $subject;
    $email_body = "You have received a new message from your website contact form.\n\n".
                  "Name: $name\n".
                  "Email: $email\n".
                  "Phone: $phone\n".
                  "Subject: $subject\n\n".
                  "Message:\n$message\n";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";

    if (mail($to, $email_subject, $email_body, $headers)) {
      $successMsg = "Thank you for your feedback! We will get back to you shortly.";
      // Clear form values after success
      $name = $email = $phone = $subject = $message = "";
    } else {
      $errorMsg = "Sorry, something went wrong. Please try again later.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Contact Us - Law Firm</title>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #212529;
    }
    .header-section {
      background: linear-gradient(90deg, #0d3b66, #144d78);
      color: white;
      padding: 60px 15px;
      text-align: center;
    }
    .header-section h1 {
      font-weight: 700;
      font-size: 3rem;
      margin-bottom: 0.5rem;
    }
    .header-section p {
      font-size: 1.2rem;
      font-weight: 300;
    }
    .contact-info h3 {
      color: #0d3b66;
      margin-bottom: 1.5rem;
    }
    .contact-info .info-item {
      margin-bottom: 1.25rem;
      display: flex;
      align-items: center;
    }
    .contact-info .info-item i {
      font-size: 1.5rem;
      color: #144d78;
      width: 35px;
    }
    .form-section {
      background: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgb(0 0 0 / 0.1);
      margin-top: 40px;
    }
    .form-section h3 {
      color: #0d3b66;
      margin-bottom: 1.5rem;
      font-weight: 600;
    }
    .btn-primary {
      background-color: #0d3b66;
      border-color: #0d3b66;
    }
    .btn-primary:hover {
      background-color: #144d78;
      border-color: #144d78;
    }
    footer {
      margin-top: 60px;
      padding: 20px 15px;
      background: #0d3b66;
      color: white;
      text-align: center;
      font-size: 0.9rem;
    }
    /* Responsive spacing */
    @media (min-width: 768px) {
      .contact-info .info-item i {
        width: 40px;
      }
    }
  </style>
  <!-- Bootstrap Icons CDN -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
  />
</head>
<body>
  <header class="header-section">
    <div class="container">
      <h1>Contact Our Law Firm</h1>
      <p>Your trusted legal partner. Reach out to us anytime for expert advice and representation.</p>
    </div>
  </header>

  <main class="container my-5">
    <div class="row">
      <!-- Contact Info Section -->
      <section class="col-lg-5 contact-info">
        <h3>Get in Touch</h3>

        <div class="info-item">
          <i class="bi bi-geo-alt-fill"></i>
          <div>
            <strong>Office Address:</strong>
            <p>123 Justice Blvd,<br />Suite 400,<br />Law City, LC 45678</p>
          </div>
        </div>

        <div class="info-item">
          <i class="bi bi-telephone-fill"></i>
          <div>
            <strong>Phone:</strong>
            <p>+1 (555) 123-4567</p>
          </div>
        </div>

        <div class="info-item">
          <i class="bi bi-envelope-fill"></i>
          <div>
            <strong>Email:</strong>
            <p>contact@lawfirmexample.com</p>
          </div>
        </div>

        <div class="info-item">
          <i class="bi bi-clock-fill"></i>
          <div>
            <strong>Office Hours:</strong>
            <p>Monday - Friday: 9:00 AM - 6:00 PM<br />Saturday: 10:00 AM - 2:00 PM<br />Sunday: Closed</p>
          </div>
        </div>

        <div class="info-item">
          <i class="bi bi-globe"></i>
          <div>
            <strong>Website:</strong>
            <p><a href="https://www.lawfirmexample.com" target="_blank">www.lawfirmexample.com</a></p>
          </div>
        </div>
      </section>

      <!-- Feedback Form Section -->
      <section class="col-lg-7">
        <div class="form-section">
          <h3>Send Us Your Feedback</h3>
          <form id="feedbackForm" novalidate>
            <div class="mb-3">
              <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
              <input
                type="text"
                class="form-control"
                id="name"
                name="name"
                placeholder="Your full name"
                required
              />
              <div class="invalid-feedback">Please enter your name.</div>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
              <input
                type="email"
                class="form-control"
                id="email"
                name="email"
                placeholder="name@example.com"
                required
              />
              <div class="invalid-feedback">Please enter a valid email address.</div>
            </div>

            <div class="mb-3">
              <label for="phone" class="form-label">Phone Number</label>
              <input
                type="tel"
                class="form-control"
                id="phone"
                name="phone"
                placeholder="+1 555 123 4567"
                pattern="^\+?[0-9\s\-]{7,15}$"
              />
              <div class="invalid-feedback">Please enter a valid phone number.</div>
            </div>

            <div class="mb-3">
              <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
              <input
                type="text"
                class="form-control"
                id="subject"
                name="subject"
                placeholder="Subject of your message"
                required
              />
              <div class="invalid-feedback">Please enter a subject.</div>
            </div>

            <div class="mb-3">
              <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
              <textarea
                class="form-control"
                id="message"
                name="message"
                rows="5"
                placeholder="Write your message here..."
                required
              ></textarea>
              <div class="invalid-feedback">Please enter your message.</div>
            </div>

            <button type="submit" class="btn btn-primary px-4">Submit Feedback</button>
          </form>
        </div>
      </section>
    </div>
  </main>

  <footer>
    &copy; 2025 Law Firm. All rights reserved.
  </footer>

  <!-- Bootstrap JS Bundle with Popper -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
  ></script>
  <script>
    // Bootstrap form validation
    (() => {
      'use strict';

      const form = document.getElementById('feedbackForm');

      form.addEventListener(
        'submit',
        (event) => {
          if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
          } else {
            event.preventDefault();
            alert('Thank you for your feedback! We will get back to you shortly.');
            form.reset();
          }

          form.classList.add('was-validated');
        },
        false
      );
    })();
  </script>
</body>
</html>
