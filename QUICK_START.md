# Quick Start Guide - Online Assessment System

## 🚀 Mulai Cepat (5 Menit)

### 1. Import Database
```bash
# Buka MySQL CLI atau phpMyAdmin
# Run file: assessment.sql

# atau via command line:
mysql -u root -p < assessment.sql
```

### 2. Konfigurasi
Edit file `.env`:
```bash
database.default.hostname = localhost
database.default.database = online_assessment
database.default.username = root
database.default.password = 
app.baseURL = 'http://localhost/asesmen/'
```

### 3. Jalankan
```bash
cd d:\Xampp\htdocs\asesmen
php spark serve
```

**URL:** http://localhost:8080

### 4. Login
Admin:
- Email: `admin@assessment.com`
- Password: `admin123`

Peserta:
- Email: `john@assessment.com`
- Password: `test123`

---

## 📋 Hal-Hal yang Bisa Dilakukan

### Sebagai Admin:
1. ✅ Lihat Dashboard (statistik)
2. ✅ Kelola Soal (Tambah/Edit/Hapus)
3. ✅ Lihat Laporan Ujian
4. ✅ Export Laporan (CSV)

### Sebagai Peserta:
1. ✅ Lihat Dashboard Ujian
2. ✅ Mulai Ujian
3. ✅ Jawab Soal (auto-save)
4. ✅ Submit Ujian
5. ✅ Lihat Hasil

---

## 📁 File-File Penting

### Database
- `assessment.sql` - Database schema & data

### Controllers (app/Controllers)
- `AuthController.php` - Login/Logout
- `DashboardController.php` - Dashboard
- `ExamController.php` - Ujian interface
- `QuestionController.php` - Manage soal
- `ResultController.php` - Hasil ujian

### Models (app/Models)
- `UserModel.php`
- `ExamTypeModel.php`
- `QuestionModel.php`
- `ExamAttemptModel.php`
- `AnswerModel.php`
- `ViolationLogModel.php`

### Views (app/Views)
- `layout/template.php` - Main layout
- `auth/login.php` - Login page
- `dashboard/peserta.php` - Peserta dashboard
- `dashboard/admin.php` - Admin dashboard
- `exam/work.php` - Exam interface
- `result/show.php` - Result page
- `admin/questions/` - Question management
- `admin/report/` - Report pages

### Config
- `app/Config/Routes.php` - Routing
- `app/Config/Filters.php` - Auth filters
- `app/Filters/AdminAuth.php` - Admin filter
- `app/Filters/PesertaAuth.php` - Peserta filter

### Assets
- `public/assets/css/style.css` - Styling
- `public/assets/js/main.js` - JavaScript

### Documentation
- `SETUP_GUIDE.md` - Setup lengkap
- `PROJECT_SUMMARY.md` - Project overview
- `.env.example` - Environment template

---

## 🎯 Fitur Demo

### 1. Ujian Tersedia (Sudah Ada Sample)
- Tes Logika (5 soal)
- Tes Matematika (4 soal)
- Tes Bahasa (3 soal)
- Tes Kepribadian (4 soal)

### 2. Sample Peserta
- John Doe
- Jane Smith
- Bob Johnson
- Alice Brown

### 3. Sample Hasil Ujian
- John pernah selesai 2 ujian (Logika & Matematika)

---

## ⚙️ Troubleshooting

### Masalah: Database tidak terkoneksi
**Solusi:**
- Check MySQL running
- Check `.env` database credentials
- Check database name: `online_assessment`

### Masalah: CAPTCHA tidak muncul
**Solusi:**
- Check `public/` folder permission
- Enable GD library di PHP
- Check `writable/` folder permission

### Masalah: Login tidak work
**Solusi:**
- Clear browser cookies
- Check database data: `SELECT * FROM users;`
- Check `.env` session settings

### Masalah: AJAX tidak berjalan
**Solusi:**
- Check browser console (F12)
- Check CSRF token di form
- Check jQuery loaded

---

## 📊 Database Test

Check database:
```sql
USE online_assessment;
SELECT * FROM users;
SELECT * FROM exam_types;
SELECT * FROM questions;
```

---

## 🔧 Development Tips

### Tambah Admin User Baru
```sql
INSERT INTO users (name, email, username, password, role)
VALUES ('Admin Baru', 'admin2@test.com', 'admin2', 
        '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcg7b3XeKeUxWdeS86E36P4/KFm', 'Admin');
```

### Tambah Soal Baru (via Admin UI)
1. Login as admin
2. Go to Manajemen Soal
3. Click "Tambah Soal"
4. Fill form
5. Save

### Reset Semua Attempts
```sql
DELETE FROM answers;
DELETE FROM violation_logs;
DELETE FROM exam_attempts;
```

---

## 📱 Response Design

Responsive untuk:
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (< 768px)

Test di browser DevTools!

---

## 🆘 Support

1. Check `SETUP_GUIDE.md` untuk instalasi detail
2. Check `PROJECT_SUMMARY.md` untuk features
3. Check browser console (F12) untuk JS errors
4. Check `writable/logs/` untuk error logs

---

**Ready to use! Happy testing!** 🎉
