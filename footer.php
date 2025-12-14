<?php
/**
 * Footer template for the GalleryKitch theme.
 * @package GalleryKitch
 * 
 */

?>

    <!-- Footer -->
    <div class="gallery-kitch-footer" id="contact">
        <div class="gallery-kitch-footer-content">
            <div class="gallery-kitch-footer-column">
                <h4>GalleryKitch</h4>
                <p>Experience fine dining redefined. Where every meal is a masterpiece.</p>
                <div class="gallery-kitch-social-links">
                    <a href="#" aria-label="Facebook">f</a>
                    <a href="#" aria-label="Instagram">ig</a>
                    <a href="#" aria-label="Twitter">t</a>
                    <a href="#" aria-label="Youtube">yt</a>
                </div>
            </div>
            <div class="gallery-kitch-footer-column">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#menu" onclick="galleryKitchSmoothScroll('menu')">Our Menu</a></li>
                    <li><a href="#about" onclick="galleryKitchSmoothScroll('about')">About Us</a></li>
                    <li><a href="#" onclick="galleryKitchOpenReservationModal()">Reservations</a></li>
                    <li><a href="#events" onclick="galleryKitchSmoothScroll('events')">Events</a></li>
                </ul>
            </div>
            <div class="gallery-kitch-footer-column">
                <h4>Contact Info</h4>
                <ul>
                    <li>123 Culinary Street</li>
                    <li>New York, NY 10001</li>
                    <li>Phone: (555) 123-4567</li>
                    <li>Email: info@gallerykitch.com</li>
                </ul>
            </div>
            <div class="gallery-kitch-footer-column">
                <h4>Hours</h4>
                <ul>
                    <li>Monday - Thursday: 11AM - 10PM</li>
                    <li>Friday - Saturday: 11AM - 11PM</li>
                    <li>Sunday: 11AM - 9PM</li>
                    <li>Holidays: 12PM - 8PM</li>
                </ul>
            </div>
        </div>
    </div>
    <?php 
    get_sidebar();
    wp_footer(); 
    ?>
</body>
</html>