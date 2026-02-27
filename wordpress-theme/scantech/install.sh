#!/bin/bash

# Scan Tech Group - One-Click Installation Script
# This script automates the complete theme installation

echo "================================================"
echo "Scan Tech Group - Automated Installation"
echo "================================================"
echo ""

# Colors for output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Check if WP-CLI is installed
if ! command -v wp &> /dev/null; then
    echo -e "${RED}Error: WP-CLI is not installed.${NC}"
    echo "Please install WP-CLI first: https://wp-cli.org/"
    exit 1
fi

echo -e "${BLUE}Step 1: Checking WordPress installation...${NC}"
if wp core is-installed; then
    echo -e "${GREEN}✓ WordPress is installed${NC}"
else
    echo -e "${RED}Error: WordPress is not installed${NC}"
    exit 1
fi

echo ""
echo -e "${BLUE}Step 2: Activating Scan Tech Group theme...${NC}"
wp theme activate scantech
echo -e "${GREEN}✓ Theme activated${NC}"

echo ""
echo -e "${BLUE}Step 3: Installing required plugins...${NC}"

# Install Elementor
if wp plugin is-installed elementor; then
    echo "Elementor already installed"
else
    wp plugin install elementor --activate
    echo -e "${GREEN}✓ Elementor installed${NC}"
fi

# Install Contact Form 7
if wp plugin is-installed contact-form-7; then
    echo "Contact Form 7 already installed"
else
    wp plugin install contact-form-7 --activate
    echo -e "${GREEN}✓ Contact Form 7 installed${NC}"
fi

echo ""
echo -e "${BLUE}Step 4: Importing demo content...${NC}"
wp import demo-content/sample-data.xml --authors=create
echo -e "${GREEN}✓ Demo content imported${NC}"

echo ""
echo -e "${BLUE}Step 5: Creating menus...${NC}"

# Create Primary Menu
MENU_ID=$(wp menu create "Primary Menu" --porcelain)
wp menu location assign $MENU_ID primary

# Add pages to menu
HOME_ID=$(wp post list --post_type=page --name=home --field=ID --format=ids)
SERVICES_ID=$(wp post list --post_type=page --name=services --field=ID --format=ids)
ABOUT_ID=$(wp post list --post_type=page --name=about --field=ID --format=ids)
CONTACT_ID=$(wp post list --post_type=page --name=contact --field=ID --format=ids)

wp menu item add-post $MENU_ID $HOME_ID --title="Home"
wp menu item add-post $MENU_ID $SERVICES_ID --title="Services"
wp menu item add-post $MENU_ID $ABOUT_ID --title="About Us"
wp menu item add-post $MENU_ID $CONTACT_ID --title="Contact"

echo -e "${GREEN}✓ Menus created${NC}"

echo ""
echo -e "${BLUE}Step 6: Configuring homepage...${NC}"
wp option update show_on_front page
wp option update page_on_front $HOME_ID
echo -e "${GREEN}✓ Homepage configured${NC}"

echo ""
echo -e "${BLUE}Step 7: Setting permalinks...${NC}"
wp rewrite structure '/%postname%/' --hard
wp rewrite flush --hard
echo -e "${GREEN}✓ Permalinks configured${NC}"

echo ""
echo -e "${BLUE}Step 8: Configuring theme options...${NC}"
wp option update blogdescription "Diversified Business Excellence"
wp theme mod set scantech_phone "+971 4 XXX XXXX"
wp theme mod set scantech_email "info@scantechgroup.com"
wp theme mod set scantech_address "Business Bay, Dubai, UAE"
wp theme mod set scantech_hours "Sunday - Thursday: 9:00 AM - 6:00 PM"
wp theme mod set scantech_primary_color "#059669"
echo -e "${GREEN}✓ Theme options configured${NC}"

echo ""
echo -e "${BLUE}Step 9: Optimizing database...${NC}"
wp db optimize
echo -e "${GREEN}✓ Database optimized${NC}"

echo ""
echo "================================================"
echo -e "${GREEN}Installation Complete!${NC}"
echo "================================================"
echo ""
echo "Next Steps:"
echo "1. Visit your site to see the changes"
echo "2. Edit pages with Elementor (Pages > Edit with Elementor)"
echo "3. Customize colors in Appearance > Customize"
echo "4. Add your logo in Appearance > Customize > Site Identity"
echo ""
echo "Your site is ready to launch!"
echo ""
