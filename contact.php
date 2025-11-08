<?php include 'includes/header.php'; ?>

<section class="container py-5">
  <h2>Contact Us</h2>
  <p><strong>Address:</strong> #96 Bayanan, City of Bacoor, Cavite</p>
  <p><strong>Email:</strong> info@sfacbacoor.edu.ph</p>
  <p><strong>Phone:</strong> (046) 417-7322</p>

  <h5 class="mt-4">Send us a message</h5>
  <form action="#" method="post" class="mb-4">
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input type="text" class="form-control" name="name" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" class="form-control" name="email" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Message</label>
      <textarea class="form-control" name="message" rows="4" required></textarea>
    </div>
    <button class="btn btn-primary">Send Message</button>
  </form>
</section>

<?php include 'includes/footer.php'; ?>
