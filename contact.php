<?php include 'includes/header.php'; ?>

<section class="contact-hero">
  <div class="container">
    <h1>Contact Us</h1>
    <p>We’re here to help—reach out anytime and we’ll get back to you quickly.</p>
  </div>
</section>

<section class="contact-page">
  <div class="contact-grid">
    <div class="contact-info">
      <h2>Get in Touch</h2>
      <p>
        Have a question or need assistance? Our team is ready to support you.  
        Whether it’s product details, delivery info, or anything else—we’ve got your back.
      </p>
      <ul>
        <li><strong>Email:</strong> support@plugandplay.co.ke</li>
        <li><strong>Phone:</strong> +254 700 123 456</li>
        <li><strong>Location:</strong> Nairobi, Kenya</li>
      </ul>
    </div>

    <div class="contact-form-wrapper">
      <h2>Send Us a Message</h2>
      <form action="send_message.php" method="POST" class="contact-form">
        <div class="form-group">
          <label for="name">Your Name</label>
          <input type="text" id="name" name="name" placeholder="Enter your name" required>
        </div>

        <div class="form-group">
          <label for="email">Your Email</label>
          <input type="email" id="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="form-group">
          <label for="message">Your Message</label>
          <textarea id="message" name="message" rows="5" placeholder="Type your message..." required></textarea>
        </div>

        <button type="submit" class="btn-primary">Send Message</button>
      </form>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
