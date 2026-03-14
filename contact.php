<?php

include("includes/header.php");

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $subject = htmlspecialchars($_POST["subject"]);
    $message = htmlspecialchars($_POST["message"]);

    // Validate inputs
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Send email using mail() function
        $to = 'info@dabss.org';
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        $body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
        
        if (mail($to, "Contact Form: $subject", $body, $headers)) {
            $success = "Message sent successfully! We will contact you soon.";
        } else {
            $error = "Message could not be sent. Please try again later.";
        }
    }
}
?>

<!-- ================= PAGE BANNER ================= -->
<section class="page-banner text-white d-flex align-items-center">
  <div class="container text-center">
    <h1>Contact Us</h1>
    <p class="lead">We Would Love to Hear from You</p>
  </div>
</section>

<!-- ================= CONTACT SECTION ================= -->
<section class="py-5">
  <div class="container">

    <div class="row g-5">

      <!-- CONTACT INFO -->
      <div class="col-lg-5">
        <div class="info-card h-100">
          <h3 class="section-title mb-4">Get In Touch</h3>

          <p><strong>Address:</strong><br> Gbarnga, Bong County, Liberia</p>
          <p><strong>Phone:</strong><br> +231 886 126 154</p>
          <p><strong>Email:</strong><br> info@dabss.org</p>
          <p><strong>Office Hours:</strong><br> Mon - Fri: 8:00 AM - 4:00 PM</p>

          <div class="row g-3 mt-1">
            <div class="col-6">
              <div class="quick-card text-center py-3">
                <h5 class="mb-1">Fast Response</h5>
                <p class="mb-0 small">We reply within business hours.</p>
              </div>
            </div>
            <div class="col-6">
              <div class="quick-card text-center py-3">
                <h5 class="mb-1">Friendly Team</h5>
                <p class="mb-0 small">Admissions support available daily.</p>
              </div>
            </div>
          </div>

          <!-- Google Map -->
          <div class="mt-4">
            <iframe 
              src="https://www.google.com/maps?q=Gbarnga,Bong%20County, Liberia&output=embed"
              width="100%" 
              height="250" 
              style="border:0; border-radius:12px;" 
              allowfullscreen="">
            </iframe>
          </div>
        </div>
      </div>

      <!-- CONTACT FORM -->
      <div class="col-lg-7">

        <?php if($success): ?>
          <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if($error): ?>
          <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" class="contact-form form-shell p-4 shadow rounded bg-light">

          <div class="row g-3">

            <div class="col-md-6">
              <input type="text" name="name" class="form-control" placeholder="Your Name *" required>
            </div>

            <div class="col-md-6">
              <input type="email" name="email" class="form-control" placeholder="Your Email *" required>
            </div>

            <div class="col-12">
              <input type="text" name="subject" class="form-control" placeholder="Subject *" required>
            </div>

            <div class="col-12">
              <textarea name="message" rows="5" class="form-control" placeholder="Your Message *" required></textarea>
            </div>

          </div>

          <div class="text-center mt-4">
            <button type="submit" class="btn btn-gold btn-lg">
              Send Message
            </button>
          </div>

        </form>

      </div>

    </div>

  </div>
</section>

<?php include("includes/footer.php"); ?>