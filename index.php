<?php include('includes/header.php'); ?>

<!-- Hero Slider -->
<section class="hero-slider">
    <div id="schoolCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">

        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#schoolCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#schoolCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#schoolCarousel" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">

            <!-- Slide 1 -->
            <div class="carousel-item active">
                <div class="overlay"></div>
                <img src="/DASS/assets/images/logo.png" class="d-block w-100 slider-img" alt="Slide 1">
                <div class="carousel-caption">
                    <h1 class="fw-bold">Welcome to DABSS</h1>
                    <p>Application of Knowledge is Power</p>
                    <a href="admission.php" class="btn btn-gold mt-2">Apply Now</a>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
                <div class="overlay"></div>
                <img src="/DASS/assets/images/slide2.jpeg" class="d-block w-100 slider-img" alt="Slide 2">
                <div class="carousel-caption">
                    <h1 class="fw-bold">Quality Education</h1>
                    <p>Building Future Leaders</p>
                    <a href="about.php" class="btn btn-gold mt-2">Learn More</a>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">
                <div class="overlay"></div>
                <img src="/DASS/assets/images/slide3.jpeg" class="d-block w-100 slider-img" alt="Slide 3">
                <div class="carousel-caption">
                    <h1 class="fw-bold">Enroll Today</h1>
                    <p>Academic Year 2025–2026</p>
                    <a href="contact.php" class="btn btn-gold mt-2">Contact Us</a>
                </div>
            </div>

        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#schoolCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#schoolCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>
</section>


<!-- ADMISSIONS CALL TO ACTION -->
<section class="admissions-cta py-5 text-white">
  <div class="container">
    <div class="row align-items-center text-center text-md-start">

      <div class="col-md-8">
        <h2 class="cta-title fw-bold">
          Admissions Now Open at DABSS
        </h2>
        <p class="cta-text">
          Enroll today and become part of a disciplined and excellence-driven 
          learning community committed to Academic Success and Character Development.
        </p>

        <!-- Countdown -->
        <div id="countdown" 
             class="countdown d-flex justify-content-center justify-content-md-start mt-4 gap-3 flex-wrap">

          <div class="time-box">
            <h3 id="days">00</h3>
            <small>Days</small>
          </div>

          <div class="time-box">
            <h3 id="hours">00</h3>
            <small>Hours</small>
          </div>

          <div class="time-box">
            <h3 id="minutes">00</h3>
            <small>Minutes</small>
          </div>

          <div class="time-box">
            <h3 id="seconds">00</h3>
            <small>Seconds</small>
          </div>

        </div>

      </div>

      <div class="col-md-4 text-center mt-4 mt-md-0">
        <a href="admission.php" class="btn btn-gold btn-lg mb-3 w-100">
          Apply for Admission
        </a>
        <a href="contact.php" class="btn btn-outline-light btn-lg w-100">
          Contact the School
        </a>
      </div>

    </div>
  </div>
</section>

<!-- PROPRIETOR'S MESSAGE PREVIEW -->
<section class="proprietor-section py-5">
  <div class="container">
    <div class="row align-items-center">

      <!-- Proprietor Image -->
      <div class="col-md-5 text-center mb-4 mb-md-0">
        <img src="/DASS/assets/images/properitor.jpeg" 
             class="img-fluid rounded shadow proprietor-img" 
             alt="School Proprietor">

        <h5 class="proprietor-name mt-3 mb-1">
          Mr.ALPHANSO D.BINDAH SR
        </h5>
        <p class="proprietor-title">
          Proprietor
        </p>
      </div>

      <!-- Proprietor Message -->
      <div class="col-md-7">
        <h2 class="section-title mb-3">Proprietor’s Message</h2>

        <p class="proprietor-text">
          Daniel Alex Bindah School System (DABSS) was established with a clear
          mission — to provide quality, disciplined, and excellence-driven education
          that empowers students to apply knowledge confidently in real life.
        </p>

        <p class="proprietor-text">
          At DABSS, we believe that education is not only about academic achievement,
          but about character development, leadership, and preparing young minds to
          become responsible and productive citizens.
        </p>

        <p class="proprietor-text">
          Our commitment remains strong: to nurture intellectual growth,
          moral integrity, and practical skills that shape future leaders.
        </p>

        <a href="proprietor.php" class="btn btn-gold mt-3">
          Read Full Message
        </a>
      </div>

    </div>
  </div>
</section>

<!-- SCHOOL STATISTICS -->
<section class="stats-section py-5 text-white">
  <div class="container">

    <div class="text-center mb-5">
      <h2 class="section-title text-light">Our Impact in Numbers</h2>
      <p class="text-light opacity-75">
        Transforming lives through excellence in education
      </p>
    </div>

    <div class="row g-4 text-center">

      <!-- Year Established -->
      <div class="col-md-3 col-6">
        <div class="stat-card">
          <h3>2015</h3>
          <p>Year Established</p>
        </div>
      </div>

      <!-- Years of Service -->
      <div class="col-md-3 col-6">
        <div class="stat-card">
          <h3 class="counter" data-target="<?php echo date("Y") - 2015; ?>">0</h3>
          <p>Years of Service</p>
        </div>
      </div>

      <!-- Students -->
      <div class="col-md-3 col-6">
        <div class="stat-card">
          <h3 class="counter" data-target="300">0</h3>
          <p>Students Enrolled</p>
        </div>
      </div>

      <!-- Academic Levels -->
      <div class="col-md-3 col-6">
        <div class="stat-card">
          <h3 class="counter" data-target="3">0</h3>
          <p>Academic Levels</p>
        </div>
      </div>

    </div>

  </div>
</section>



<?php include('includes/footer.php'); ?>