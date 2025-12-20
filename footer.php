<?php
/**
 * Footer template for the GalleryKitch theme.
 * @package GalleryKitch
 */

// Get theme settings
$settings = get_option('gallerykitch_settings', array());

// Footer settings
$footer_title = isset($settings['footer_title']) ? $settings['footer_title'] : 'GalleryKitch';
$footer_description = isset($settings['footer_description']) ? $settings['footer_description'] : 'Experience fine dining redefined. Where every meal is a masterpiece.';
$show_social = isset($settings['footer_show_social']) ? $settings['footer_show_social'] : true;
$show_quick_links = isset($settings['footer_show_quick_links']) ? $settings['footer_show_quick_links'] : true;
$show_contact = isset($settings['footer_show_contact']) ? $settings['footer_show_contact'] : true;
$show_hours = isset($settings['footer_show_hours']) ? $settings['footer_show_hours'] : true;

// Social media
$facebook = isset($settings['social_facebook']) ? $settings['social_facebook'] : '';
$instagram = isset($settings['social_instagram']) ? $settings['social_instagram'] : '';
$twitter = isset($settings['social_twitter']) ? $settings['social_twitter'] : '';
$youtube = isset($settings['social_youtube']) ? $settings['social_youtube'] : '';

// Contact info
$street = isset($settings['contact_street']) ? $settings['contact_street'] : '123 Culinary Street';
$city_state = isset($settings['contact_city_state']) ? $settings['contact_city_state'] : 'New York, NY 10001';
$phone = isset($settings['phone_number']) ? $settings['phone_number'] : '(555) 123-4567';
$email = isset($settings['email']) ? $settings['email'] : 'info@gallerykitch.com';

// Business hours
$hours_mon_thu = isset($settings['hours_monday_thursday']) ? $settings['hours_monday_thursday'] : 'Monday - Thursday: 11AM - 10PM';
$hours_fri_sat = isset($settings['hours_friday_saturday']) ? $settings['hours_friday_saturday'] : 'Friday - Saturday: 11AM - 11PM';
$hours_sun = isset($settings['hours_sunday']) ? $settings['hours_sunday'] : 'Sunday: 11AM - 9PM';
$hours_holidays = isset($settings['hours_holidays']) ? $settings['hours_holidays'] : 'Holidays: 12PM - 8PM';
?>

    <!-- Footer -->
    <div class="gallery-kitch-footer" id="contact">
        <div class="gallery-kitch-footer-content">
            
            <!-- About Column -->
            <div class="gallery-kitch-footer-column">
                <h4><?php echo esc_html($footer_title); ?></h4>
                <p><?php echo esc_html($footer_description); ?></p>
                
                <?php if ($show_social && ($facebook || $instagram || $twitter || $youtube)) : ?>
                <div class="gallery-kitch-social-links">
                    <?php if (!empty($facebook)) : ?>
                        <a href="<?php echo esc_url($facebook); ?>" aria-label="Facebook" target="_blank" rel="noopener noreferrer">f</a>
                    <?php endif; ?>
                    
                    <?php if (!empty($instagram)) : ?>
                        <a href="<?php echo esc_url($instagram); ?>" aria-label="Instagram" target="_blank" rel="noopener noreferrer">ig</a>
                    <?php endif; ?>
                    
                    <?php if (!empty($twitter)) : ?>
                        <a href="<?php echo esc_url($twitter); ?>" aria-label="Twitter" target="_blank" rel="noopener noreferrer">t</a>
                    <?php endif; ?>
                    
                    <?php if (!empty($youtube)) : ?>
                        <a href="<?php echo esc_url($youtube); ?>" aria-label="Youtube" target="_blank" rel="noopener noreferrer">yt</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Quick Links Column -->
            <?php if ($show_quick_links) : ?>
            <div class="gallery-kitch-footer-column">
                <h4>Quick Links</h4>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => '',
                    'fallback_cb'    => 'gallerykitch_footer_default_menu',
                    'depth'          => 1,
                ));
                ?>
            </div>
            <?php endif; ?>
            
            <!-- Contact Info Column -->
            <?php if ($show_contact) : ?>
            <div class="gallery-kitch-footer-column">
                <h4>Contact Info</h4>
                <ul>
                    <?php if (!empty($street)) : ?>
                        <li><?php echo esc_html($street); ?></li>
                    <?php endif; ?>
                    
                    <?php if (!empty($city_state)) : ?>
                        <li><?php echo esc_html($city_state); ?></li>
                    <?php endif; ?>
                    
                    <?php if (!empty($phone)) : ?>
                        <li>Phone: <?php echo esc_html($phone); ?></li>
                    <?php endif; ?>
                    
                    <?php if (!empty($email)) : ?>
                        <li>Email: <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <!-- Business Hours Column -->
            <?php if ($show_hours) : ?>
            <div class="gallery-kitch-footer-column">
                <h4>Hours</h4>
                <ul>
                    <?php if (!empty($hours_mon_thu)) : ?>
                        <li><?php echo esc_html($hours_mon_thu); ?></li>
                    <?php endif; ?>
                    
                    <?php if (!empty($hours_fri_sat)) : ?>
                        <li><?php echo esc_html($hours_fri_sat); ?></li>
                    <?php endif; ?>
                    
                    <?php if (!empty($hours_sun)) : ?>
                        <li><?php echo esc_html($hours_sun); ?></li>
                    <?php endif; ?>
                    
                    <?php if (!empty($hours_holidays)) : ?>
                        <li><?php echo esc_html($hours_holidays); ?></li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php endif; ?>
            
        </div>
    </div>
    
    <?php 
    get_sidebar();
    wp_footer(); 
    ?>
</body>
</html>