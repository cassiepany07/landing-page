// assets/js/main.js - simple interactions
document.addEventListener('DOMContentLoaded', function(){
  // Intersection observer for sections
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if(e.isIntersecting) e.target.classList.add('in-view');
    });
  }, {threshold:0.1});

  document.querySelectorAll('section').forEach(s => obs.observe(s));

  // Simple form handler (no backend) for contact page
  const form = document.querySelector('form');
  if(form){
    form.addEventListener('submit', function(e){
      e.preventDefault();
      alert('Message sent (demo). Thank you!');
      form.reset();
    });
  }
});

// ===== Scroll to Top Button =====
let backToTop = document.getElementById("backToTop");

window.onscroll = function() {
  if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
    backToTop.style.display = "block";
  } else {
    backToTop.style.display = "none";
  }
};

backToTop.addEventListener("click", function() {
  window.scrollTo({ top: 0, behavior: "smooth" });
});
