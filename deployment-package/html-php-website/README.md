# Scan Tech Group - HTML/PHP Website

Complete HTML/PHP conversion of the Scan Tech Group website with all features and functionality.

## 📁 File Structure

```
html-php/
├── index.php              # Home page with hero slider
├── services.php           # Services overview page
├── service-detail.php     # Dynamic service detail pages
├── about.php             # About us page
├── contact.php           # Contact page with form
├── data/
│   └── content.php       # All website content and data
├── includes/
│   ├── header.php        # Reusable header component
│   └── footer.php        # Reusable footer component
├── css/
│   └── style.css         # Custom styles
└── js/
    └── script.js         # JavaScript functionality
```

## 🚀 Features

### Pages
1. **Home Page (index.php)**
   - Auto-rotating hero slider (6 slides)
   - Chairman message section
   - Services grid (6 services)
   - Animated statistics counter
   - Why choose us section
   - CTA section

2. **Services Page (services.php)**
   - All services overview
   - Alternating layout design
   - Numbered service badges
   - Quick access links grid

3. **Service Detail Pages (service-detail.php)**
   - Dynamic content based on slug
   - Service statistics
   - Capabilities list
   - Related services

4. **About Us Page (about.php)**
   - Company history
   - Vision & Mission
   - Core values
   - Leadership information

5. **Contact Page (contact.php)**
   - Contact information cards
   - Working contact form
   - Success message notification
   - Map placeholder

### Components
- **Header**: Fixed navigation with dropdown menu
- **Footer**: Comprehensive footer with all links
- **Mobile Menu**: Responsive mobile navigation

### JavaScript Features
- Hero slider with auto-play and manual controls
- Animated counter on scroll
- Dropdown menu with hover delay
- Contact form submission handling
- Smooth scrolling
- Mobile menu toggle

## 🛠️ Installation

### Requirements
- PHP 7.4 or higher
- Web server (Apache/Nginx)
- No database required (uses PHP arrays)

### Local Development

#### Option 1: PHP Built-in Server
```bash
cd html-php
php -S localhost:8000
```
Then visit: http://localhost:8000

#### Option 2: Apache/Nginx
1. Copy files to your web server directory
2. Configure virtual host
3. Access via browser

### XAMPP/WAMP
1. Copy `html-php` folder to `htdocs`
2. Visit: http://localhost/html-php

## 🎨 Design Features

- **Dark Theme**: Professional gray-900/800 backgrounds
- **Green Accents**: Emerald-600 (#059669) primary color
- **Tailwind CSS**: Via CDN for easy customization
- **Responsive**: Mobile-first design
- **Animations**: Smooth transitions and hover effects
- **Icons**: SVG icons (no external dependencies)

## 📝 Content Management

All content is stored in `data/content.php`:
- `$headerData` - Navigation items
- `$heroSlides` - Hero slider content
- `$servicesData` - All services information
- `$statsData` - Statistics numbers
- `$aboutData` - About page content
- `$contactData` - Contact information

To update content, simply edit the PHP arrays in `content.php`.

## 🔧 Customization

### Colors
Edit Tailwind config in `includes/header.php`:
```javascript
tailwind.config = {
    theme: {
        extend: {
            colors: {
                // Customize colors here
            }
        }
    }
}
```

### Styles
Add custom CSS in `css/style.css`

### JavaScript
Add custom JS in `js/script.js`

## 📱 Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## 🔍 SEO Ready

- Semantic HTML5
- Clean URL structure
- Fast loading (minimal dependencies)
- Mobile responsive

## 🚀 Production Deployment

1. **Update content** in `data/content.php`
2. **Configure** contact form to send real emails
3. **Add** analytics tracking
4. **Optimize** images
5. **Enable** caching
6. **Set up** HTTPS

### Contact Form Enhancement
To make the contact form send real emails, add this to `contact.php`:

```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);
    
    $to = "info@scantechgroup.com";
    $headers = "From: $email\r\nReply-To: $email";
    
    if (mail($to, $subject, $message, $headers)) {
        $success = true;
    }
}
?>
```

## 📊 Performance

- **No Database**: Fast page loads
- **CDN**: Tailwind CSS via CDN
- **Minimal JS**: Vanilla JavaScript only
- **Optimized**: Clean, efficient code

## 🔐 Security

- Input sanitization in forms
- XSS protection with `htmlspecialchars()`
- No SQL injection (no database)
- CSRF protection recommended for production

## 💡 Tips

1. **Update Images**: Replace placeholder image URLs with your own
2. **Contact Info**: Update phone, email, address in `content.php`
3. **Service Slugs**: Use URL-friendly slugs (e.g., 'information-technology')
4. **Mobile Testing**: Test all features on mobile devices

## 📧 Support

For questions or issues, contact the development team.

## 📄 License

Copyright © 2025 Scan Tech Group. All rights reserved.

---

**Built with**: HTML5, PHP, Tailwind CSS, Vanilla JavaScript
**Version**: 1.0
**Last Updated**: December 2025
