# Scan Tech Group - Deployment Package

## 📦 Package Contents

This package contains everything you need to deploy the Scan Tech Group website.

### Folder Structure:
```
deployment-package/
├── wordpress-theme/          # WordPress Theme (Recommended)
│   └── scantech/            # Theme folder - upload to wp-content/themes/
│       ├── style.css
│       ├── functions.php
│       ├── header.php
│       ├── footer.php
│       └── [all theme files]
│
├── html-php-website/        # Standalone HTML/PHP Website
│   ├── index.php
│   ├── services.php
│   ├── about.php
│   ├── contact.php
│   └── [all website files]
│
└── DEPLOYMENT-GUIDE.md      # This file
```

---

## 🚀 DEPLOYMENT OPTIONS

Choose ONE of these options based on your needs:

### Option A: WordPress Theme (Recommended)

**Best for:** Easy editing, content management, future updates

**Requirements:**
- WordPress 6.0+
- PHP 7.4+
- MySQL 5.6+

**Deployment Steps:**

1. **Prepare Theme ZIP**
   ```bash
   cd wordpress-theme
   zip -r scantech.zip scantech/
   ```

2. **Upload to WordPress**
   - Login to WordPress Admin
   - Go to: Appearance > Themes > Add New > Upload
   - Upload `scantech.zip`
   - Click "Activate"

3. **Install Required Plugins**
   - Elementor (Free)
   - One Click Demo Import
   - Contact Form 7

4. **Import Demo Content**
   - Go to: Appearance > Import Demo Data
   - Click "Import Demo Data"
   - Wait for completion

5. **Configure Settings**
   - Go to: Appearance > Customize
   - Update company information
   - Upload your logo
   - Set colors if needed

**Done! Your site is live.**

---

### Option B: HTML/PHP Website

**Best for:** Simple hosting, no WordPress needed

**Requirements:**
- PHP 7.4+
- Apache/Nginx web server
- No database required

**Deployment Steps:**

1. **Upload Files via FTP/cPanel**
   ```
   Upload entire html-php-website folder to your web root:
   - public_html/ (cPanel)
   - www/ (some hosts)
   - httpdocs/ (Plesk)
   ```

2. **File Structure on Server**
   ```
   public_html/
   ├── index.php
   ├── services.php
   ├── service-detail.php
   ├── about.php
   ├── contact.php
   ├── data/
   │   └── content.php
   ├── includes/
   │   ├── header.php
   │   └── footer.php
   ├── css/
   │   └── style.css
   └── js/
       └── script.js
   ```

3. **Set Permissions**
   ```bash
   chmod 755 public_html
   chmod 644 public_html/*.php
   chmod 644 public_html/css/*.css
   chmod 644 public_html/js/*.js
   ```

4. **Test Your Site**
   - Visit: http://yourdomain.com
   - Check all pages work
   - Test contact form
   - Check mobile view

**Done! Your site is live.**

---

## 🌐 HOSTING RECOMMENDATIONS

### For WordPress Theme:

**Recommended Hosts:**
- **Bluehost** - Best for beginners, 1-click WordPress
- **SiteGround** - Fast, great support
- **WP Engine** - Premium managed WordPress
- **Kinsta** - High performance
- **Cloudways** - Cloud hosting

**Minimum Requirements:**
- 1 GB RAM
- 10 GB Storage
- SSL Certificate (free with most hosts)
- PHP 7.4+
- MySQL 5.6+

### For HTML/PHP Website:

**Recommended Hosts:**
- **Hostinger** - Affordable, fast
- **A2 Hosting** - Speed optimized
- **InMotion** - Good support
- **Namecheap** - Budget friendly

**Minimum Requirements:**
- PHP 7.4+
- 1 GB Storage
- SSL Certificate

---

## 📋 PRE-DEPLOYMENT CHECKLIST

### Before Upload:

- [ ] Choose deployment option (WordPress or HTML/PHP)
- [ ] Purchase domain name
- [ ] Purchase hosting
- [ ] Have FTP/cPanel credentials ready
- [ ] Prepare your content (logo, images, text)
- [ ] Prepare contact information

### For WordPress:

- [ ] Install WordPress on hosting
- [ ] Note WordPress admin credentials
- [ ] Upload theme
- [ ] Install plugins
- [ ] Import demo data
- [ ] Replace demo content with your content
- [ ] Update contact information
- [ ] Test contact form

### For HTML/PHP:

- [ ] Upload all files via FTP
- [ ] Check file permissions
- [ ] Update content in data/content.php
- [ ] Update contact information
- [ ] Configure contact form (optional: add PHP mail)
- [ ] Test all pages

---

## 🔧 POST-DEPLOYMENT SETUP

### 1. SSL Certificate (HTTPS)
```
Most hosts offer free SSL via Let's Encrypt:
- cPanel: SSL/TLS Status > Run AutoSSL
- Or use host's control panel
- Force HTTPS in settings
```

### 2. Email Setup
```
For WordPress:
- Install WP Mail SMTP plugin
- Configure with your email service

For HTML/PHP:
- Edit contact.php
- Add PHP mail() function or SMTP
```

### 3. Google Analytics
```
1. Create Google Analytics account
2. Get tracking code
3. WordPress: Install plugin or add to header
4. HTML/PHP: Add to includes/header.php before </head>
```

### 4. Performance
```
WordPress:
- Install WP Rocket or W3 Total Cache
- Enable caching
- Optimize images

HTML/PHP:
- Enable gzip compression (.htaccess)
- Browser caching
- Minify CSS/JS
```

---

## 🔐 SECURITY RECOMMENDATIONS

### WordPress:
```
- Keep WordPress updated
- Keep plugins updated
- Use strong passwords
- Install Wordfence Security plugin
- Regular backups (UpdraftPlus)
- Change admin username from "admin"
- Limit login attempts
```

### HTML/PHP:
```
- Use strong FTP passwords
- Keep PHP updated
- Disable directory listing
- Use HTTPS only
- Regular file backups
- Monitor server logs
```

---

## 📧 CONTACT FORM SETUP

### WordPress (Contact Form 7):
```
Already configured! Just test it works.
Emails will be sent to your WordPress admin email.

To change:
- Plugins > Contact Form 7
- Edit form
- Change "To:" email address
```

### HTML/PHP (Manual Setup):

Add this to contact.php to enable real email:

```php
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);
    
    $to = "info@scantechgroup.com"; // CHANGE THIS
    $email_subject = "New Contact Form: $subject";
    $email_body = "Name: $name\nEmail: $email\n\nMessage:\n$message";
    $headers = "From: $email\r\nReply-To: $email";
    
    if (mail($to, $email_subject, $email_body, $headers)) {
        $success = true;
    }
}
?>
```

---

## 🌍 DOMAIN CONFIGURATION

### Point Domain to Hosting:

1. **Get Nameservers from Host**
   - Found in hosting welcome email
   - Or in hosting control panel

2. **Update Domain DNS**
   - Login to domain registrar
   - Find DNS settings
   - Update nameservers
   - Wait 24-48 hours for propagation

3. **Verify**
   - Check: https://www.whatsmydns.net
   - Enter your domain
   - Should show your hosting IP

---

## 📱 MOBILE TESTING

After deployment, test on:
- iPhone (Safari)
- Android (Chrome)
- iPad/Tablet
- Different screen sizes

Test these features:
- [ ] Navigation menu
- [ ] All pages load
- [ ] Images display correctly
- [ ] Forms work
- [ ] Buttons clickable
- [ ] Text readable

---

## 🐛 TROUBLESHOOTING

### WordPress Issues:

**White Screen:**
```
- Increase PHP memory in wp-config.php:
  define('WP_MEMORY_LIMIT', '256M');
```

**Elementor Not Loading:**
```
- Elementor > Tools > Regenerate CSS
- Clear browser cache
```

**404 Errors:**
```
- Settings > Permalinks > Save Changes
```

### HTML/PHP Issues:

**500 Error:**
```
- Check .htaccess file
- Check PHP version (needs 7.4+)
- Check file permissions
```

**Contact Form Not Working:**
```
- Check PHP mail is enabled on server
- Add SMTP configuration
- Check spam folder
```

**Images Not Loading:**
```
- Check file paths are correct
- Check file permissions (644)
- Re-upload images
```

---

## 📞 SUPPORT RESOURCES

### WordPress:
- WordPress Support: wordpress.org/support
- Elementor Help: elementor.com/help
- Plugin Support: Via plugin pages

### General:
- Your Hosting Support (24/7 for most hosts)
- cPanel Documentation
- PHP Documentation

---

## ✅ FINAL CHECKLIST

Before announcing your site:

- [ ] All pages working
- [ ] All links working
- [ ] Contact form tested and working
- [ ] Mobile responsive checked
- [ ] SSL certificate installed (HTTPS)
- [ ] Google Analytics installed
- [ ] Favicon uploaded
- [ ] Logo uploaded
- [ ] Company information updated
- [ ] Privacy policy page (if needed)
- [ ] Terms of service page (if needed)
- [ ] Social media links added
- [ ] Speed tested (Google PageSpeed)
- [ ] SEO basics done (page titles, descriptions)
- [ ] Backup system in place
- [ ] Security plugin installed (if WordPress)

---

## 🎉 YOU'RE READY TO LAUNCH!

Your website is professional, modern, and ready for visitors.

**Next Steps After Launch:**
1. Submit site to Google Search Console
2. Create social media accounts
3. Start content marketing
4. Monitor analytics
5. Regular updates and maintenance

---

**Need Help?**
Contact: info@scantechgroup.com

**Version:** 1.0.0
**Last Updated:** December 2025
