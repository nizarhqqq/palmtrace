<img width="1020" height="520" alt="Screenshot (2377)" src="https://github.com/user-attachments/assets/1d2df655-4122-454c-a202-446785db7733" />

# 🌴 PalmTrace - Platform Transparansi Ekspor Sawit Indonesia

Platform digital untuk verifikasi, traceability, dan pelaporan keberlanjutan ekspor sawit Indonesia yang membantu petani dan eksportir memenuhi regulasi EUDR 2025.

## ✨ Fitur Utama

### 1. **Dashboard** 📊
- Statistik real-time (Batch, Dokumen, Kepatuhan)
- Peta pemantauan area
- Notifikasi terbaru

### 2. **Data Kebun** 🌱
- CRUD lengkap untuk manajemen kebun
- GPS coordinates & sertifikasi (ISPO/RSPO)
- Filter & search
- Status verifikasi

### 3. **Dokumen Ekspor** 📄
- Upload dengan drag & drop
- AI validation progress (0-100%)
- Support PDF, JPG, PNG (max 10MB)
- Download & delete documents
- Document types: CoO, CoA, Bill of Lading

### 4. **QR Code Generator** 🔲
- Generate QR per batch
- Download as PNG
- Print formatted
- Web Share API support

### 5. **Kepatuhan & Peta** 🗺️
- Interactive map (Leaflet.js)
- Circle markers (green/red areas)
- Compliance charts (Pie & Bar)
- Filter by region & certification
- Toggle non-certified areas

### 6. **Notifikasi** 🔔
- Real-time notifications
- Filter (All/Unread/Read)
- Mark as read (individual & bulk)
- Delete notifications
- Badge counter in header

### 7. **Pengaturan Akun** ⚙️
- Update profile (name, email)
- Change password
- Generate/Delete API Key
- Copy API Key to clipboard

## 🚀 Tech Stack

- **Backend**: Laravel 12 (PHP 8.2)
- **Frontend**: Vite + Tailwind CSS v4
- **Database**: SQLite
- **Maps**: Leaflet.js v1.9.4
- **Charts**: Chart.js v4.4.0
- **QR Code**: QRCode.js v1.0.0

## 📦 Installation

### 1. Clone Repository
```bash
git clone <repository-url>
cd palmtrace
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Setup
```bash
php artisan migrate:fresh --seed
php artisan storage:link
```

### 5. Run Development Servers
```bash
# Terminal 1 - Laravel
php artisan serve

# Terminal 2 - Vite
npm run dev
```

### 6. Access Application
```
http://localhost:8000
```

## 👤 Default Users

| Email | Password | Role |
|-------|----------|------|
| admin@palmtrace.com | password | Admin |
| budi@palmtrace.com | password | User |
| siti@palmtrace.com | password | User |

## 📊 Database Structure

- **users** - User accounts with roles & API keys
- **farms** - Farm data with GPS & certification
- **batches** - Production batches with QR codes
- **documents** - Export documents with AI validation
- **notifications** - User notifications
- **compliance_data** - EUDR compliance data

## 🎨 Design System

### Colors
- Primary Green: `#2d6b30`
- Dark Green (Sidebar): `#1e4620`
- Teal: `#3b9b9f`
- Orange: `#f97316`

### Typography
- Font: Instrument Sans
- Icons: Heroicons (SVG inline)

## 📁 Project Structure

```
palmtrace/
├── app/
│   ├── Http/Controllers/     # 8 Controllers
│   └── Models/                # 6 Models
├── database/
│   ├── migrations/            # 9 Migrations
│   └── seeders/               # 7 Seeders
├── resources/
│   ├── views/                 # 20+ Blade templates
│   ├── css/app.css           # Tailwind CSS
│   └── js/app.js             # JavaScript
├── routes/web.php            # All routes
└── public/storage/           # File uploads
```

## 🎯 Features Checklist

### ✅ Completed
- [x] Database & Models
- [x] Authentication Ready
- [x] Dashboard
- [x] Data Kebun (CRUD)
- [x] Dokumen Ekspor (Upload & Validation)
- [x] QR Code Generator
- [x] Kepatuhan & Peta (Maps & Charts)
- [x] Notifikasi
- [x] Pengaturan Akun

### 🔄 Future Enhancements
- [ ] Authentication (Login/Register UI)
- [ ] Landing Page
- [ ] Email Notifications
- [ ] Real AI Validation API
- [ ] Background Jobs
- [ ] Export to Excel/PDF
- [ ] Multi-language Support

## 📝 Documentation

- `DATABASE_SETUP.md` - Database structure
- `LAYOUT_SETUP.md` - UI components
- `FARMS_FEATURE.md` - Data Kebun
- `DOCUMENTS_FEATURE.md` - Dokumen Ekspor
- `QRCODE_FEATURE.md` - QR Code Generator
- `COMPLIANCE_FEATURE.md` - Kepatuhan & Peta
- `PROJECT_SUMMARY.md` - Complete overview

## 🧪 Testing

```bash
# Run tests
php artisan test

# Code style
./vendor/bin/pint
```

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🙏 Credits

- Design based on WhatsApp mockups
- Built with Laravel 12
- UI with Tailwind CSS v4
- Maps by Leaflet.js + OpenStreetMap
- Charts by Chart.js
- Icons by Heroicons

---

**PalmTrace** - Transparansi dan Kepatuhan Ekspor Sawit Indonesia 🌴
=======
# palmtrace
>>>>>>> 8f3c3d860ebf35af711c44417ca8b6cb3b3c50b5
