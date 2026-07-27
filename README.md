# 🏗️ GRUNDEX BV | Real Estate Development & Facility Management Website

A modern, multilingual, responsive website built for **GRUNDEX BV** | a Belgian real estate firm specializing in development, renovation, facility management, and consulting across Belgium and Germany.

**🔗 Live Site:** [grundex-bv.com](https://grundex-bv.com)

---

## 📸 Preview

| Home | Services | Projects |
|------|----------|----------|
| *Hero with video playlist, gallery carousel, stats counter* | *3 service sections with anchor nav, process steps* | *Filterable project grid, image modal gallery* |

---

## ✨ Features

- **5 Fully Responsive Pages** | Home, About, Services, Projects, Contact
- **4-Language Support** | English, French, Dutch, German (DE) with flag-based switcher
- **Hero Video Playlist** | Auto-playing video background with playlist rotation
- **Gallery Carousel** | Image carousel with Unsplash fallback placeholders
- **Animated Statistics** | Scroll-triggered counter animation
- **Interactive Project Filters** | Filter projects by category (Development, Facility, Consulting)
- **Project Detail Modal** | Full-screen gallery modal with multi-image slideshow
- **Mobile-First Design** | Hamburger menu, responsive grid, optimized for all devices
- **PHP Contact Form** | Server-side form handling with database storage
- **Admin Panel** | Full CRUD dashboard for projects, team, contacts, and statistics
- **Dark Corporate Theme** | Blue/purple gradient theme with CSS custom properties

---

## 🛠 Tech Stack

| Layer | Technology |
|-------|-----------|
| **Frontend** | HTML5, CSS3 (Grid, Flexbox, Custom Properties), Tailwind CSS, Vanilla JavaScript |
| **Icons** | Font Awesome 6 |
| **Fonts** | Poppins (Google Fonts) |
| **Backend** | PHP 7.4+ |
| **Database** | MySQL (PDO) |
| **Server** | Apache (cPanel) |

---

## 📁 Project Structure

```
grundex-bv-website/
├── index.php                  # Homepage with hero video + gallery carousel
├── about.php                  # Company overview, mission/vision/values
├── services.php               # 3 service sections with anchor navigation
├── projects.php               # Filterable project grid with modal gallery
├── contact.php                # Contact form + map + company info
├── admin/                     # Admin dashboard (CRUD)
│   ├── index.php              # Dashboard with stats
│   ├── login.php              # Admin authentication
│   ├── logout.php             # Session termination
│   ├── auth_guard.php         # Authentication middleware
│   ├── projects.php           # Project management
│   ├── team.php               # Team member management
│   ├── contacts.php           # Contact message inbox
│   ├── statistics.php         # Stats management
│   ├── settings.php           # Password/username change
│   └── includes/              # Admin layout partials
├── includes/
│   ├── header.php             # Common HTML head + meta
│   ├── navbar.php             # Navigation with language switcher
│   └── footer.php             # Footer + WhatsApp float
├── lang/
│   ├── en.php                 # English translations
│   ├── fr.php                 # French translations
│   ├── nl.php                 # Dutch translations
│   ├── de.php                 # German translations
│   └── it.php                 # Italian translations
├── assets/
│   ├── css/style.css          # Main stylesheet (1900+ lines)
│   ├── js/main.js             # Navigation, carousels, animations, filters
│   └── images/                # Logo, gallery, project images
├── logo.svg                   # Site favicon/logo
├── README.md
└── .gitignore                  # Excludes config & database files
```

---

## 🚀 Deployment

This is a PHP/MySQL-based website designed for Apache hosting. The contact form and admin panel require a MySQL database.

> Detailed setup instructions are provided privately to the client.

---

## 🔒 Security

- Configuration files (`config*.php`) and database schemas (`db/`) are **gitignored** | never committed to version control
- All form inputs are sanitized server-side (XSS prevention via `htmlspecialchars`)
- Admin panel uses bcrypt password hashing and session-based authentication
- Database access via PDO with prepared statements (SQL injection prevention)
- No sensitive data stored in public-facing code

---

## 📄 Pages

| Page | Description |
|------|-------------|
| **Home** | Hero with video playlist, gallery carousel, about preview, services overview, stats counter, CTA |
| **About** | Company overview, mission/vision/goals cards, core values grid |
| **Services** | 3 detailed service sections (Development, Facility, Consulting) with anchor nav and process steps |
| **Projects** | Filterable project grid (3 categories), image slideshow cards, detail modal with gallery |
| **Contact** | Contact form with DB storage, company info card, Google Maps embed |

---

## 👨‍💻 Developer

**Noorulhaq Elmi** | Digital Solutions Developer

- 🌐 [noorulhaqelmi.com](https://noorulhaqelmi.com)
- 💼 [LinkedIn](https://linkedin.com/in/noorulhaq-elmi)
- 🐙 [GitHub](https://github.com/noorelmi)

---

## 📝 License

This project is proprietary. All rights reserved by GRUNDEX BV. Contact the developer for usage inquiries.
