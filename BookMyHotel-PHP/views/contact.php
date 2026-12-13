<?php
$pageTitle = 'Contact Us';
ob_start();
?>
<div class="container py-5">
    <h1 class="text-center mb-4">Contact Us</h1>
    <p class="text-center text-muted mb-5">Have questions or need help? We'd love to hear from you!</p>
    
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form action="/BookMyHotel-PHP/index.php?page=contact_send" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Your Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required 
                                   placeholder="Enter your full name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required 
                                   placeholder="Enter your email address">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Subject</label>
                            <input type="text" name="subject" class="form-control" 
                                   placeholder="What is this about?">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Message <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="5" required 
                                      placeholder="Tell us how we can help..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-info-circle me-2 text-primary"></i>Contact Information</h5>
                    
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-map-marker-alt text-primary fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Address</h6>
                            <p class="text-muted mb-0">Dubai, United Arab Emirates</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-envelope text-primary fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Email</h6>
                            <p class="text-muted mb-0">info@bookmyhotel.com</p>
                            <p class="text-muted mb-0">support@bookmyhotel.com</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-phone text-primary fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Phone</h6>
                            <p class="text-muted mb-0">+971-4-123-4567</p>
                            <p class="text-muted mb-0">+971-4-123-4568 (24/7 Support)</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-clock text-primary fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Working Hours</h6>
                            <p class="text-muted mb-0">Monday - Friday: 9:00 AM - 6:00 PM</p>
                            <p class="text-muted mb-0">Saturday - Sunday: 10:00 AM - 4:00 PM</p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="text-center">
                        <p class="text-muted small mb-0">We typically respond within 24 hours</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once __DIR__ . '/layouts/header.php';
echo $content;
require_once __DIR__ . '/layouts/footer.php';
?>