# Quick Deployment Guide - 5 Minutes

## Choose Your Option:

---

## 🟢 OPTION A: WordPress (Recommended)

### Step 1: Prepare (1 minute)
```bash
cd wordpress-theme
zip -r scantech.zip scantech/
```

### Step 2: Upload (2 minutes)
1. Go to: WordPress Admin > Appearance > Themes > Add New > Upload
2. Upload `scantech.zip`
3. Click "Activate"

### Step 3: Plugins (1 minute)
Install these 2 plugins:
- Elementor
- One Click Demo Import

### Step 4: Import (1 minute)
1. Go to: Appearance > Import Demo Data
2. Click "Import Demo Data"
3. Wait 2 minutes

**DONE! ✅**

---

## 🔵 OPTION B: HTML/PHP

### Step 1: Upload (3 minutes)
Upload entire `html-php-website` folder to:
- `public_html/` (cPanel)
- Your web root

### Step 2: Permissions (1 minute)
```bash
chmod 755 html-php-website
chmod 644 html-php-website/*.php
```

### Step 3: Edit Content (1 minute)
Edit `data/content.php` with your information

**DONE! ✅**

---

## 📁 Files to Upload:

**WordPress:** `scantech.zip` (from wordpress-theme folder)

**HTML/PHP:** Entire `html-php-website` folder

---

## 🌐 Access Your Site:

- **WordPress:** http://yourdomain.com/wp-admin
- **HTML/PHP:** http://yourdomain.com

---

**Need detailed instructions?** See DEPLOYMENT-GUIDE.md
