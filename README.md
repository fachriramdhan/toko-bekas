# 🛍️ TokoBekas - E-Commerce Platform untuk Barang Preloved

[![Laravel](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-3.x-38B2AC.svg)](https://tailwindcss.com)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-orange.svg)](https://www.mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

> Platform e-commerce modern untuk menjual barang bekas berkualitas dengan harga terjangkau. Dibangun dengan Laravel 11, Tailwind CSS, dan MySQL.

**🌐 Live Demo:** [https://rachaendless.infinityfreeapp.com](https://rachaendless.infinityfreeapp.com)

---

## 📋 Daftar Isi

- [Tentang Project](#-tentang-project)
- [Fitur Utama](#-fitur-utama)
- [Tech Stack](#-tech-stack)
- [Screenshot](#-screenshot)
- [Arsitektur Database](#-arsitektur-database)
- [Instalasi](#-instalasi)
- [Konfigurasi](#-konfigurasi)
- [Deployment](#-deployment)
- [Struktur Project](#-struktur-project)
- [API Documentation](#-api-documentation)
- [Contributing](#-contributing)
- [License](#-license)
- [Contact](#-contact)

---

## 🎯 Tentang Project

**RachaEndless** adalah platform e-commerce yang dirancang khusus untuk menjual barang bekas berkualitas dari berbagai kategori seperti:

- 👕 **Pakaian** - Kaos, Celana, Jaket, Kemeja
- 💻 **Elektronik** - Laptop, Kamera, Parts & Accessories
- 🔧 **Hobi & DIY** - Arduino, Raspberry Pi, Komponen Elektronik

Project ini dikembangkan sebagai studi kasus implementasi full-stack web development menggunakan Laravel framework dengan fokus pada:
- Clean code architecture
- Responsive design
- User-friendly interface
- SEO optimization
- Performance optimization

---

## ✨ Fitur Utama

### 🛒 Katalog Produk
- **Multi-kategori & Sub-kategori** - Organisasi produk yang terstruktur
- **Product Card** dengan hover effects dan smooth animations
- **Detail Produk Lengkap** - Gambar, spesifikasi, kondisi barang, harga
- **Status Kondisi Barang** - New, Like New, Good, Fair, Poor
- **Stock Management** - Real-time stock availability

### 🔍 Pencarian & Filter
- **Search Functionality** - Pencarian produk by nama atau deskripsi
- **Category Filter** - Filter produk berdasarkan kategori
- **Sort Options** - Urutkan by harga, tanggal, popularitas

### 🎨 User Interface
- **Responsive Design** - Mobile-first approach, optimal di semua device
- **Modern UI/UX** - Tailwind CSS dengan custom components
- **Smooth Animations** - Hover effects, transitions, fade-in animations
- **Bottom Navigation** (Mobile) - Navigasi mudah untuk mobile users
- **Breadcrumb Navigation** - User-friendly navigation hierarchy

### 🛍️ Shopping Features
- **WhatsApp Integration** - Langsung hubungi penjual via WhatsApp
- **Shopee Integration** - Link langsung ke toko Shopee
- **View Counter** - Tracking popularitas produk
- **Related Products** - Rekomendasi produk sejenis

### 📱 Additional Features
- **Category & Subcategory Pages** dengan gradient headers
- **Compact Chips Design** untuk subkategori
- **Empty State Handling** dengan user-friendly messages
- **SEO-friendly URLs** menggunakan slugs
- **Optimized Images** dengan lazy loading

---

## 🚀 Tech Stack

### Backend
- **Framework:** Laravel 11.x
- **Language:** PHP 8.2+
- **Database:** MySQL 8.0
- **ORM:** Eloquent
- **Authentication:** Laravel Sanctum (ready to use)

### Frontend
- **CSS Framework:** Tailwind CSS 3.x
- **JavaScript:** Vanilla JS + Alpine.js (optional)
- **Build Tool:** Vite
- **Icons:** Font Awesome 6.5

### Development Tools
- **Version Control:** Git
- **Package Manager:** Composer & npm
- **Code Editor:** VS Code (recommended)
- **Local Server:** MAMP / Laravel Valet / Docker

### Hosting & Deployment
- **Web Hosting:** InfinityFree (Free Hosting)
- **Version Control:** GitHub
- **CI/CD:** Manual deployment (dapat di-automate)

---

## 📸 Screenshot

### Homepage
![Homepage](https://via.placeholder.com/800x400/10b981/ffffff?text=Homepage+Screenshot)

### Category Page
![Category](https://via.placeholder.com/800x400/10b981/ffffff?text=Category+Page+Screenshot)

### Product Detail
![Product Detail](https://via.placeholder.com/800x400/10b981/ffffff?text=Product+Detail+Screenshot)

### Mobile View
![Mobile](https://via.placeholder.com/400x800/10b981/ffffff?text=Mobile+View+Screenshot)

> **Note:** Replace placeholder images dengan screenshot asli dari website Anda

---

## 🗄️ Arsitektur Database

### Database Schema

```
┌─────────────────┐
│   categories    │
├─────────────────┤
│ id              │
│ name            │
│ slug            │
│ icon            │
│ description     │
│ order           │
│ is_active       │
│ timestamps      │
└────────┬────────┘
         │
         │ 1:N
         │
┌────────▼────────┐
│ subcategories   │
├─────────────────┤
│ id              │
│ category_id     │
│ name            │
│ slug            │
│ description     │
│ order           │
│ is_active       │
│ timestamps      │
└────────┬────────┘
         │
         │ 1:N
         │
┌────────▼────────┐       ┌──────────────────┐
│    products     │───────│  product_images  │
├─────────────────┤  1:N  ├──────────────────┤
│ id              │       │ id               │
│ subcategory_id  │       │ product_id       │
│ name            │       │ image_path       │
│ slug            │       │ is_primary       │
│ description     │       │ order            │
│ price           │       │ timestamps       │
│ stock           │       └──────────────────┘
│ condition       │
│ status          │       ┌──────────────────┐
│ whatsapp_link   │───────│product_attributes│
│ shopee_link     │  1:N  ├──────────────────┤
│ views           │       │ id               │
│ soft_deletes    │       │ product_id       │
│ timestamps      │       │ attribute_key    │
└─────────────────┘       │ attribute_value  │
                          │ timestamps       │
                          └──────────────────┘
```

### Relasi Antar Tabel

- **Category → Subcategory** (One to Many)
- **Subcategory → Product** (One to Many)
- **Product → ProductImage** (One to Many)
- **Product → ProductAttribute** (One to Many)

---

## 💻 Instalasi

### Prerequisites

Pastikan sistem Anda sudah terinstall:
- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL >= 8.0
- Git

### Clone Repository

```bash
git clone https://github.com/yourusername/rachaendless.git
cd rachaendless
```

### Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### Environment Setup

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Database Configuration

Edit file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toko_bekas
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Database Migration & Seeding

```bash
# Run migrations
php artisan migrate

# Seed database dengan data dummy
php artisan db:seed
```

### Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### Create Storage Link

```bash
php artisan storage:link
```

### Run Development Server

```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

---

## ⚙️ Konfigurasi

### Database Seeder

Project ini menyediakan seeder untuk data awal:

- **CategorySeeder** - 3 kategori utama (Pakaian, Elektronik, Hobi & DIY)
- **SubcategorySeeder** - 11 subkategori
- **ProductSeeder** - Sample produk dengan gambar

Untuk reset database dan re-seed:

```bash
php artisan migrate:fresh --seed
```

### Image Storage

Gambar produk dapat disimpan di:
- **Local Storage:** `storage/app/public/products/`
- **External URL:** Mendukung URL eksternal (Unsplash, CDN, dll)

### Tailwind Configuration

Konfigurasi Tailwind ada di `tailwind.config.js`:

```javascript
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {},
  },
}
```

---

## 🚢 Deployment

### Deployment ke InfinityFree

1. **Persiapan:**
   ```bash
   composer install --optimize-autoloader --no-dev
   npm run build
   ```

2. **Upload Files:**
   - Zip project (exclude: node_modules, .git, vendor)
   - Upload via File Manager ke `/htdocs`
   - Extract di server

3. **Setup Database:**
   - Buat database di cPanel MySQL
   - Import file SQL

4. **Konfigurasi:**
   - Edit `.env` dengan credentials production
   - Set `APP_DEBUG=false`
   - Set `APP_ENV=production`

5. **Permissions:**
   ```
   storage/ → 755
   bootstrap/cache/ → 755
   ```

6. **`.htaccess` di root htdocs:**
   ```apache
   <IfModule mod_rewrite.c>
       RewriteEngine On
       RewriteCond %{REQUEST_URI} !^/public/
       RewriteRule ^(.*)$ /public/$1 [L,QSA]
   </IfModule>
   ```

**Tutorial Lengkap:** [Deployment Guide](docs/DEPLOYMENT.md)

---

## 📁 Struktur Project

```
rachaendless/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── HomeController.php
│   │       ├── ProductController.php
│   │       └── CategoryController.php
│   └── Models/
│       ├── Category.php
│       ├── Subcategory.php
│       ├── Product.php
│       ├── ProductImage.php
│       └── ProductAttribute.php
├── database/
│   ├── migrations/
│   │   ├── xxxx_create_categories_table.php
│   │   ├── xxxx_create_subcategories_table.php
│   │   ├── xxxx_create_products_table.php
│   │   ├── xxxx_create_product_images_table.php
│   │   └── xxxx_create_product_attributes_table.php
│   └── seeders/
│       ├── CategorySeeder.php
│       ├── SubcategorySeeder.php
│       └── ProductSeeder.php
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── components/
│       │   ├── navbar.blade.php
│       │   ├── footer.blade.php
│       │   ├── bottom-nav.blade.php
│       │   └── product-card.blade.php
│       ├── categories/
│       │   └── show.blade.php
│       ├── subcategories/
│       │   └── show.blade.php
│       ├── products/
│       │   ├── show.blade.php
│       │   └── search.blade.php
│       └── home.blade.php
├── routes/
│   └── web.php
├── public/
│   ├── build/
│   └── index.php
├── .env.example
├── composer.json
├── package.json
├── tailwind.config.js
├── vite.config.js
└── README.md
```

---

## 📚 API Documentation

### Routes

#### Public Routes

```php
// Homepage
GET /

// Categories
GET /category/{slug}

// Subcategories
GET /category/{categorySlug}/{subcategorySlug}

// Products
GET /products/{slug}

// Search
GET /search?search={query}
```

### Models

#### Product Model

**Relationships:**
- `subcategory()` - belongsTo Subcategory
- `images()` - hasMany ProductImage
- `primaryImage()` - hasOne ProductImage
- `attributes()` - hasMany ProductAttribute

**Scopes:**
- `active()` - Filter produk aktif
- `inStock()` - Filter produk yang masih ada stok
- `search($query)` - Pencarian produk

**Accessors:**
- `formatted_price` - Format harga ke Rupiah
- `primary_image_url` - URL gambar utama produk

---

## 🤝 Contributing

Kontribusi sangat diterima! Untuk berkontribusi:

1. Fork repository ini
2. Buat branch fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan Anda (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

### Coding Standards

- Follow PSR-12 coding standards untuk PHP
- Gunakan Prettier untuk JavaScript/CSS
- Tulis kode yang clean dan readable
- Tambahkan comments untuk logic yang kompleks

---

## 🐛 Bug Reports

Jika menemukan bug, silakan buat issue dengan:
- Deskripsi bug yang jelas
- Steps to reproduce
- Expected behavior
- Screenshots (jika ada)
- Environment details (OS, browser, PHP version)

---

## 📝 Roadmap

### Version 1.0 ✅
- [x] Basic CRUD produk
- [x] Category & subcategory management
- [x] Responsive design
- [x] Search functionality
- [x] Product detail page
- [x] WhatsApp & Shopee integration

### Version 2.0 (Planned)
- [ ] User authentication & authorization
- [ ] Admin panel untuk manage produk
- [ ] Shopping cart functionality
- [ ] Wishlist/Favorite products
- [ ] Advanced filtering & sorting
- [ ] Rating & review system
- [ ] Payment gateway integration
- [ ] Email notifications
- [ ] Analytics dashboard

### Version 3.0 (Future)
- [ ] Multi-vendor support
- [ ] Live chat
- [ ] Progressive Web App (PWA)
- [ ] API REST untuk mobile app
- [ ] AI-powered product recommendations

---

## 📄 License

Project ini menggunakan [MIT License](LICENSE).

```
MIT License

Copyright (c) 2026 RachaEndless

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software...
```

---

## 👨‍💻 Author

**Fachri Ramdhan**

- GitHub: [@fachriramdhan](https://github.com/fachriramdhan)
- LinkedIn: [Your LinkedIn](https://linkedin.com/in/fachriramdhan)
- Email: fachriramdhan04@email.com

---

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - The PHP Framework
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS framework
- [Font Awesome](https://fontawesome.com) - Icon library
- [Unsplash](https://unsplash.com) - Free stock images

---

<div align="center">

**⭐ Jangan lupa beri star jika project ini membantu! ⭐**

Made with ❤️ by [Fachri Ramdhan](https://github.com/fachriramdhan)

</div>
