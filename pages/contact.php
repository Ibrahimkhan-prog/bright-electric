<?php
$pageTitle = 'Book Appointment';
$pageDesc  = 'Contact Bright-Electric Home Services to book an appointment for electrical, HVAC or generator services in Greater Montreal.';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb"><a href="/index.php">Home</a> › Book Appointment</div>
    <h1 class="hero-title" style="font-size:2rem">Book an Appointment</h1>
    <p class="hero-body" style="max-width:540px">Ready to get started? Fill out the form below and our team will reach out to you promptly.</p>
  </div>
</section>

<section class="contact-section" style="padding-top:60px">
  <div class="container contact-inner">

    <div class="contact-form-box">
      <h2 class="contact-form-title">Contact Us</h2>
      <p class="contact-form-sub">We'll get back to you promptly</p>

      <div id="formSuccess" class="form-success" style="display:none">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        <span id="formSuccessMsg"></span>
      </div>

      <form id="contactForm" novalidate>
        <div class="form-row">
          <label for="f-name">Name <span class="required">*</span></label>
          <input type="text" id="f-name" name="name" placeholder="Your full name" autocomplete="name">
          <span class="form-error-msg" id="e-name"></span>
        </div>
        <div class="form-row">
          <label for="f-email">Email <span class="required">*</span></label>
          <input type="email" id="f-email" name="email" placeholder="your@email.com" autocomplete="email">
          <span class="form-error-msg" id="e-email"></span>
        </div>
        <div class="form-row">
          <label for="f-phone">Phone</label>
          <input type="tel" id="f-phone" name="phone" placeholder="(514) 000-0000" autocomplete="tel">
          <span class="form-error-msg" id="e-phone"></span>
        </div>
        <div class="form-row">
          <label>Service(s) Required</label>
          <div class="cb-group">
            <label class="cb-label"><input type="checkbox" name="services" value="Electrical"> Electrical</label>
            <label class="cb-label"><input type="checkbox" name="services" value="Heating / Cooling"> Heating / Cooling</label>
            <label class="cb-label"><input type="checkbox" name="services" value="Service / Maintenance"> Service / Maintenance</label>
            <label class="cb-label"><input type="checkbox" name="services" value="Home Generators"> Home Generators</label>
          </div>
        </div>
        <div class="form-row">
          <label for="f-message">Message <span class="required">*</span></label>
          <textarea id="f-message" name="message" rows="5" placeholder="Tell us about your project or question…"></textarea>
          <span class="form-error-msg" id="e-message"></span>
        </div>
        <button type="submit" id="submitBtn" class="btn btn-primary btn-lg btn-block">
          <span id="submitText">Send Message</span>
          <span id="submitSpinner" style="display:none">Sending…</span>
        </button>
      </form>
    </div>

    <div class="contact-sidebar">
      <div class="contact-map-placeholder">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2798.0!2d-73.638!3d45.434!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDXCsDI2JzAyLjQiTiA3M8KwMzgnMTYuOCJX!5e0!3m2!1sen!2sca!4v1" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Bright-Electric location"></iframe>
      </div>
      <div class="contact-info-card">
        <h3>Get In Touch</h3>
        <div class="ci-row">
          <div class="ci-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
          <div>7864-7862 Elmslie<br>Lasalle, QC H8N 2W6</div>
        </div>
        <div class="ci-row">
          <div class="ci-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.9 13.5a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.81 3h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 10.91a16 16 0 0 0 6 6l.96-.96a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 18.2z"/></svg></div>
          <div><a href="tel:5147687778">(514) 768-7778</a></div>
        </div>
        <div class="ci-row">
          <div class="ci-icon"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
          <div>Mon–Fri: 7:00 am – 6:00 pm<br><strong>Emergency 24/7 — Holidays Included</strong></div>
        </div>
      </div>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
