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
                <div class="carousel-caption" data-aos="fade-up">
                    <h1 class="fw-bold">Welcome to DABSS</h1>
                    <p>Application of Knowledge is Power</p>
                    <a href="admission.php" class="btn btn-gold mt-2">Apply Now</a>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
                <div class="overlay"></div>
                <img src="/DASS/assets/images/slide2.jpeg" class="d-block w-100 slider-img" alt="Slide 2">
                <div class="carousel-caption" data-aos="fade-up">
                    <h1 class="fw-bold">Quality Education</h1>
                    <p>Building Future Leaders</p>
                    <a href="about.php" class="btn btn-gold mt-2">Learn More</a>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">
                <div class="overlay"></div>
                <img src="/DASS/assets/images/slide3.jpeg" class="d-block w-100 slider-img" alt="Slide 3">
                <div class="carousel-caption" data-aos="fade-up">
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

      <div class="col-md-8" data-aos="fade-right">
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

      <div class="col-md-4 text-center mt-4 mt-md-0" data-aos="fade-left">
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


<!-- WHY CHOOSE DABSS -->
<section class="why-choose py-5 section-break">
  <div class="container">

    <div class="text-center mb-5">
      <h2 class="section-title">Why Choose DABSS?</h2>
      <p class="lead why-subtitle">
        Excellence in Education. Discipline in Character. Leadership for Tomorrow.
      </p>
    </div>

    <div class="row g-4">

      <!-- Academic Excellence -->
      <div class="col-md-6 col-lg-4">
        <div class="why-card h-100">
          <div class="icon-badge"><i class="bi bi-book-half"></i></div>
          <h5>Academic Excellence</h5>
          <p>
            We maintain high academic standards that prepare students
            for future educational and professional success.
          </p>
        </div>
      </div>

      <!-- Discipline -->
      <div class="col-md-6 col-lg-4">
        <div class="why-card h-100">
          <div class="icon-badge"><i class="bi bi-shield-check"></i></div>
          <h5>Discipline & Integrity</h5>
          <p>
            We instill strong moral values, responsibility,
            and leadership qualities in every learner.
          </p>
        </div>
      </div>

      <!-- Holistic Development -->
      <div class="col-md-6 col-lg-4">
        <div class="why-card h-100">
          <div class="icon-badge"><i class="bi bi-tree"></i></div>
          <h5>Holistic Development</h5>
          <p>
            We focus on intellectual, emotional, and social growth
            to ensure balanced development.
          </p>
        </div>
      </div>

      <!-- Qualified Teachers -->
      <div class="col-md-6 col-lg-6">
        <div class="why-card h-100">
          <div class="icon-badge"><i class="bi bi-person-workspace"></i></div>
          <h5>Qualified & Dedicated Teachers</h5>
          <p>
            Our experienced educators are committed to nurturing
            each student's full potential.
          </p>
        </div>
      </div>

      <!-- Safe Environment -->
      <div class="col-md-6 col-lg-6">
        <div class="why-card h-100">
          <div class="icon-badge"><i class="bi bi-building"></i></div>
          <h5>Safe & Supportive Environment</h5>
          <p>
            We provide a secure and inclusive atmosphere
            where students can thrive confidently.
          </p>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- CORE VALUES SECTION -->
<section class="core-values py-5 section-break">
  <div class="container">

    <div class="text-center mb-5">
      <h2 class="section-title">Our Core Values</h2>
      <p class="lead values-subtitle">
        The Principles That Define Who We Are
      </p>
    </div>

    <div class="row g-4 text-center">

      <!-- Faith -->
      <div class="col-md-6 col-lg-4 col-xl">
        <div class="value-card h-100">
          <div class="icon-badge"><i class="bi bi-stars"></i></div>
          <h5>Faith in God</h5>
          <p>We uphold Christian principles as the foundation of our teaching and character development.</p>
        </div>
      </div>

      <!-- Excellence -->
      <div class="col-md-6 col-lg-4 col-xl">
        <div class="value-card h-100">
          <div class="icon-badge"><i class="bi bi-mortarboard"></i></div>
          <h5>Academic Excellence</h5>
          <p>We strive for high academic standards and continuous improvement in learning.</p>
        </div>
      </div>

      <!-- Integrity -->
      <div class="col-md-6 col-lg-4 col-xl">
        <div class="value-card h-100">
          <div class="icon-badge"><i class="bi bi-check2-square"></i></div>
          <h5>Integrity & Discipline</h5>
          <p>We promote honesty, accountability, and self-discipline in all areas of life.</p>
        </div>
      </div>

      <!-- Love -->
      <div class="col-md-6 col-lg-6 col-xl">
        <div class="value-card h-100">
          <div class="icon-badge"><i class="bi bi-heart"></i></div>
          <h5>Love & Respect</h5>
          <p>We cultivate compassion, respect, and dignity for every individual.</p>
        </div>
      </div>

      <!-- Service -->
      <div class="col-md-12 col-lg-6 col-xl">
        <div class="value-card h-100">
          <div class="icon-badge"><i class="bi bi-people"></i></div>
          <h5>Service</h5>
          <p>We encourage serving others and contributing positively to society.</p>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- PHILOSOPHY SECTION -->
<section class="philosophy-section py-5">
  <div class="container">

    <div class="text-center mb-5">
      <h2 class="section-title">Our Educational Philosophy</h2>
      <p class="lead philosophy-subtitle">
        Christ-Centered. Holistic. Transformational.
      </p>
    </div>

    <div class="row align-items-center">

      <div class="col-lg-6 mb-4">
        <p>
          Daniel Alex Bindah School System (DABSS) provides a distinctive
          educational experience focused on the total development of every learner.
          Our approach emphasizes intellectual growth, moral integrity,
          spiritual awareness, and social responsibility.
        </p>

        <p>
          We are committed to delivering quality instruction that empowers
          students to think critically, act responsibly, and achieve their
          highest potential.
        </p>

        <p>
          Guided by Christian principles, we believe education should reflect
          faith, character, and service — shaping not only successful students,
          but responsible citizens.
        </p>
      </div>

      <div class="col-lg-6">
        <p>
          Our philosophy recognizes that true education extends beyond the
          classroom. It nurtures balanced growth spiritually, intellectually,
          emotionally, and socially.
        </p>

        <p>
          Through strong collaboration among families, educators, and the
          community, we cultivate an environment that supports lifelong learning
          and meaningful contribution to society.
        </p>

        <p>
          At DABSS, education is not only preparation for exams —
          it is preparation for life.
        </p>
      </div>

    </div>

  </div>
</section>

<!-- PHOTO GALLERY PREVIEW -->
<section class="gallery-section py-5">
  <div class="container">

    <div class="text-center mb-5">
      <h2 class="section-title">School Life at DABSS</h2>
      <p class="lead gallery-subtitle">
        A Glimpse into Our Learning Environment
      </p>
    </div>

    <div class="row g-4">

      <div class="col-md-4 col-6">
        <div class="gallery-item">
          <img src="/DASS/assets/images/slide1.png" 
               class="img-fluid gallery-img" alt="School Activity">
        </div>
      </div>

      <div class="col-md-4 col-6">
        <div class="gallery-item">
          <img src="/DASS/assets/images/slide2.jpeg" 
               class="img-fluid gallery-img" alt="Classroom">
        </div>
      </div>

      <div class="col-md-4 col-6">
        <div class="gallery-item">
          <img src="/DASS/assets/images/slide3.jpeg" 
               class="img-fluid gallery-img" alt="Students">
        </div>
      </div>

      <div class="col-md-4 col-6">
        <div class="gallery-item">
          <img src="/DASS/assets/images/slide4.jpeg" 
               class="img-fluid gallery-img" alt="School Event">
        </div>
      </div>

      <div class="col-md-4 col-6">
        <div class="gallery-item">
          <img src="/DASS/assets/images/slide5.jpeg" 
               class="img-fluid gallery-img" alt="Learning">
        </div>
      </div>

      <div class="col-md-4 col-6">
        <div class="gallery-item">
          <img src="/DASS/assets/images/slide2.jpeg" 
               class="img-fluid gallery-img" alt="Campus">
        </div>
      </div>

    </div>

    <div class="text-center mt-5">
      <a href="gallery.php" class="btn btn-gold px-4">
        View Full Gallery
      </a>
    </div>

  </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials-section py-5 text-white">
  <div class="container">

    <div class="text-center mb-5">
      <h2 class="section-title text-light">What Parents Say</h2>
      <p class="opacity-75">
        Voices from the DABSS Community
      </p>
    </div>

    <div class="row g-4">

      <div class="col-md-4">
        <div class="testimonial-card h-100">
          <div class="quote-icon">“</div>
          <p>
            DABSS has positively transformed my child academically and morally.
            The discipline and leadership training are exceptional.
          </p>
          <h6 class="mt-3">— Parent</h6>
        </div>
      </div>

      <div class="col-md-4">
        <div class="testimonial-card h-100">
          <div class="quote-icon">“</div>
          <p>
            The teachers are highly dedicated and genuinely care about each student’s
            growth and success.
          </p>
          <h6 class="mt-3">— Parent</h6>
        </div>
      </div>

      <div class="col-md-4">
        <div class="testimonial-card h-100">
          <div class="quote-icon">“</div>
          <p>
            DABSS provides a safe, supportive, and structured environment
            where children thrive confidently.
          </p>
          <h6 class="mt-3">— Parent</h6>
        </div>
      </div>

    </div>

  </div>
</section>


<!-- Floating Contact Button -->
<div class="contact-float">

  <div class="contact-options" id="contactOptions">
    
    <a href="tel:+231886126154" class="contact-item">
      <i class="bi bi-telephone-fill"></i>
      <span>Call</span>
    </a>

    <a href="mailto:info@dabss.org" class="contact-item">
      <i class="bi bi-envelope-fill"></i>
      <span>Email</span>
    </a>

    <a href="https://wa.me/231888284875?text=Hello%20DABSS,%20I%20would%20like%20more%20information%20about%20admission." 
       target="_blank" 
       class="contact-item whatsapp">
      <i class="bi bi-whatsapp"></i>
      <span>WhatsApp</span>
    </a>

  </div>

  <button class="contact-toggle" onclick="toggleContact()">
    <i class="bi bi-chat-dots-fill"></i>
  </button>

</div>




<?php include('includes/footer.php'); ?>