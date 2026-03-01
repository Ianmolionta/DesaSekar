# 📋 Dokumentasi Sistem Login & Registrasi Desa

## ✅ Perbaikan yang Dilakukan

### 1. **Database Migration**
- ✓ Menghapus migration redundan yang menyebabkan error "Duplicate column name 'role'"
- ✓ Kolom `role` sudah ada di migration pertama dengan default value 'user'

### 2. **Authentication Controllers**

#### `RegisteredUserController.php`
- ✓ Menambahkan custom validation messages dalam bahasa Indonesia
- ✓ Error handling dengan try-catch
- ✓ Cek duplikasi email sebelum create user
- ✓ Validasi password kuat menggunakan `Rules\Password::defaults()`
- ✓ Success message setelah registrasi berhasil

#### `AuthenticatedSessionController.php`
- ✓ Menambahkan custom validation messages
- ✓ Error handling yang lebih baik
- ✓ Routing otomatis ke dashboard user atau admin
- ✓ Session regeneration untuk keamanan
- ✓ Success messages untuk login dan logout

### 3. **Middleware untuk Role-Based Access**

#### `IsAdmin.php` (BARU)
- ✓ Hanya admin yang bisa akses `/admin/*` routes
- ✓ Redirect ke home jika non-admin mencoba akses
- ✓ Error message yang informatif

#### `IsUser.php` (BARU)
- ✓ Hanya user regular yang bisa akses `/dashboard` dan pendaftaran
- ✓ Redirect admin ke admin dashboard
- ✓ Redirect guest ke login page

### 4. **Routes Configuration**

#### `routes/web.php`
- ✓ User routes menggunakan middleware `['auth', 'is-user']`
- ✓ Admin routes menggunakan middleware `['auth', 'is-admin']`
- ✓ Proper role-based access control

#### `routes/auth.php`
- ✓ Login dan register hanya untuk guest (tidak login)
- ✓ Logout hanya untuk authenticated users

### 5. **View Improvements**

#### Login & Register Views
- ✓ Menampilkan error messages dengan styling yang lebih baik
- ✓ Success messages untuk feedback positif
- ✓ Better border styling untuk error alerts

### 6. **Exception Handler**
- ✓ `app/Exceptions/Handler.php` sudah dibuat
- ✓ AppServiceProvider mengikat exception handler ke container

---

## 🔑 Akun Default untuk Admin

Akun admin sudah pra-konfigurasi di database seeder dan **TIDAK perlu registrasi**:

```
Email:    admin@desa.id
Password: admin123
Role:     admin
```

Untuk setup akun admin default, jalankan:
```bash
php artisan db:seed
```

---

## 👤 Akun Test untuk User

Akun user test juga tersedia (opsional):

```
Email:    user@desa.id
Password: user123
Role:     user
```

---

## 🚀 Cara Menggunakan Sistem

### **1. Setup Awal**
```bash
# Install dependencies
composer install

# Setup database
php artisan migrate:fresh --seed

# Start development server
php artisan serve
```

### **2. Login sebagai Admin**
1. Buka http://localhost:8000/login
2. Masukkan:
   - Email: `admin@desa.id`
   - Password: `admin123`
3. Anda akan redirect ke `/admin/dashboard`

### **3. Login sebagai User**
1. Buka http://localhost:8000/login
2. Masukkan:
   - Email: `user@desa.id`
   - Password: `user123`
3. Anda akan redirect ke `/dashboard`

### **4. Registrasi User Baru**
1. Buka http://localhost:8000/register
2. Isi form:
   - Nama: [nama lengkap]
   - Email: [email yang belum terdaftar]
   - Password: [minimal 8 karakter, pastikan aman]
   - Konfirmasi Password: [sama dengan password]
3. Klik tombol "Daftar"
4. User baru akan auto login dan redirect ke `/dashboard`

### **5. Logout**
- Klik tombol Logout di dashboard
- Anda akan redirect ke home page

---

## 🔒 Fitur Keamanan

✓ **Password Hashing**: Semua password di-hash menggunakan Bcrypt
✓ **Session Management**: Session di-regenerate setelah login
✓ **CSRF Protection**: Semua forms dilindungi CSRF token
✓ **Role-Based Access Control**: User dan admin punya akses berbeda
✓ **Email Unique Validation**: Email tidak boleh duplikat
✓ **Password Confirmation**: Password harus diconfirm saat registrasi
✓ **Password Strength**: Password harus minimal 8 karakter dan kuat

---

## ⚠️ Validasi Form

### Registrasi
- **Nama**: Wajib, teks, max 255 karakter
- **Email**: Wajib, format email valid, belum terdaftar
- **Password**: Wajib, min 8 karakter, kuat, harus dikonfirmasi

### Login
- **Email**: Wajib, format email valid
- **Password**: Wajib

---

## 📱 Routing Structure

```
GET  /                              → Home page
GET  /login                         → Login form
POST /login                         → Process login
GET  /register                      → Register form
POST /register                      → Process registration
POST /logout                        → Process logout (auth required)

GET  /dashboard                     → User dashboard (user only)
GET  /pendaftaran                   → User registration form
GET  /pendaftaran/edit              → Edit registration (user only)
GET  /pendaftaran/status            → Check registration status (user only)

GET  /admin/dashboard               → Admin dashboard (admin only)
GET  /admin/pendaftar               → List of applicants (admin only)
GET  /admin/pendaftar/detail        → Applicant details (admin only)
GET  /admin/users                   → Manage users (admin only)
```

---

## 🐛 Error Handling

Semua error ditangani dengan:
- Custom messages dalam bahasa Indonesia
- Redirect ke previous page dengan input preserved
- Error display di view dengan styling yang jelas
- Try-catch blocks untuk exception handling

---

## 📝 Catatan Penting

1. **Admin tidak perlu registrasi** - sudah pra-setup di database
2. **User banya registrasi melalui halaman register** - hanya user biasa
3. **Role otomatis diset** - saat registrasi role = 'user', tidak bisa diubah dari form
4. **Admin hanya bisa ditambah melalui code** - edit database seeder atau create manually

---

## 🔧 Troubleshooting

### Login tidak bekerja
- Pastikan database sudah di-migrate: `php artisan migrate`
- Pastikan seeder sudah dijalankan: `php artisan db:seed`
- Check `.env` file untuk database credentials

### Email sudah terdaftar
- Gunakan email yang belum pernah didaftar
- Jika ingin registrasi ulang, hapus record di database: `php artisan tinker`

### Password tidak sesuai
- Pastikan minimal 8 karakter
- Pastikan konfirmasi password sama dengan password
- Gunakan kombinasi huruf, angka, dan simbol untuk keamanan

### Akses admin ditolak
- Pastikan login dengan akun admin (admin@desa.id)
- Check role di database: `php artisan tinker` → `User::all()`

