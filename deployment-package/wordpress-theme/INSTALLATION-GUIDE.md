# Scan Tech Group - Complete Installation Guide

## 🚀 Quick Installation (Recommended)

### Method 1: One-Click Demo Import (Easiest)

1. **Upload and Activate Theme**
   - Upload `scantech.zip` to WordPress
   - Go to Appearance > Themes > Add New > Upload
   - Activate the theme

2. **Install Required Plugins**
   - Elementor (Free) - REQUIRED
   - One Click Demo Import - REQUIRED
   - Contact Form 7 - Recommended

3. **Import Demo Content**
   - Go to Appearance > Import Demo Data
   - Click "Import Demo Data" button
   - Wait for completion (2-3 minutes)
   - Done! Your site is ready

### Method 2: WP-CLI Automated Installation

```bash
cd wp-content/themes/scantech
chmod +x install.sh
./install.sh
```

This will automatically:
- Install all required plugins
- Import demo content
- Configure menus
- Set homepage
- Apply theme settings

---

## 📋 Manual Installation (Step by Step)

### Step 1: Install WordPress
- Fresh WordPress installation
- PHP 7.4 or higher
- MySQL 5.6 or higher

### Step 2: Upload Theme
```
1. Download scantech.zip
2. Go to: Appearance > Themes > Add New
3. Click "Upload Theme"
4. Choose scantech.zip
5. Click "Install Now"
6. Click "Activate"
```

### Step 3: Install Plugins

**Required Plugins:**
1. **Elementor** (Free)
   - Go to: Plugins > Add New
   - Search: "Elementor"
   - Install and Activate

2. **Contact Form 7**
   - Search: "Contact Form 7"
   - Install and Activate

**Recommended Plugins:**
- One Click Demo Import (for easy demo import)
- Elementor Pro (advanced features)
- WP Rocket (caching)
- Yoast SEO

### Step 4: Configure Settings

#### A. Permalinks
```
Settings > Permalinks
Select: "Post name"
Click "Save Changes"
```

#### B. Homepage
```
Settings > Reading
Select: "A static page"
Homepage: Select "Home"
Posts page: Select "Blog" (if created)
Click "Save Changes"
```

#### C. Menus
```
Appearance > Menus
Create new menu: "Primary Menu"
Add Pages:
  - Home
  - Services
  - About Us
  - Contact
Menu Settings: Check "Primary Menu"
Click "Save Menu"
```

### Step 5: Company Information
```
Appearance > Customize > Company Information
Enter:
  - Phone: +971 4 XXX XXXX
  - Email: info@scantechgroup.com
  - Address: Business Bay, Dubai, UAE
  - Working Hours: Sunday - Thursday: 9:00 AM - 6:00 PM
Click "Publish"
```

### Step 6: Logo
```
Appearance > Customize > Site Identity
Upload your logo (recommended size: 200x50px)
Click "Publish"
```

### Step 7: Create Services

Create 6 services with the following details:

#### Service 1: Logistics
```
Services > Add New
Title: Logistics
Content: [Add description about logistics services]
Excerpt: End-to-end logistics solutions including supply chain management
Featured Image: Upload logistics image
Service Details:
  - Stat 1 Label: Experience | Value: 40+ Years
  - Stat 2 Label: Coverage | Value: Global Network
  - Stat 3 Label: Clients | Value: 500+ Partners
Publish
```

#### Service 2: Automotive
```
Title: Automotive
Excerpt: Comprehensive automotive solutions from trading to mobility
Stat 1: 15+ Years | Multiple Brands | Regional Coverage
```

#### Service 3: Commercial Trading
```
Title: Commercial Trading
Excerpt: Global sourcing and supply of quality products
Stat 1: 40+ Years | 32 Countries | High Volume
```

#### Service 4: Management Services
```
Title: Management Services
Excerpt: Professional business support and consultancy
Stat 1: 25+ Years | 200+ Projects | Multiple Industries
```

#### Service 5: Information Media
```
Title: Information Media
Excerpt: Creative media and marketing solutions
Stat 1: 10+ Years | 500+ Campaigns | Multi-Channel
```

#### Service 6: Information Technology
```
Title: Information Technology
Excerpt: Advanced IT services and digital transformation
Stat 1: 20+ Years | 300+ Projects | Latest Tech
```

---

## 🎨 Building Pages with Elementor

### Home Page

1. **Create Page**
   ```
   Pages > Add New
   Title: Home
   Template: Elementor Canvas
   ```

2. **Edit with Elementor**
   - Click "Edit with Elementor"

3. **Add Sections:**

   **Hero Section:**
   ```
   - Add Section (Full Width)
   - Background: Gradient (Emerald to Green)
   - Add Heading Widget: "LOGISTICS" (Text: 80px, Bold, Emerald-700)
   - Add Text Widget: Subtitle
   - Add Text Widget: Description
   - Add Button Widget: "Learn More" (Emerald-600 bg)
   ```

   **Services Section:**
   ```
   - Add Section
   - Add Heading: "Our Services"
   - Add Posts Widget
     - Post Type: Service
     - Layout: Grid
     - Columns: 3
   ```

   **Stats Section:**
   ```
   - Add Section (Full Width)
   - Background: Gradient Emerald
   - Add 4 Counter Widgets:
     - 5000+ Employees
     - 6 Sectors
     - 8 Countries
     - 20+ Companies
   ```

   **Why Choose Us:**
   ```
   - Add Section
   - Add Icon Box Widgets (6 items)
     - Icon: Check mark
     - Title: Feature name
     - Description: Brief text
   ```

   **CTA Section:**
   ```
   - Add Section (Full Width)
   - Background: Emerald Gradient
   - Add Heading: "Ready to Partner With Us?"
   - Add Button: "Get In Touch"
   ```

4. **Publish**

### Services Page

1. **Create and Edit**
   ```
   Pages > Add New > Services
   Edit with Elementor
   ```

2. **Add Content:**
   ```
   - Hero Section: "Our Services"
   - Posts Widget: Display all services
   - CTA Section
   ```

### About Us Page

1. **Structure:**
   ```
   - Hero Section
   - Stats Section
   - Who We Are
   - Our Journey
   - Vision & Mission (2 columns)
   - Core Values (Icon boxes)
   - CTA Section
   ```

### Contact Page

1. **Add Sections:**
   ```
   - Hero Section
   - Contact Info Cards (4 columns)
     - Location
     - Phone
     - Email
     - Working Hours
   - Contact Form 7 shortcode
   - Google Maps
   ```

---

## 🎨 Elementor Global Settings

### Colors
```
Elementor > Site Settings > Global Colors
Primary: #059669 (Emerald-600)
Secondary: #10b981 (Green-600)
Text: #374151 (Gray-700)
Accent: #064e3b (Emerald-900)
```

### Fonts
```
Elementor > Site Settings > Global Fonts
Primary: System Font Stack
Secondary: System Font Stack
```

### Buttons
```
Elementor > Site Settings > Buttons
Background: Gradient (Emerald to Green)
Text Color: White
Border Radius: 12px
Padding: 16px 32px
```

---

## 🔧 Customization

### Change Colors
```
Appearance > Customize > Theme Colors
or
Elementor > Site Settings > Global Colors
```

### Change Fonts
```
Elementor > Site Settings > Global Fonts
```

### Edit Header
```
Templates > Theme Builder > Header
Create new or edit existing
```

### Edit Footer
```
Templates > Theme Builder > Footer
Create new or edit existing
```

---

## 📱 Mobile Optimization

### Elementor Mobile Editing
```
1. Edit any page with Elementor
2. Click responsive mode icon (bottom left)
3. Adjust for Mobile/Tablet
4. Settings to check:
   - Font sizes
   - Spacing
   - Column layout (stack on mobile)
   - Image sizes
```

---

## 🌍 Multi-Language Setup

### Using Polylang or WPML

1. **Install Polylang**
   ```
   Plugins > Add New > Search "Polylang"
   Install and Activate
   ```

2. **Configure Languages**
   ```
   Languages > Add language
   Select your languages
   ```

3. **Translate Pages**
   ```
   Pages > Select page
   Click "+ Add translation"
   Translate content with Elementor
   ```

---

## 🚀 Performance Optimization

### 1. Caching
```
Install WP Rocket
Settings > Enable all caching options
```

### 2. Image Optimization
```
Use WebP format
Install Smush or ShortPixel
Compress all images
```

### 3. Elementor Optimization
```
Elementor > Settings > Features
Disable unused widgets
Enable "Improved Asset Loading"
```

### 4. Database
```
Install WP-Optimize
Clean database weekly
```

---

## 🔒 Security

### Recommended Plugins
- Wordfence Security
- iThemes Security
- Sucuri Security

### Basic Security
```
1. Use strong passwords
2. Keep WordPress updated
3. Keep plugins updated
4. Use SSL certificate
5. Regular backups (UpdraftPlus)
```

---

## 🐛 Troubleshooting

### Elementor Not Loading
```
Solution:
1. Elementor > Tools > Regenerate CSS
2. Clear browser cache
3. Disable other plugins temporarily
```

### White Screen
```
Solution:
1. Increase PHP memory limit (wp-config.php):
   define('WP_MEMORY_LIMIT', '256M');
2. Check error logs
3. Disable all plugins
```

### Services Not Showing
```
Solution:
1. Settings > Permalinks > Save Changes
2. This flushes rewrite rules
```

### Images Not Loading
```
Solution:
1. Check file permissions (755 for folders, 644 for files)
2. Regenerate thumbnails plugin
```

---

## 📞 Support

### Resources
- Theme Documentation: README.md
- Elementor Documentation: elementor.com/help
- WordPress Codex: wordpress.org/support

### Common Questions

**Q: Can I use this with Gutenberg?**
A: Yes, but Elementor is recommended for best results.

**Q: Do I need Elementor Pro?**
A: No, the free version works perfectly. Pro adds extra features.

**Q: Can I translate the theme?**
A: Yes, it's translation-ready. Use Polylang or WPML.

**Q: How do I backup my site?**
A: Use UpdraftPlus plugin for automated backups.

---

## ✅ Checklist Before Launch

- [ ] All pages created and designed
- [ ] All services added
- [ ] Menus configured
- [ ] Logo uploaded
- [ ] Favicon set
- [ ] Contact information updated
- [ ] Contact form tested
- [ ] All links working
- [ ] Mobile responsive checked
- [ ] SEO plugin installed (Yoast)
- [ ] Analytics installed (Google Analytics)
- [ ] Security plugin installed
- [ ] Backup plugin configured
- [ ] SSL certificate installed
- [ ] Performance optimized
- [ ] 404 page customized

---

## 📚 Additional Resources

### Recommended Tutorials
- Elementor Basics: youtube.com/elementor
- WordPress Basics: learn.wordpress.org
- WooCommerce (if needed): woocommerce.com/docs

### Community
- WordPress Support Forums
- Elementor Community
- Facebook Groups for WordPress

---

**Version:** 1.0.0
**Last Updated:** December 2025
**Author:** Scan Tech Group Team

For additional support: info@scantechgroup.com
