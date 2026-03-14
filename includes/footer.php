<footer class="footer mt-5 text-white pt-5">
    <div class="container">
        <div class="row">

            <div class="col-md-4">
                <h5>DANIEL ALEX BINDAH SCHOOL SYSTEM</h5>
                <p>Motto: "Application of Knowledge is Power"</p>
            </div>

            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="about.php">About</a></li>
                    <li><a href="academic.php">Academic</a></li>
                    <li><a href="admission.php">Admission</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>

            <div class="col-md-4">
                <h5>Contact</h5>
                <p>Email: dabss196@gmail.com</p>
                <p>Registrar: 0776-539-492</p>
            </div>

        </div>

        <hr class="bg-light">

        <div class="text-center pb-3 footer-credit">
          © <?php echo date("Y"); ?> DABSS. All Rights Reserved. Developed by
          <a href="https://tecliberiagroup.com" target="_blank" rel="noopener noreferrer">Tec Liberia Group</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function toggleContact() {
    const contactOptions = document.getElementById('contactOptions');
    if (contactOptions) {
        contactOptions.classList.toggle('show');
    }
}

// Close contact options when clicking outside
document.addEventListener('click', function(event) {
    const contactFloat = document.querySelector('.contact-float');
    const contactOptions = document.getElementById('contactOptions');
    
    if (contactFloat && !contactFloat.contains(event.target)) {
        if (contactOptions && contactOptions.classList.contains('show')) {
            contactOptions.classList.remove('show');
        }
    }
});
</script>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
if (window.AOS) {
  AOS.init({
    duration: 900,
    once: true,
    easing: "ease-out-cubic"
  });
}
</script>


<script>
const countdown = document.getElementById("countdown");
const daysEl = document.getElementById("days");
const hoursEl = document.getElementById("hours");
const minutesEl = document.getElementById("minutes");
const secondsEl = document.getElementById("seconds");

if (countdown && daysEl && hoursEl && minutesEl && secondsEl) {
  const countdownDate = new Date("August 30, 2026 00:00:00").getTime();

  const timer = setInterval(function () {
    const now = new Date().getTime();
    const distance = countdownDate - now;

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    daysEl.textContent = days;
    hoursEl.textContent = hours;
    minutesEl.textContent = minutes;
    secondsEl.textContent = seconds;

    if (distance < 0) {
      clearInterval(timer);
      countdown.innerHTML = "<h4>Admissions Closing Soon!</h4>";
    }
  }, 1000);
}

const startCounter = (counter) => {
    const target = +counter.getAttribute('data-target');
    const speed = 200;
    const increment = target / speed;

    const updateCount = () => {
        const count = +counter.innerText;

        if (count < target) {
            counter.innerText = Math.ceil(count + increment);
            setTimeout(updateCount, 15);
        } else {
            counter.innerText = target + "+";
        }
    };

    updateCount();
};

const counters = document.querySelectorAll('.counter');

if (counters.length > 0) {
  const counterObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            startCounter(entry.target);
            counterObserver.unobserve(entry.target);
        }
    });
  }, { threshold: 0.5 });

  counters.forEach(counter => {
    counterObserver.observe(counter);
  });
}
</script>


<script>
// FILTER
const filterBtns = document.querySelectorAll('.filter-btn');
const galleryItems = document.querySelectorAll('.gallery-item');

if (filterBtns.length > 0 && galleryItems.length > 0) {
  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {

      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const filter = btn.getAttribute('data-filter');

      galleryItems.forEach(item => {
        if (filter === "all" || item.dataset.category === filter) {
          item.style.display = "block";
        } else {
          item.style.display = "none";
        }
      });

    });
  });
}

// LIGHTBOX
const images = document.querySelectorAll('.gallery-box img');
const modal = document.getElementById('lightboxModal');
const modalImg = document.getElementById('lightboxImage');
const closeBtn = document.querySelector('.close-lightbox');

if (images.length > 0 && modal && modalImg && closeBtn) {
  images.forEach(img => {
    img.addEventListener('click', function() {
      modal.style.display = "block";
      modalImg.src = this.src;
    });
  });

  closeBtn.onclick = function() {
    modal.style.display = "none";
  };

  window.onclick = function(event) {
    if (event.target == modal) {
      modal.style.display = "none";
    }
  };
}

// Apply lightweight fade-up reveal animation to sections and cards.
document.addEventListener('DOMContentLoaded', function() {
  const revealTargets = document.querySelectorAll('section, .why-card, .value-card, .stat-card, .academic-card, .teacher-card, .board-card, .performance-card, .gallery-box, .form-shell, .info-card, .quick-card, .gallery-stat, .subject-box, .accordion-item, .table, .admission-form, .contact-form');

  revealTargets.forEach((el, index) => {
    if (!el.hasAttribute('data-aos')) {
      el.classList.add('reveal-on-scroll');
      el.style.transitionDelay = Math.min(index * 40, 260) + 'ms';
    }
  });

  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  document.querySelectorAll('.reveal-on-scroll').forEach(el => revealObserver.observe(el));
});
</script>

</body>
</html>