# Scan Tech Group Multi-Page Website - Product Requirements Document

## Original Problem Statement
Redesign Scan Tech Group website taking inspiration from https://www.mobhholding.com/. Create Home page, Services pages, About Us page, and Contact Us page with modern, dark, professional design similar to MOBH's layout and structure.

## Project Overview
**Project Name**: Scan Tech Group Corporate Multi-Page Website
**Type**: Frontend-only Multi-Page Website (with mock data)
**Tech Stack**: React, Tailwind CSS, Shadcn UI Components, React Router
**Design Inspiration**: MOBH Holding Company website

## Design Approach
Taking inspiration from MOBH website:
- Dark professional theme (gray-900/gray-800 backgrounds)
- Full-width hero sections with large typography
- Grid-based service layouts
- Smooth transitions and hover effects
- Emerald green accent color (#059669)
- Large impactful imagery
- Stats counter section
- Professional navigation with dropdown

## Pages Implemented (December 2025)

### ✅ 1. Home Page
**Sections**:
- Full-screen hero slider (6 slides, auto-play, manual navigation)
- Chairman/Leadership message section
- Services grid (6 sectors in 3x2 layout)
- Animated stats counter (Employees, Sectors, Countries, Companies)
- Why Choose Us section (6 feature cards)
- CTA section with gradient background
- Footer with company info

**Features**:
- Auto-rotating hero slider with navigation arrows and indicators
- Smooth scroll to sections
- Hover effects on service cards
- Image zoom on hover
- Animated counters with smooth counting effect

### ✅ 2. Service Detail Pages (Dynamic)
**Route**: `/services/:slug`
**Services**:
- Logistics
- Automotive
- Commercial Trading
- Management Services
- Information Media
- Information Technology

**Sections**:
- Hero section with service image
- About the service description
- Service stats (3 key metrics)
- Capabilities/Features list (6 items with checkmarks)
- Other services grid (3 related services)
- CTA section

### ✅ 3. About Us Page
**Route**: `/about`
**Sections**:
- Hero section with company image
- Stats bar (4 key metrics)
- Who We Are section
- Our Journey section
- Our Leadership & Team section
- Vision & Mission cards (side-by-side, gradient backgrounds)
- Core Values grid (5 values with icons)
- CTA section with dual buttons

### ✅ 4. Contact Us Page
**Route**: `/contact`
**Sections**:
- Hero section with gradient background
- Contact info cards (4 cards: Location, Phone, Email, Working Hours)
- Contact form (Name, Email, Phone, Company, Subject, Message)
- Map placeholder section
- Footer

**Features**:
- Working form with validation
- Success message on submission
- Dark theme form inputs
- Hover effects on info cards

## Components Created

### Shared Components:
1. **Header.jsx** - Fixed navigation with dropdown menu for services
2. **Footer.jsx** - Comprehensive footer with links, services, contact info
3. **Shadcn UI Components** - Button, Card, Input, Textarea, Label

## Design Features Implemented

### Color Scheme:
- Background: Gray-900 (#111827) and Gray-800 (#1f2937)
- Primary: Emerald-600 (#059669)
- Text: White and Gray-300/400
- Accent: Emerald-400 for highlights

### Typography:
- Large bold headings (text-5xl to text-7xl)
- Clean sans-serif font
- Proper hierarchy and spacing

### Visual Effects:
- Image zoom on hover (scale-110)
- Card border color change on hover
- Button hover lift effect
- Smooth transitions (300ms-500ms)
- Gradient overlays on images
- Backdrop blur on header
- Animated counters

### Layout:
- Container-based responsive design
- Grid layouts (2-col, 3-col, 4-col)
- Full-width sections
- Proper spacing (py-20 for sections)
- Max-width constraints for readability

## Navigation Structure
```
Home (/)
├── Services (dropdown)
│   ├── Logistics (/services/logistics)
│   ├── Automotive (/services/automotive)
│   ├── Commercial Trading (/services/commercial-trading)
│   ├── Management Services (/services/management-services)
│   ├── Information Media (/services/information-media)
│   └── Information Technology (/services/information-technology)
├── About Us (/about)
└── Contact (/contact)
```

## Mock Data Structure
All content stored in `/app/frontend/src/mockData.js`:
- headerData (navigation)
- heroSlides (6 slides with images and content)
- chairmanMessage
- servicesData (6 services with full details)
- statsData (4 metrics)
- aboutData (complete about page content)
- contactData (contact information)
- footerData (footer links and info)

## Responsive Design
- Mobile: Stack layouts, hamburger menu
- Tablet: 2-column grids
- Desktop: 3-4 column grids
- Breakpoints: sm, md, lg (Tailwind defaults)

## Testing Completed
- ✅ All pages load correctly
- ✅ Hero slider auto-play and manual navigation work
- ✅ All navigation links functional
- ✅ Service dropdown menu works
- ✅ Contact form accepts input
- ✅ Form submission with success message
- ✅ Hover effects working
- ✅ Responsive layout verified
- ✅ Image loading successful
- ✅ Smooth scrolling functional

## What's NOT Included (Frontend Only)
- Backend API
- Database integration
- Real form submission
- Email notifications
- Authentication
- Content management system

## Next Action Items

### P0 - Backend Development (When Ready)
1. Contact form API endpoint
2. Email notification service
3. Form data storage in MongoDB
4. API for dynamic content management

### P1 - Enhancements
1. Add news/blog section (similar to MOBH)
2. Add projects/portfolio section
3. Add company logos showcase
4. Add testimonials section
5. Add team member profiles
6. Add career opportunities page

### P2 - Advanced Features
1. Multi-language support
2. Search functionality
3. Newsletter subscription
4. Social media integration
5. Live chat integration
6. Analytics integration
7. SEO optimization
8. Sitemap generation

## Design Inspiration Summary
From MOBH Holding website, we adopted:
- ✅ Dark professional theme
- ✅ Full-width hero slider concept
- ✅ Large typography for impact
- ✅ Grid-based service cards
- ✅ Stats counter section
- ✅ Professional navigation
- ✅ Gradient CTAs
- ✅ Full-width sections
- ✅ Service detail page structure

## Files Created/Modified
**New Files**:
- `/app/frontend/src/mockData.js` (overwritten with multi-page data)
- `/app/frontend/src/components/Header.jsx`
- `/app/frontend/src/components/Footer.jsx`
- `/app/frontend/src/pages/HomePage.jsx` (overwritten)
- `/app/frontend/src/pages/ServiceDetailPage.jsx`
- `/app/frontend/src/pages/AboutPage.jsx`
- `/app/frontend/src/pages/ContactPage.jsx`

**Modified Files**:
- `/app/frontend/src/App.js` (added routes)
- `/app/frontend/src/App.css` (dark theme styles)

## Technology Versions
- React: 19.0.0
- React Router DOM: 7.5.1
- Tailwind CSS: 3.4.17
- Shadcn UI: Latest
- Lucide React: 0.507.0

---
*Last Updated: December 21, 2025*
*Status: Frontend MVP Complete - Multi-Page Website with Dark Professional Theme*
