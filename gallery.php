<?php include("includes/header.php"); ?>

<!-- ================= PAGE BANNER ================= -->
<section class="page-banner d-flex align-items-center text-center text-light">
  <div class="container">
    <h1 class="display-4 fw-bold">Photo Gallery</h1>
    <p class="lead">Moments from School Life at DABSS</p>
  </div>
</section>

<!-- ================= GALLERY SECTION ================= -->
<section class="gallery-page py-5">
  <div class="container">

    <div class="row g-3 mb-4 text-center">
      <div class="col-md-4">
        <div class="gallery-stat">
          <strong>50+</strong>
          <h5 class="mb-0">School Moments</h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="gallery-stat">
          <strong>12</strong>
          <h5 class="mb-0">Major Events</h5>
        </div>
      </div>
      <div class="col-md-4">
        <div class="gallery-stat">
          <strong>100%</strong>
          <h5 class="mb-0">School Spirit</h5>
        </div>
      </div>
    </div>

    <!-- FILTER BUTTONS -->
    <div class="text-center mb-5">
      <button class="btn btn-outline-danger filter-btn active" data-filter="all">All</button>
      <button class="btn btn-outline-danger filter-btn" data-filter="events">Events</button>
      <button class="btn btn-outline-danger filter-btn" data-filter="classroom">Classroom</button>
      <button class="btn btn-outline-danger filter-btn" data-filter="sports">Sports</button>
    </div>

    <!-- GALLERY GRID -->
    <div class="row g-4 gallery-container">

      <!-- EVENT -->
      <div class="col-md-4 col-6 gallery-item" data-category="events">
        <div class="gallery-box">
          <img src="/assets/images/slide4.jpeg" class="img-fluid" alt="Students at a school event">
        </div>
      </div>

      <!-- CLASSROOM -->
      <div class="col-md-4 col-6 gallery-item" data-category="classroom">
        <div class="gallery-box">
          <img src="/assets/images/slide3.jpeg" class="img-fluid" alt="Classroom learning session">
        </div>
      </div>

      <!-- SPORTS -->
      <div class="col-md-4 col-6 gallery-item" data-category="sports">
        <div class="gallery-box">
          <img src="/assets/images/slide2.jpeg" class="img-fluid" alt="Sports activity at DABSS">
        </div>
      </div>

      <div class="col-md-4 col-6 gallery-item" data-category="events">
        <div class="gallery-box">
          <img src="/assets/images/slide5.jpeg" class="img-fluid" alt="School cultural event">
        </div>
      </div>

      <div class="col-md-4 col-6 gallery-item" data-category="classroom">
        <div class="gallery-box">
          <img src="/assets/images/slide1.png" class="img-fluid" alt="Students engaged in classwork">
        </div>
      </div>

      <div class="col-md-4 col-6 gallery-item" data-category="sports">
        <div class="gallery-box">
          <img src="/assets/images/logo.png" class="img-fluid" alt="DABSS school emblem">
        </div>
      </div>

      <!-- ADD MORE IMAGES SAME WAY -->

    </div>

  </div>
</section>

<!-- LIGHTBOX MODAL -->
<div id="lightboxModal" class="lightbox">
  <span class="close-lightbox">&times;</span>
  <img class="lightbox-content" id="lightboxImage">
</div>

<?php include("includes/footer.php"); ?>