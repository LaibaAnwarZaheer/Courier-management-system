<style>
    /* Footer */
       
        footer {
            background:var(--primary);
            margin-top: 80px;
            padding: 60px 0 30px;
            border-radius: 30px 30px 0 0;
            color: white;
        }
        .ftr{
            padding-left:65vh;
        }
        
        .link-light {
            text-decoration: none;
            transition: all 0.3s ease;
            color: rgba(255, 255, 255, 0.9) !important;
        }
        
        .link-light:hover {
            color: var(--secondary) !important;
            text-decoration: none;
            transform: translateX(5px);
        }
</style>

<footer class="py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4 mb-lg-0">
                <h5 class="mb-3">Quick Courier</h5>
                <p>Pakistan's trusted courier service, delivering to 250+ cities nationwide with reliability and speed.</p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" class="link-light"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#" class="link-light"><i class="bi bi-twitter fs-5"></i></a>
                    <a href="#" class="link-light"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#" class="link-light"><i class="bi bi-linkedin fs-5"></i></a>
                </div>
            </div>
            <div class="col-lg-4 mb-4 mb-lg-0">
                <h5 class="mb-3">Quick Links</h5>
                <ul class="list-unstyled">
                    <!-- <li class="mb-2"><a href="track.php" class="link-light text-decoration-none"><i class="bi bi-geo me-2"></i> Track Shipment</a></li> -->
                    <li class="mb-2"><a href="services.php" class="link-light text-decoration-none"><i class="bi bi-list-check me-2"></i> Our Services</a></li>
                    <li class="mb-2"><a href="#cities" class="link-light text-decoration-none"><i class="bi bi-geo-alt me-2"></i> Cities We Serve</a></li>
                    <li class="mb-2"><a href="contact.php" class="link-light text-decoration-none"><i class="bi bi-telephone me-2"></i> Contact Us</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h5 class="mb-3">Contact Info</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> 123 Main Street, Karachi, Pakistan</li>
                    <li class="mb-2"><i class="bi bi-telephone me-2"></i> (021) 123-4567</li>
                    <li class="mb-2"><i class="bi bi-envelope me-2"></i> info@quickkar.com</li>
                    <li class="mb-2"><i class="bi bi-clock me-2"></i> Mon-Sat: 9AM - 6PM</li>
                    <li><i class="bi bi-whatsapp me-2"></i> WhatsApp: +92-300-1234567</li>
                </ul>
            </div>
        </div>
        <hr class="my-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="ftr">&copy; <span id="year"></span>Quick Courier. All rights reserved.</div>
            <!-- <div class="small">
                <a class="link-light me-3" href="terms.php">Terms</a>
                <a class="link-light me-3" href="privacy.php">Privacy</a>
                <a class="link-light" href="contact.php#quote">Get a Quote</a>
            </div> -->
        </div>
    </div>
</footer>