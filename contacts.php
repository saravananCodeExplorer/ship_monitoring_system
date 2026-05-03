<?php include 'includes/public_header.php'; ?>

<div class="container py-5 my-5">
    <div class="row g-5">
        <div class="col-lg-5">
            <h1 class="display-5 fw-bold mb-4 text-primary">Get in Touch</h1>
            <p class="text-muted fs-5 mb-5">Have questions about our monitoring solutions? Our maritime experts are ready to assist you 24/7.</p>
            
            <div class="d-flex align-items-center mb-4">
                <div class="fs-3 text-info me-3"><i class="bi bi-geo-alt-fill"></i></div>
                <div>
                    <h6 class="fw-bold mb-0">Global Headquarters</h6>
                    <p class="text-muted mb-0">123 Ocean Street, Maritime City, MC 45678</p>
                </div>
            </div>

            <div class="d-flex align-items-center mb-4">
                <div class="fs-3 text-info me-3"><i class="bi bi-envelope-at-fill"></i></div>
                <div>
                    <h6 class="fw-bold mb-0">Email Support</h6>
                    <p class="text-muted mb-0">venkatesan0912d@gmail.com</p>
                </div>
            </div>

            <div class="d-flex align-items-center mb-4">
                <div class="fs-3 text-info me-3"><i class="bi bi-telephone-outbound-fill"></i></div>
                <div>
                    <h6 class="fw-bold mb-0">24/7 Hotline</h6>
                    <p class="text-muted mb-0">+123 4567 890</p>
                </div>
            </div>

            <div class="mt-5">
                <h6 class="fw-bold mb-3">Follow Us</h6>
                <div class="d-flex gap-3">
                    <a href="#" class="btn btn-outline-primary rounded-circle"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-outline-primary rounded-circle"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="btn btn-outline-primary rounded-circle"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-lg rounded-4 p-4">
                <h3 class="fw-bold mb-4">Send a Message</h3>
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i> Message sent successfully! We will contact you soon.
                    </div>
                <?php endif; ?>
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Something went wrong. Please try again.
                    </div>
                <?php endif; ?>
                <form action="php/submit_contact.php" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">FULL NAME</label>
                            <input type="text" name="full_name" class="form-control" placeholder="John Doe" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">EMAIL ADDRESS</label>
                            <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">SUBJECT</label>
                            <input type="text" name="subject" class="form-control" placeholder="How can we help?" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">MESSAGE</label>
                            <textarea name="message" class="form-control" rows="5" placeholder="Type your message here..." required></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill py-3">SEND MESSAGE <i class="bi bi-send ms-2"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Map Section -->
<div class="container-fluid p-0 mt-5">
    <div class="ratio ratio-21x9" style="min-height: 400px;">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d387193.305935303!2d-74.25986548248684!3d40.69714941932609!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>

<?php include 'includes/public_footer.php'; ?>
