<?php include 'includes/header.php'; ?>

<!-- Announcement bar -->
<div class="announcement-bar bg-danger text-white py-2">
  <div class="container d-flex justify-content-center">
    <strong>Announcements:</strong>&nbsp; BALL TRIAL for Grades 1-7 students &nbsp;(<em>Oct 17, 2025</em>)
  </div>
</div>

<section id="hero" class="hero-section d-flex align-items-center justify-content-center text-center text-white">

  <!-- Overlay -->
  <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0,0,0,0.45);"></div>

  <div class="container position-relative">
    <img src="assets/img/sfac_logo.png" alt="SFAC Logo" class="mb-3" style="height: 110px;">
    <h1 class="display-5 fw-bold">Welcome to Saint Francis of Assisi College – Bacoor</h1>
    <p class="lead mb-4">#96 Bayanan, City of Bacoor, Cavite</p>
    <a href="#campus-life" class="btn btn-outline-light rounded-pill">See More</a>
  </div>
</section>

<!-- Sections preview -->
<section class="py-5">
  <div class="container">
    <div class="row">
      <!-- Card 1: Programs Offered -->
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body">
            <h5 class="card-title fw-bold text-danger">Programs Offered</h5>
            <p class="card-text text-muted">Senior High, College Programs, Short Courses.</p>
            <a href="programs_offered.php" class="stretched-link text-decoration-none">Learn more</a>
          </div>
        </div>
      </div>

      <!-- Card 2: Admission -->
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body">
            <h5 class="card-title fw-bold text-danger">Admission</h5>
            <p class="card-text text-muted">Enrollment schedules and requirements.</p>
            <a href="admission.php" class="stretched-link text-decoration-none">Apply now</a>
          </div>
        </div>
      </div>

      <!-- Card 3: Announcements -->
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body">
            <h5 class="card-title fw-bold text-danger">Announcements</h5>
            <p class="card-text text-muted">Latest campus news and events.</p>
            <a href="announcements.php" class="stretched-link text-decoration-none">View announcements</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Campus Life Section -->
<section id="campus-life" class="campus-life py-5 bg-light">
  <div class="container text-center">
    <h2 class="fw-bold mb-4 text-danger">Campus Life at SFAC Bacoor</h2>
    <p class="text-muted mb-5">Experience excellence, service, and faith through our vibrant campus activities and facilities.</p>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card border-0 shadow-sm">
          <img src="assets/img/school/1.jpg" class="card-img-top" alt="Campus View">
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 shadow-sm">
          <img src="assets/img/school/2.jpg" class="card-img-top" alt="Students">
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 shadow-sm">
          <img src="assets/img/school/3.jpg" class="card-img-top" alt="Activities">
        </div>
      </div>
    </div>

    <a href="#hero" class="btn btn-outline-danger mt-4 rounded-pill">See More Photos</a>
  </div>
</section>

<!-- Back to Top Button -->
<button id="backToTop" class="btn btn-danger rounded-circle position-fixed" title="Go to top"
  style="bottom: 30px; right: 30px; display: none; z-index: 1000;">
  <i class="bi bi-arrow-up"></i>
</button>

<script>
// Smooth scroll for "See More"
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    document.querySelector(this.getAttribute('href')).scrollIntoView({
      behavior: 'smooth'
    });
  });
});

// Back to top visibility
const backToTop = document.getElementById('backToTop');
window.onscroll = function() {
  if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
    backToTop.style.display = "block";
  } else {
    backToTop.style.display = "none";
  }
};

// Scroll to top
backToTop.addEventListener('click', () => {
  window.scrollTo({top: 0, behavior: 'smooth'});
});
</script>

<?php include 'includes/footer.php'; ?>
