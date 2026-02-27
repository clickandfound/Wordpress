# Scan Tech Group WordPress Theme

## Installation Instructions

### 1. Upload Theme
- Download the `scantech` folder
- Go to WordPress Admin > Appearance > Themes
- Click "Add New" > "Upload Theme"
- Upload the scantech.zip file (zip the scantech folder first)
- Click "Activate"

### 2. Install Required Plugins

#### Elementor (Required)
1. Go to Plugins > Add New
2. Search for "Elementor"
3. Install and Activate "Elementor Page Builder"
4. (Optional) Install "Elementor Pro" for advanced features

### 3. Theme Setup

#### Configure Menus
1. Go to Appearance > Menus
2. Create a new menu called "Primary Menu"
3. Add pages: Home, Services, About Us, Contact
4. Assign to "Primary Menu" location
5. Create another menu for "Footer Menu" (optional)

#### Company Information
1. Go to Appearance > Customize
2. Navigate to "Company Information"
3. Enter:
   - Phone Number
   - Email Address
   - Address
   - Working Hours

#### Colors
1. In Customizer, go to "Theme Colors"
2. Set Primary Color (default: #059669)

#### Logo
1. In Customizer, go to "Site Identity"
2. Upload your logo

### 4. Create Services

#### Add Services
1. Go to Services > Add New
2. Enter service title (e.g., "Logistics")
3. Add content in the editor
4. Add featured image
5. Scroll to "Service Details" meta box:
   - Add icon class (Font Awesome)
   - Add statistics (3 stats with labels and values)
6. Publish

#### Repeat for all 6 services:
- Logistics
- Automotive
- Commercial Trading
- Management Services
- Information Media
- Information Technology

### 5. Create Pages with Elementor

#### Home Page
1. Create new page "Home"
2. Click "Edit with Elementor"
3. Build your page using Elementor widgets:
   - Hero Section (Slider widget)
   - Services Grid
   - Stats Counter
   - Why Choose Us
   - CTA Section
4. Publish
5. Go to Settings > Reading
6. Set "Home" as Homepage

#### Services Page
1. Create page "Services"
2. Edit with Elementor
3. Add:
   - Posts widget (filter by Service post type)
   - Or manually create service grid

#### About Us Page
1. Create page "About Us"
2. Edit with Elementor
3. Add sections:
   - Company history
   - Vision & Mission
   - Core Values
   - Team (optional)

#### Contact Page
1. Create page "Contact"
2. Edit with Elementor
3. Add:
   - Contact form (use Contact Form 7 or Elementor Form)
   - Contact information
   - Map (Google Maps widget)

### 6. Elementor Header & Footer (Optional)

#### Custom Header with Elementor
1. Go to Templates > Theme Builder
2. Add New > Header
3. Design your header
4. Set Display Conditions: "Entire Site"
5. Publish

#### Custom Footer with Elementor
1. Go to Templates > Theme Builder
2. Add New > Footer
3. Design your footer
4. Set Display Conditions: "Entire Site"
5. Publish

### 7. Recommended Plugins

**Essential:**
- Elementor (Free)
- Contact Form 7 (for forms)

**Optional but Recommended:**
- Elementor Pro (advanced features)
- WP Rocket (caching)
- Yoast SEO (SEO optimization)
- Wordfence (security)
- UpdraftPlus (backups)

### 8. Customization Tips

#### Using Elementor
- All pages can be customized using Elementor's drag-and-drop builder
- Use Elementor widgets for dynamic content
- Style using Elementor's Style tab
- Create reusable templates

#### Theme Colors
- Primary color can be changed in Customizer
- Elementor global colors can override theme colors
- Go to Elementor > Settings > Global Colors

#### Fonts
- Go to Elementor > Settings > Global Fonts
- Set Primary and Secondary fonts

### 9. Content Migration

If you have existing content from the HTML/PHP version:

1. **Services**: Manually create each service post
2. **Images**: Upload to Media Library
3. **Content**: Copy/paste into Elementor or WordPress editor
4. **Styling**: Use Elementor to match original design

### 10. Performance Optimization

1. Enable caching (WP Rocket or similar)
2. Optimize images (use WebP format)
3. Minimize CSS/JS (WP Rocket)
4. Use CDN for assets
5. Enable lazy loading for images

### 11. Translation Ready

The theme is translation-ready:
1. Install "Loco Translate" plugin
2. Go to Loco Translate > Themes
3. Select "Scan Tech Group"
4. Add your language
5. Translate strings

### 12. Support & Documentation

**Theme Features:**
- Fully Elementor compatible
- Custom Post Type: Services
- Customizer options
- Mobile responsive
- RTL ready
- Translation ready
- SEO friendly
- Clean code

**Customization:**
- Edit `functions.php` for custom functionality
- Edit `style.css` for additional styles
- Use child theme for major customizations

### 13. Troubleshooting

**Elementor not loading?**
- Go to Elementor > Tools > Regenerate CSS
- Clear cache

**Styles not applying?**
- Regenerate Elementor CSS
- Clear browser cache
- Check Customizer settings

**Services not showing?**
- Go to Settings > Permalinks
- Click "Save Changes" (flush rewrite rules)

## File Structure

```
scantech/
├── style.css              # Main stylesheet
├── functions.php          # Theme functions
├── header.php            # Header template
├── footer.php            # Footer template
├── index.php             # Main template
├── single-service.php    # Service detail template
├── page-templates/
│   └── full-width.php    # Full width template
├── js/
│   └── custom.js         # Custom JavaScript
└── README.md             # This file
```

## Credits

Theme: Scan Tech Group
Author: Scan Tech Group Team
Version: 1.0.0
License: GPL v2 or later

---

For support, contact: info@scantechgroup.com
