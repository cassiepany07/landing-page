<footer class="text-white text-center py-4 mt-5" style="background-color: #8B0000;">
  <div class="container">
    <p class="mb-1">&copy; <?php echo date('Y'); ?> Saint Francis of Assisi College - Bacoor Campus</p>
    <p class="mb-0 small text-light">Excellence. Service. Faith.</p>
  </div>
</footer>

<!-- Back to Top Button -->
<button id="backToTop" title="Go to top" class="btn btn-danger rounded-circle position-fixed shadow"
        style="bottom: 30px; right: 30px; display: none; z-index: 1000; background-color: #a30000; border: none;">
  <i class="bi bi-arrow-up text-white"></i>
</button>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Dropdown Script (for Bacoor / Las Piñas toggle) -->
<script>
document.querySelectorAll('.dropdown-submenu .dropdown-toggle').forEach(function(element) {
  element.addEventListener('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    const nextMenu = this.nextElementSibling;
    if (nextMenu) {
      nextMenu.classList.toggle('show');
    }
  });
});

document.addEventListener('click', function() {
  document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
    menu.classList.remove('show');
  });
});

// Back to Top button visibility
const backToTop = document.getElementById("backToTop");
window.addEventListener("scroll", function() {
  backToTop.style.display = window.scrollY > 300 ? "block" : "none";
});

backToTop.addEventListener("click", function() {
  window.scrollTo({ top: 0, behavior: "smooth" });
});
</script>

</body>
</html>
