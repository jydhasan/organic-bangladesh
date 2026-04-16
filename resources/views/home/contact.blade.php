@extends('layouts.app')

@section('title', 'Contact Us - Organic Bangladesh')

@section('content')
<div class="container py-5">
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 mb-3">Contact Us</h1>
            <p class="lead">We'd love to hear from you. Get in touch with us for any queries.</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Send us a Message</h5>
                </div>
                <div class="card-body">
                    <form id="contactForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Your Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Your Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject *</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Your Message *</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-paper-plane"></i> Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Contact Information -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Contact Information</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-start mb-4">
                        <div class="me-3">
                            <i class="fas fa-map-marker-alt fa-2x text-success"></i>
                        </div>
                        <div>
                            <h6>Our Office</h6>
                            <p class="mb-0">Dhaka, Bangladesh</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-4">
                        <div class="me-3">
                            <i class="fas fa-phone fa-2x text-success"></i>
                        </div>
                        <div>
                            <h6>Phone Number</h6>
                            <p class="mb-0">+880 1XXX-XXXXXX</p>
                            <small class="text-muted">Mon-Sat, 9AM-6PM</small>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-4">
                        <div class="me-3">
                            <i class="fas fa-envelope fa-2x text-success"></i>
                        </div>
                        <div>
                            <h6>Email Address</h6>
                            <p class="mb-0">info@organicbangladesh.com</p>
                            <p class="mb-0">support@organicbangladesh.com</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            <i class="fas fa-clock fa-2x text-success"></i>
                        </div>
                        <div>
                            <h6>Business Hours</h6>
                            <p class="mb-0">Sunday - Thursday: 9AM - 6PM</p>
                            <p class="mb-0">Friday: 9AM - 1PM</p>
                            <p class="mb-0">Saturday: Closed</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Quick Links</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <a href="{{ route('products.index') }}" class="text-decoration-none text-dark">
                                <i class="fas fa-chevron-right text-success"></i> Shop Products
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('orders.index') }}" class="text-decoration-none text-dark">
                                <i class="fas fa-chevron-right text-success"></i> Track Your Order
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="#" class="text-decoration-none text-dark">
                                <i class="fas fa-chevron-right text-success"></i> FAQ
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="#" class="text-decoration-none text-dark">
                                <i class="fas fa-chevron-right text-success"></i> Shipping Policy
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="#" class="text-decoration-none text-dark">
                                <i class="fas fa-chevron-right text-success"></i> Return Policy
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Map Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Our Location</h5>
                </div>
                <div class="card-body p-0">
                    <div class="ratio ratio-16x9">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.90243443058!2d90.3908182752724!3d23.750864678666336!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8bd552c2b3b%3A0x4e70f117856f0c22!2sBASIS%20Institute%20of%20Technology%20%26%20Management%20(BITM)!5e0!3m2!1sen!2sbd!4v1699966783434!5m2!1sen!2sbd" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form data
    const formData = new FormData(this);
    
    // Simulate form submission (in a real application, you would send this to your server)
    alert('Thank you for your message! We will get back to you soon.');
    this.reset();
});
</script>
@endsection