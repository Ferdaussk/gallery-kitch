GALLERYKITCH THEME
===================

Description
-----------
GalleryKitch is a modern, responsive WordPress theme designed specifically for restaurants, cafes, and food-related businesses. The theme features elegant design with WooCommerce integration for online ordering, table reservation system, and beautiful product displays.

Version: 1.0.0
Author: [Your Name/Company]
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: restaurant, food, cafe, e-commerce, woocommerce, responsive, reservation

Features
--------
✅ WooCommerce Integration
✅ Responsive Design
✅ Customizer Options
✅ Reservation System
✅ AJAX Shopping Cart
✅ Dynamic Product Categories
✅ Hero Section with Customizable Text
✅ Features Bar
✅ Product Filtering by Categories
✅ Beautiful Menu Display
✅ Custom Post Type for Reservations
✅ Contact Form Integration

Requirements
------------
- WordPress 5.0 or higher
- PHP 7.4 or higher
- WooCommerce Plugin (for full functionality)
- MySQL 5.6 or higher

Installation
------------

Method 1: WordPress Dashboard
1. Go to Appearance → Themes → Add New
2. Click "Upload Theme"
3. Choose the gallerykitch.zip file
4. Click "Install Now"
5. Activate the theme

Method 2: FTP Upload
1. Unzip the gallerykitch.zip file
2. Upload the gallerykitch folder to /wp-content/themes/
3. Go to Appearance → Themes
4. Activate GalleryKitch theme

Theme Setup
-----------

Step 1: Install Required Plugins
1. After activation, install and activate WooCommerce
2. Recommended plugins:
   - Contact Form 7 (for reservation forms)
   - Yoast SEO (for SEO optimization)

Step 2: Configure WooCommerce
1. Go to WooCommerce → Settings
2. Set up your store location, currency, and payment methods
3. Add your products with categories

Step 3: Customize Theme
1. Go to Appearance → Customize
2. Customize these sections:
   - Site Identity (Logo, Title, Tagline)
   - Hero Section (Title, Subtitle, Description)
   - Features Bar (Feature items list)
   - Menu Section (Title, Description)

Step 4: Add Content
1. Create pages: Home, Menu, About, Contact
2. Set Home as your front page (Settings → Reading)
3. Add products in WooCommerce
4. Create navigation menus (Appearance → Menus)

Theme Structure
---------------
gallerykitch/
├── front-page.php        # Front page template
├── functions.php         # Theme functions
├── style.css            # Main stylesheet
├── index.php            # Main template
├── header.php           # Header template
├── footer.php           # Footer template
├── screenshot.png       # Theme screenshot
├── assets/
│   ├── css/
│   │   ├── style.css    # Compiled CSS
│   │   └── custom.css   # Additional styles
│   └── js/
│       ├── scripts.js   # Main JavaScript
│       └── woocommerce.js # WooCommerce functions
└── template-parts/
    └── content-product.php # Product display template

Customization
-------------

1. Colors and Typography
   - Use Appearance → Customize → Colors
   - Customize in style.css or use child theme

2. Custom CSS
   - Go to Appearance → Customize → Additional CSS
   - Add your custom styles here

3. Child Theme (Recommended)
   Create a child theme for customizations:
   