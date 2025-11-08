<?php include 'includes/header.php'; ?>

<div class="container py-5">
  <h1 class="text-center text-danger fw-bold mb-4">Student Services</h1>

  <div class="accordion" id="servicesAccordion">

    <!-- Bacoor -->
    <div class="accordion-item mb-3 border-0 shadow-sm">
      <h2 class="accordion-header" id="headingBacoor">
        <button class="accordion-button fw-bold text-danger d-flex justify-content-between align-items-center" type="button"
          data-bs-toggle="collapse" data-bs-target="#collapseBacoor" aria-expanded="true" aria-controls="collapseBacoor">
          Bacoor Campus
          <i class="bi bi-chevron-down ms-2 toggle-icon"></i>
        </button>
      </h2>
      <div id="collapseBacoor" class="accordion-collapse collapse show" aria-labelledby="headingBacoor" data-bs-parent="#servicesAccordion">
        <div class="accordion-body">
          <ul class="list-group list-group-flush">
            <li class="list-group-item"><a href="#" class="text-decoration-none text-dark">HED Enrollment</a></li>
            <li class="list-group-item"><a href="#" class="text-decoration-none text-dark">HED Online Grade</a></li>
            <li class="list-group-item"><a href="#" class="text-decoration-none text-dark">HED GCS</a></li>
            <li class="list-group-item"><a href="#" class="text-decoration-none text-dark">SFAC | SAS OPAC</a></li>
            <li class="list-group-item"><a href="#" class="text-decoration-none text-dark">Alumni Tracer</a></li>
            <li class="list-group-item"><a href="#" class="text-decoration-none text-dark">BED Enrollment</a></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Las Piñas -->
    <div class="accordion-item border-0 shadow-sm">
      <h2 class="accordion-header" id="headingLasPinas">
        <button class="accordion-button collapsed fw-bold text-danger d-flex justify-content-between align-items-center" type="button"
          data-bs-toggle="collapse" data-bs-target="#collapseLasPinas" aria-expanded="false" aria-controls="collapseLasPinas">
          Las Piñas Campus
          <i class="bi bi-chevron-down ms-2 toggle-icon"></i>
        </button>
      </h2>
      <div id="collapseLasPinas" class="accordion-collapse collapse" aria-labelledby="headingLasPinas" data-bs-parent="#servicesAccordion">
        <div class="accordion-body">
          <ul class="list-group list-group-flush">
            <li class="list-group-item"><a href="#" class="text-decoration-none text-dark">HED Enrollment</a></li>
            <li class="list-group-item"><a href="#" class="text-decoration-none text-dark">HED Online Grade</a></li>
            <li class="list-group-item"><a href="#" class="text-decoration-none text-dark">HED GCS</a></li>
            <li class="list-group-item"><a href="#" class="text-decoration-none text-dark">SFAC | SAS OPAC</a></li>
            <li class="list-group-item"><a href="#" class="text-decoration-none text-dark">Alumni Tracer</a></li>
            <li class="list-group-item"><a href="#" class="text-decoration-none text-dark">BED Enrollment</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Back to top button -->
<button type="button" class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-4" id="backToTopBtn">
  <i class="bi bi-arrow-up"></i>
</button>

<script>
  // Back to top button
  const btn = document.getElementById("backToTopBtn");
  window.addEventListener("scroll", () => {
    btn.style.display = window.scrollY > 200 ? "block" : "none";
  });
  btn.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  // Rotate chevron (v arrow)
  const accordions = document.querySelectorAll('.accordion-button');
  accordions.forEach(button => {
    button.addEventListener('click', () => {
      const icon = button.querySelector('.toggle-icon');
      if (button.classList.contains('collapsed')) {
        icon.classList.remove('bi-chevron-up');
        icon.classList.add('bi-chevron-down');
      } else {
        icon.classList.remove('bi-chevron-down');
        icon.classList.add('bi-chevron-up');
      }
    });
  });
</script>

<?php include 'includes/footer.php'; ?>
