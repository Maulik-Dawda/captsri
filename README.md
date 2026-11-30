# CaptSri — Maritime Advisory & Arbitration Website

> **Capt Sri | Your Arbitration Edge**  
> Built with PHP, MySQL, and modern CSS — by Capt. A.K. Srivastava

---

## 🌊 Overview

A full-featured maritime advisory website for Capt. A.K. Srivastava — a Master Mariner with 50+ years of international maritime expertise, offering Maritime Arbitration, Mediation, and Claims Advisory services across Dubai (UAE), London, Singapore, and India.

---

## ✨ Features

- **5-Page Website**: Home, Services (4 sub-pages), About, Blog, Contact
- **Blog System**: Full-featured blog with categories, tags, comments, featured images
- **Admin Panel**: Secure admin dashboard for managing blog posts, inquiries
- **2FA Authentication**: TOTP-based two-factor authentication (Google/Microsoft Authenticator)
- **Contact Form**: AJAX-powered contact form with database storage
- **Newsletter Signup**: Subscriber management
- **Responsive Design**: Mobile-first, fully responsive
- **SEO Ready**: Meta tags, semantic HTML, Open Graph

---

## 🎨 Design

| Token | Value |
|-------|-------|
| Primary | `#6DB1BF` (Maritime Teal) |
| Secondary | `#301A4B` (Deep Navy Purple) |
| Accent | `#c8a97e` (Warm Gold) |
| Font (Headings) | Playfair Display |
| Font (Body) | Inter |

---

## 🛠 Tech Stack

- **Backend**: PHP 8.1+
- **Database**: MySQL 8.0+
- **Frontend**: Vanilla CSS + JS (no frameworks)
- **Rich Text Editor**: Quill.js
- **2FA**: Custom TOTP (RFC 6238) — compatible with Google Authenticator & Microsoft Authenticator

---

## 📁 Project Structure

```
captsri/
├── config/
│   ├── database.php          # DB config & PDO singleton
│   └── captsri_db.sql        # Full database schema + seed data
├── includes/
│   ├── header.php            # Navbar + HTML head
│   ├── footer.php            # Footer + scripts
│   ├── functions.php         # Shared utilities
│   ├── auth.php              # Login/session/2FA auth class
│   └── totp.php              # TOTP/2FA implementation (RFC 6238)
├── pages/
│   ├── services.php          # Services overview
│   ├── service-arbitration.php
│   ├── service-mediation.php
│   ├── service-claims.php
│   ├── service-consultation.php
│   ├── about.php             # About page
│   ├── blog.php              # Blog listing
│   ├── blog-detail.php       # Blog post detail
│   └── contact.php           # Contact form
├── admin/
│   ├── login.php             # Admin login
│   ├── 2fa-verify.php        # 2FA verification
│   ├── 2fa-setup.php         # Enable/disable 2FA
│   ├── dashboard.php         # Admin dashboard
│   ├── posts.php             # Blog post list
│   ├── post-edit.php         # Create/edit post
│   ├── categories.php        # Category management
│   ├── comments.php          # Comment moderation
│   ├── inquiries.php         # Contact inquiries
│   ├── profile.php           # Admin profile
│   └── logout.php            # Logout
├── css/
│   └── style.css             # Main stylesheet
├── js/
│   └── main.js               # Main JavaScript
├── uploads/
│   └── blog/                 # Blog image uploads
├── images/                   # Static images
└── index.php                 # Homepage
```

---

## 🚀 Installation

### Prerequisites
- PHP 8.1 or higher
- MySQL 8.0 or higher
- Web server: Apache or Nginx

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/Maulik-Dawda/captsri.git
   cd captsri
   ```

2. **Create the database**
   ```bash
   mysql -u root -p < config/captsri_db.sql
   ```

3. **Configure database connection**
   
   Edit `config/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_db_user');
   define('DB_PASS', 'your_db_password');
   define('DB_NAME', 'captsri_db');
   define('SITE_URL', 'http://your-domain.com');
   ```

4. **Set file permissions**
   ```bash
   chmod 755 uploads/blog/
   ```

5. **Configure web server** (Apache example):
   ```apache
   <VirtualHost *:80>
     ServerName captsri.com
     DocumentRoot /var/www/captsri
     
     <Directory /var/www/captsri>
       Options -Indexes
       AllowOverride All
       Require all granted
     </Directory>
   </VirtualHost>
   ```

6. **Access the site**  
   Visit `http://your-domain.com`

---

## 🔐 Admin Access

**Default credentials** (change immediately after first login):

| Field | Value |
|-------|-------|
| URL | `/admin/login.php` |
| Username | `admin` |
| Password | `Admin@CaptSri2024` |

> ⚠️ **IMPORTANT**: Change the default password immediately after first login!

### Setting up 2FA
1. Log in with username/password
2. Go to **Admin → Settings → 2FA Setup**
3. Scan the QR code with **Google Authenticator** or **Microsoft Authenticator**
4. Enter the 6-digit code to confirm
5. Save your **backup codes** in a safe place

---

## 🗄 Database Schema

The database includes these tables:

| Table | Purpose |
|-------|---------|
| `admin_users` | Admin accounts with 2FA secrets |
| `admin_sessions` | Session management |
| `blog_categories` | Blog categories |
| `blog_tags` | Blog tags |
| `blog_posts` | Blog articles |
| `blog_post_tags` | Posts ↔ Tags pivot |
| `blog_comments` | Post comments (moderated) |
| `contact_inquiries` | Contact form submissions |
| `newsletter_subscribers` | Email newsletter |
| `audit_log` | Security audit trail |

---

## 🔒 Security Features

- **Password Hashing**: bcrypt with cost factor 12
- **2FA**: TOTP (RFC 6238) — Google/Microsoft Authenticator compatible
- **CSRF Protection**: Token-based CSRF on all forms
- **Session Security**: HTTPOnly, SameSite=Strict, secure cookies
- **Account Lockout**: Auto-lock after 5 failed login attempts (15 min)
- **SQL Injection**: 100% PDO prepared statements
- **XSS Prevention**: htmlspecialchars on all output
- **Audit Log**: All admin actions logged

---

## 📝 License

© 2024 Capt Sri — All Rights Reserved.

---

*Built for Capt. A.K. Srivastava — Your Arbitration Edge*
