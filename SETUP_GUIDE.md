# Online Assessment System

Sistem penilaian/ujian online yang dibangun dengan **CodeIgniter 4**, **PHP**, dan **MySQL**.

## 📋 Fitur Utama

### 1. Sistem Autentikasi
- ✅ Login dengan Email/Username dan Password
- ✅ CAPTCHA sederhana (built-in, bukan Google)
- ✅ Show/Hide Password dengan ikon mata
- ✅ Session management
- ✅ Logout
- ✅ Role-based access control (Admin / Peserta)

### 2. Dashboard
- **Admin Dashboard:**
  - Statistik jumlah peserta, soal, ujian, hasil
  - Rata-rata skor keseluruhan
  - Ujian terbaru (10 terakhir)
  
- **Peserta Dashboard:**
  - Daftar ujian tersedia
  - Status ujian (belum / sedang / selesai)
  - Riwayat ujian

### 3. Manajemen Soal (Admin)
- ✅ CRUD soal
- ✅ Setiap soal memiliki: pertanyaan, pilihan A-E, jawaban benar, bobot nilai
- ✅ Tipe ujian (relasi)
- ✅ Penjelasan jawaban

### 4. Fitur Ujian
- ✅ Peserta memilih ujian
- ✅ Timer countdown dengan auto-update
- ✅ Navigasi soal (Next/Previous)
- ✅ Jawaban otomatis tersimpan (AJAX)
- ✅ Submit ujian saat selesai atau waktu habis
- ✅ Deteksi kecurangan (tab switch, minimize dll)

### 5. Anti Kecurangan
- ✅ Deteksi berpindah tab (Page Visibility API)
- ✅ Deteksi blur/minimize browser
- ✅ Logging pelanggaran
- ✅ Auto-submit jika pelanggaran > 3x

### 6. Hasil Ujian
- ✅ Perhitungan skor otomatis
- ✅ Tampilkan akurasi jawaban
- ✅ Detil jawaban benar/salah dengan penjelasan
- ✅ Simpan ke database

### 7. Laporan (Admin)
- ✅ Laporan hasil ujian
- ✅ Filter per jenis ujian
- ✅ Filter berdasarkan tanggal
- ✅ Export ke CSV
- ✅ Laporan per peserta

### 8. Sistem Keamanan
- ✅ Password hashing (bcrypt)
- ✅ CSRF protection
- ✅ Session validation
- ✅ Filter authentication

## 📁 Struktur Folder

```
asesmen/
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── ExamController.php
│   │   ├── QuestionController.php
│   │   ├── ResultController.php
│   │   └── BaseController.php
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── ExamTypeModel.php
│   │   ├── QuestionModel.php
│   │   ├── ExamAttemptModel.php
│   │   ├── AnswerModel.php
│   │   └── ViolationLogModel.php
│   ├── Views/
│   │   ├── layout/
│   │   │   └── template.php
│   │   ├── auth/
│   │   │   └── login.php
│   │   ├── dashboard/
│   │   │   ├── peserta.php
│   │   │   └── admin.php
│   │   ├── exam/
│   │   │   └── work.php
│   │   ├── result/
│   │   │   └── show.php
│   │   └── admin/
│   │       ├── questions/
│   │       │   ├── index.php
│   │       │   └── form.php
│   │       └── report/
│   │           └── index.php
│   ├── Filters/
│   │   ├── AdminAuth.php
│   │   └── PesertaAuth.php
│   └── Config/
│       ├── Routes.php
│       ├── Filters.php
│       └── ...
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css
│   │   ├── js/
│   │   │   └── main.js
│   │   └── img/
│   └── index.php
├── assessment.sql
└── ...
```

## 🚀 Instalasi & Setup

### Prasyarat
- PHP 8.0 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Composer
- CodeIgniter 4 (sudah ada di vendor)

### Langkah-Langkah Setup

#### 1. Import Database
```bash
# Masuk ke PHPMyAdmin atau gunakan MySQL CLI
mysql -u root -p < assessment.sql

# Atau copy-paste SQL dari file assessment.sql ke PHPMyAdmin
```

Database yang akan dibuat:
- Database: `online_assessment`
- Tabel: users, exam_types, questions, exam_attempts, answers, violation_logs

#### 2. Konfigurasi Koneksi Database
Edit file `.env`:

```bash
# .env
database.default.hostname = localhost
database.default.database = online_assessment
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.DBPort = 3306
```

#### 3. Konfigurasi BaseURL
Edit `.env`:
```bash
app.baseURL = 'http://localhost/asesmen/'
```

#### 4. Set Permission (Linux/Mac)
```bash
chmod -R 755 app/
chmod -R 755 public/
chmod -R 755 writable/
```

#### 5. Jalankan Server
```bash
# Menggunakan PHP Built-in Server
php spark serve

# Server akan berjalan di http://localhost:8080
```

Atau akses via Apache:
```
http://localhost/asesmen/
```

## 🔐 Kredensial Login Demo

Setelah import database, gunakan kredensial ini:

**Admin:**
- Email: `admin@assessment.com`
- Password: `admin123`
- Username: `admin`

**Peserta:**
- Email: `john@assessment.com`
- Password: `test123`
- Username: `johndoe`

**Peserta Lain:**
- Email: `jane@assessment.com`
- Password: `test123`
- Email: `bob@assessment.com`
- Password: `test123`

## 📊 Database Schema

### Tabel Users
```sql
- id (PK)
- name
- email (UNIQUE)
- username (UNIQUE)
- password (hashed)
- role (Admin/Peserta)
- photo
- created_at
- updated_at
```

### Tabel Exam Types
```sql
- id (PK)
- name (UNIQUE)
- description
- duration (menit)
- total_questions
- passing_score
- created_at
- updated_at
```

### Tabel Questions
```sql
- id (PK)
- exam_type_id (FK)
- question_text
- option_a, option_b, option_c, option_d, option_e
- correct_answer (A/B/C/D/E)
- score
- explanation
- created_at
- updated_at
```

### Tabel Exam Attempts
```sql
- id (PK)
- user_id (FK)
- exam_type_id (FK)
- start_time
- end_time
- score (%)
- total_questions
- correct_answers
- violation_count
- status (Ongoing/Completed/Submitted)
- created_at
- updated_at
```

### Tabel Answers
```sql
- id (PK)
- attempt_id (FK)
- question_id (FK)
- selected_answer (A/B/C/D/E/NULL)
- is_correct (0/1)
- created_at
- updated_at
```

### Tabel Violation Logs
```sql
- id (PK)
- attempt_id (FK)
- violation_type (tab_switch/minimize/blur)
- violation_time
- description
- created_at
```

## 🎨 UI/UX

### Teknologi Frontend
- **Bootstrap 5** untuk responsive design
- **Font Awesome 6** untuk icons
- **jQuery** untuk AJAX
- Custom CSS dengan gradient dan modern styling

### Fitur UI
- ✅ Responsive design (Mobile, Tablet, Desktop)
- ✅ Modern login page dengan gradient background
- ✅ Dashboard dengan statistik cards
- ✅ Exam interface dengan sidebar navigasi soal
- ✅ Timer dengan auto color-change saat waktu habis
- ✅ Accordion untuk review jawaban
- ✅ Toast notifications
- ✅ Loading spinners

## 🔧 Routes

### Public Routes
- `GET /auth/login` - Halaman login
- `POST /auth/process-login` - Proses login
- `GET /auth/logout` - Logout
- `GET /auth/generate-captcha` - Generate CAPTCHA

### Peserta Routes (Autentikasi + Role: Peserta)
- `GET /dashboard` - Dashboard peserta
- `GET /dashboard/start-exam/{id}` - Mulai ujian
- `GET /exam/work/{attemptId}` - Interface ujian
- `POST /exam/save-answer` - Simpan jawaban (AJAX)
- `POST /exam/log-violation` - Catat pelanggaran (AJAX)
- `POST /exam/submit` - Submit ujian
- `GET /result/show/{attemptId}` - Lihat hasil

### Admin Routes (Autentikasi + Role: Admin)
- `GET /admin/dashboard` - Dashboard admin
- `GET /admin/questions` - Daftar soal
- `GET /admin/questions/create` - Tambah soal
- `GET /admin/questions/edit/{id}` - Edit soal
- `POST /admin/questions/save` - Simpan soal
- `GET /admin/questions/delete/{id}` - Hapus soal
- `GET /admin/report` - Laporan hasil
- `GET /admin/report/user/{userId}` - Laporan per peserta
- `GET /result/export-csv` - Export laporan ke CSV

## 🔑 Fitur Keamanan Implementasi

### 1. Auto-Save Jawaban
```javascript
// AJAX save setiap kali user memilih opsi
$.ajax({
    url: '/exam/save-answer',
    type: 'POST',
    data: { attempt_id, question_id, selected_answer }
});
```

### 2. Deteksi Tab Switch
```javascript
document.addEventListener('visibilitychange', function() {
    if (document.hidden) {
        recordViolation('tab_switch');
    }
});
```

### 3. Deteksi Blur
```javascript
window.addEventListener('blur', function() {
    recordViolation('blur');
});
```

### 4. Timer Countdown
```javascript
setInterval(function() {
    timeRemaining--;
    if (timeRemaining <= 0) {
        submitExam(); // Auto-submit
    }
}, 1000);
```

## 📝 Script JavaScript Utama

### Timer Countdown
- Menghitung mundur waktu ujian
- Auto-submit ketika waktu habis
- Ubah warna ke merah saat < 5 menit

### Deteksi Kecurangan
- Page Visibility API  untuk tab switch
- Window blur/focus events
- Logging otomatis ke database

### AJAX Auto-Save
- Simpan jawaban tanpa reload
- Validasi real-time
- Error handling

### Navigation
- Next/Previous soal
- Dynamic question rendering
- Status indicator

## 🎯 HOW-TO

### Tambah Soal (Admin)
1. Login sebagai admin
2. Buka menu "Manajemen Soal"
3. Klik "Tambah Soal"
4. Isi form (pertanyaan, pilihan, jawaban benar, bobot)
5. Simpan

### Mengerjakan Ujian (Peserta)
1. Login sebagai peserta
2. Pilih ujian dari daftar
3. Klik "Mulai Ujian"
4. Jawab soal-soal (jawaban otomatis tersimpan)
5. Navigasi dengan Next/Previous
6. Klik "Submit Ujian" setelah selesai
7. Lihat hasil dan penjelasan

### Export Laporan (Admin)
1. Buka menu "Laporan"
2. Atur filter (ujian, tanggal, peserta)
3. Klik "Export CSV"
4. File akan otomatis terunduh

## 🐛 Troubleshooting

### Error: "Connection refused"
- Pastikan MySQL running
- Check konfigurasi database di `.env`

### Error: "Class not found"
- Jalankan `composer dump-autoload`
- Check namespace di file

### Session tidak tersimpan
- Check `writable/session/` permission
- Restart server

### CAPTCHA tidak muncul
- Check `public/` permission
- Pastikan GD library enable di PHP

### Timer tidak berjalan
- Check console browser (F12)
- Pastikan JavaScript tidak error

## 📞 Support

Jika ada pertanyaan atau issue, silakan:
1. Check documentation di atas
2. Review code comments
3. Check error logs di `writable/logs/`

## 📄 License

MIT License - Free to use and modify

---

**Created with ❤️ for Online Assessment System**
**Version 1.0 © 2024**
