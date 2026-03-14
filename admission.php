<?php include("includes/header.php"); ?>
<?php 

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = htmlspecialchars($_POST["fullname"]);
    $dob = htmlspecialchars($_POST["dob"]);
    $gender = htmlspecialchars($_POST["gender"]);
    $class = htmlspecialchars($_POST["class"]);
    $parent = htmlspecialchars($_POST["parent"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $email = htmlspecialchars($_POST["email"]);
    $address = htmlspecialchars($_POST["address"]);

    if(empty($fullname) || empty($parent) || empty($phone)) {
        $error = "Please fill all required fields.";
    } else {

        $to = "info@dabss.org";
        $subject = "New Admission Application - DABSS";

        $message = "
        Full Name: $fullname
        Date of Birth: $dob
        Gender: $gender
        Applying For: $class

        Parent/Guardian: $parent
        Phone: $phone
        Email: $email
        Address: $address
        ";

        $headers = "From: $email\r\nContent-Type: text/plain; charset=UTF-8";

        if(mail($to, $subject, $message, $headers)) {
            $success = "Application submitted successfully!";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<!-- ================= PAGE BANNER ================= -->
<section class="page-banner text-white d-flex align-items-center">
  <div class="container text-center">
    <h1>Admission Form</h1>
    <p class="lead">Start Your Journey with DABSS</p>
  </div>
</section>

<!-- ================= FORM SECTION ================= -->
<section class="py-5">
  <div class="container">

    <div class="row g-4 mb-4">
      <div class="col-md-4">
        <div class="quick-card text-center h-100">
          <h5>Step 1</h5>
          <p class="mb-0">Fill in student and guardian information accurately.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="quick-card text-center h-100">
          <h5>Step 2</h5>
          <p class="mb-0">Submit the form to begin our review process.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="quick-card text-center h-100">
          <h5>Step 3</h5>
          <p class="mb-0">Our team will contact you with next instructions.</p>
        </div>
      </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-8">

        <?php if($success): ?>
          <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if($error): ?>
          <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" class="admission-form form-shell p-4 shadow rounded bg-light">

          <h4 class="mb-4 text-center">Student Information</h4>

          <div class="row g-3">

            <div class="col-md-6">
              <input type="text" name="fullname" class="form-control" placeholder="Student Full Name *" required>
            </div>

            <div class="col-md-6">
              <input type="date" name="dob" class="form-control" required>
            </div>

            <div class="col-md-6">
              <select name="gender" class="form-select" required>
                <option value="">Select Gender</option>
                <option>Male</option>
                <option>Female</option>
              </select>
            </div>

            <div class="col-md-6">
              <select name="class" class="form-select" required>
                <option value="">Select Class *</option>
                <option value="Daycare - Level 1">Daycare - Level 1</option>
                <option value="Daycare - Level 2">Daycare - Level 2</option>
                <option value="Grade 1">Grade 1</option>
                <option value="Grade 2">Grade 2</option>
                <option value="Grade 3">Grade 3</option>
                <option value="Grade 4">Grade 4</option>
                <option value="Grade 5">Grade 5</option>
                <option value="Grade 6">Grade 6</option>
                <option value="Grade 7">Grade 7</option>
                <option value="Grade 8">Grade 8</option>
                <option value="Grade 9">Grade 9</option>
              </select>
            </div>

          </div>

          <hr class="my-4">

          <h4 class="mb-3 text-center">Parent / Guardian Information</h4>

          <div class="row g-3">

            <div class="col-md-6">
              <input type="text" name="parent" class="form-control" placeholder="Parent/Guardian Name *" required>
            </div>

            <div class="col-md-6">
              <input type="text" name="phone" class="form-control" placeholder="Phone Number *" required>
            </div>

            <div class="col-md-6">
              <input type="email" name="email" class="form-control" placeholder="Email Address">
            </div>

            <div class="col-md-6">
              <input type="text" name="address" class="form-control" placeholder="Home Address">
            </div>

          </div>

          <div class="text-center mt-4">
            <button type="submit" class="btn btn-gold btn-lg">
              Submit Application
            </button>
          </div>

        </form>

      </div>
    </div>

  </div>
</section>

<?php include("includes/footer.php"); ?>