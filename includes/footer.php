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

        <div class="text-center pb-3">
            © <?php echo date("Y"); ?> DABSS. All Rights Reserved.
        </div>
    </div>
</footer>

<script>
const countdownDate = new Date("August 30, 2026 00:00:00").getTime();

const x = setInterval(function() {

  const now = new Date().getTime();
  const distance = countdownDate - now;

  const days = Math.floor(distance / (1000 * 60 * 60 * 24));
  const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  const seconds = Math.floor((distance % (1000 * 60)) / 1000);

  document.getElementById("days").innerHTML = days;
  document.getElementById("hours").innerHTML = hours;
  document.getElementById("minutes").innerHTML = minutes;
  document.getElementById("seconds").innerHTML = seconds;

  if (distance < 0) {
    clearInterval(x);
    document.getElementById("countdown").innerHTML = 
      "<h4>Admissions Closing Soon!</h4>";
  }

}, 1000);
</script>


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
  AOS.init({
    duration: 1000,
    once: true
  });
</script>


<script>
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

const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            startCounter(entry.target);
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

counters.forEach(counter => {
    observer.observe(counter);
});
</script>


<script>
// FILTER
const filterBtns = document.querySelectorAll('.filter-btn');
const galleryItems = document.querySelectorAll('.gallery-item');

filterBtns.forEach(btn => {
  btn.addEventListener('click', () => {

    filterBtns.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const filter = btn.getAttribute('data-filter');

    galleryItems.forEach(item => {
      if(filter === "all" || item.dataset.category === filter){
        item.style.display = "block";
      } else {
        item.style.display = "none";
      }
    });

  });
});

// LIGHTBOX
const images = document.querySelectorAll('.gallery-box img');
const modal = document.getElementById('lightboxModal');
const modalImg = document.getElementById('lightboxImage');
const closeBtn = document.querySelector('.close-lightbox');

images.forEach(img => {
  img.addEventListener('click', function(){
    modal.style.display = "block";
    modalImg.src = this.src;
  });
});

closeBtn.onclick = function(){
  modal.style.display = "none";
};

window.onclick = function(event){
  if(event.target == modal){
    modal.style.display = "none";
  }
};
</script>

</body>
</html>