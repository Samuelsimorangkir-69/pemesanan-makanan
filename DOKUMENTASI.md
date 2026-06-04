# Dokumentasi Sistem Pemesanan Makanan Online

Aplikasi web pemesanan makanan online berbasis **Laravel** (Framework v13), **PHP 8+**, **MySQL**, dan **Bootstrap 5** dengan arsitektur **MVC**.

---

## 1. Analisis Kebutuhan Sistem

### 1.1 Latar Belakang
Sistem ini dirancang untuk memfasilitasi pemesanan makanan secara online. Pelanggan dapat melihat menu, memesan, dan melacak status pesanan. Admin mengelola kategori, menu, pesanan, dan laporan penjualan.

### 1.2 Aktor Sistem

| Aktor | Deskripsi |
|-------|-----------|
| **Admin** | Mengelola data master (kategori, menu), memproses pesanan, melihat laporan |
| **Pelanggan** | Registrasi, memesan makanan, mengelola keranjang, melihat riwayat |

### 1.3 Kebutuhan Fungsional

**Autentikasi**
- Admin: Login, Logout, Dashboard
- Pelanggan: Registrasi, Login, Logout, Profil

**Admin**
- Dashboard statistik (pelanggan, menu, pesanan, pendapatan)
- CRUD Kategori
- CRUD Menu (upload gambar, stok, harga)
- Manajemen pesanan & ubah status
- Laporan harian, bulanan, pendapatan

**Pelanggan**
- Lihat menu, pencarian, filter kategori
- Keranjang belanja (tambah, update, hapus)
- Checkout (alamat, metode pembayaran)
- Riwayat & detail pesanan

### 1.4 Kebutuhan Non-Fungsional
- Responsive design (Bootstrap 5)
- Validasi form (Form Request)
- Keamanan role-based (Middleware)
- Upload gambar menu
- Notifikasi SweetAlert2

---

## 2. Use Case Diagram

```mermaid
graph TB
    subgraph Admin
        A1[Login]
        A2[Logout]
        A3[Dashboard]
        A4[Kelola Kategori]
        A5[Kelola Menu]
        A6[Kelola Pesanan]
        A7[Laporan Penjualan]
    end

    subgraph Pelanggan
        P1[Registrasi]
        P2[Login]
        P3[Logout]
        P4[Lihat Menu]
        P5[Keranjang]
        P6[Checkout]
        P7[Riwayat Pesanan]
        P8[Profil]
    end

    AdminUser((Admin)) --> A1 & A2 & A3 & A4 & A5 & A6 & A7
    CustomerUser((Pelanggan)) --> P1 & P2 & P3 & P4 & P5 & P6 & P7 & P8
```

---

## 3. Activity Diagram

### 3.1 Proses Pemesanan (Pelanggan)

```mermaid
flowchart TD
    Start([Mulai]) --> Login{Sudah Login?}
    Login -->|Tidak| Register[Registrasi / Login]
    Register --> BrowseMenu
    Login -->|Ya| BrowseMenu[Lihat Daftar Menu]
    BrowseMenu --> SearchFilter[Pencarian / Filter Kategori]
    SearchFilter --> AddCart[Tambah ke Keranjang]
    AddCart --> CartView[Lihat Keranjang]
    CartView --> UpdateCart{Update / Hapus Item?}
    UpdateCart -->|Ya| CartView
    UpdateCart -->|Tidak| Checkout[Checkout]
    Checkout --> InputData[Input Alamat & Metode Bayar]
    InputData --> Confirm[Konfirmasi Pesanan]
    Confirm --> CreateOrder[Buat Order & Kurangi Stok]
    CreateOrder --> TrackStatus[Lacak Status Pesanan]
    TrackStatus --> End([Selesai])
```

### 3.2 Proses Admin Kelola Pesanan

```mermaid
flowchart TD
    Start([Admin Login]) --> Dashboard[Dashboard Admin]
    Dashboard --> ViewOrders[Lihat Daftar Pesanan]
    ViewOrders --> Detail[Detail Pesanan]
    Detail --> UpdateStatus{Ubah Status}
    UpdateStatus -->|Menunggu Konfirmasi| Diproses
    UpdateStatus -->|Diproses| Diantar[Sedang Diantar]
    UpdateStatus -->|Sedang Diantar| Selesai
    UpdateStatus -->|Batal| Dibatalkan
    Diproses --> End([Selesai])
    Diantar --> End
    Selesai --> End
    Dibatalkan --> End
```

---

## 4. ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    USERS ||--o{ CARTS : has
    CATEGORIES ||--o{ MENUS : contains
    MENUS ||--o{ CARTS : "in cart"
    ORDERS ||--o{ ORDER_DETAILS : contains
    MENUS ||--o{ ORDER_DETAILS : "ordered as"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin, pelanggan"
        timestamps created_at updated_at
    }

    CATEGORIES {
        bigint id PK
        string nama_kategori
        timestamps created_at updated_at
    }

    MENUS {
        bigint id PK
        bigint category_id FK
        string nama_menu
        decimal harga
        text deskripsi
        string gambar
        int stok
        timestamps created_at updated_at
    }

    CARTS {
        bigint id PK
        bigint user_id FK
        bigint menu_id FK
        int quantity
        timestamps created_at updated_at
    }

    ORDERS {
        bigint id PK
        bigint user_id FK
        decimal total_harga
        text alamat_pengiriman
        string metode_pembayaran
        enum status
        timestamps created_at updated_at
    }

    ORDER_DETAILS {
        bigint id PK
        bigint order_id FK
        bigint menu_id FK
        int quantity
        decimal harga
        decimal subtotal
        timestamps created_at updated_at
    }
```

### Relasi Eloquent

| Model | Relasi |
|-------|--------|
| User | hasMany Orders, hasMany Carts |
| Category | hasMany Menus |
| Menu | belongsTo Category, hasMany Carts, hasMany OrderDetails |
| Cart | belongsTo User, belongsTo Menu |
| Order | belongsTo User, hasMany OrderDetails |
| OrderDetail | belongsTo Order, belongsTo Menu |

---

## 5. Instalasi & Konfigurasi di XAMPP

### 5.1 Prasyarat
- XAMPP (Apache + MySQL + PHP 8+)
- Composer
- Extension PHP: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`

### 5.2 Langkah Instalasi

**1. Clone / salin project ke htdocs**
```bash
# Project sudah berada di:
/Applications/XAMPP/xamppfiles/htdocs/makanan
```

**2. Install dependencies**
```bash
cd /Applications/XAMPP/xamppfiles/htdocs/makanan
composer install
```

**3. Buat database MySQL di phpMyAdmin**
- Buka http://localhost/phpmyadmin
- Buat database: `db_makanan`
- Collation: `utf8mb4_unicode_ci`

**4. Konfigurasi file `.env`**
```env
APP_NAME="Pemesanan Makanan Online"
APP_URL=http://localhost/makanan/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_makanan
DB_USERNAME=root
DB_PASSWORD=
```

**5. Generate key & migrasi**
```bash
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
```

**6. Konfigurasi Apache (Virtual Host opsional)**

Akses via: `http://localhost/makanan/public`

Atau buat Virtual Host:
```apache
<VirtualHost *:80>
    DocumentRoot "/Applications/XAMPP/xamppfiles/htdocs/makanan/public"
    ServerName makanan.test
    <Directory "/Applications/XAMPP/xamppfiles/htdocs/makanan/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

**7. Set permission folder storage (Linux/Mac)**
```bash
chmod -R 775 storage bootstrap/cache
```

### 5.3 Akun Demo (Seeder)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@makanan.com | password |
| Pelanggan | pelanggan@makanan.com | password |

---

## 6. Struktur Project

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── CartController.php
│   │   ├── CategoryController.php
│   │   ├── CustomerMenuController.php
│   │   ├── DashboardController.php
│   │   ├── MenuController.php
│   │   ├── OrderController.php
│   │   ├── ProfileController.php
│   │   └── ReportController.php
│   ├── Middleware/
│   │   ├── AdminMiddleware.php
│   │   └── CustomerMiddleware.php
│   └── Requests/
│       ├── CategoryRequest.php
│       ├── CheckoutRequest.php
│       ├── LoginRequest.php
│       ├── MenuRequest.php
│       ├── OrderStatusRequest.php
│       ├── ProfileRequest.php
│       └── RegisterRequest.php
├── Models/
│   ├── Cart.php
│   ├── Category.php
│   ├── Menu.php
│   ├── Order.php
│   ├── OrderDetail.php
│   └── User.php
database/
├── migrations/
├── seeders/DatabaseSeeder.php
└── factories/UserFactory.php
resources/views/
├── layouts/app.blade.php
├── auth/
├── admin/
└── customer/
routes/web.php
```

---

## 7. Status Pesanan

| Status | Keterangan |
|--------|------------|
| Menunggu Konfirmasi | Pesanan baru masuk |
| Diproses | Sedang dimasak/disiapkan |
| Sedang Diantar | Dalam pengiriman |
| Selesai | Pesanan selesai |
| Dibatalkan | Pesanan dibatalkan |

---

## 8. Teknologi Frontend

- **Bootstrap 5.3** — UI framework
- **Bootstrap Icons** — ikon
- **DataTables** — tabel interaktif
- **SweetAlert2** — notifikasi
- **jQuery** — dependency DataTables

---

## 9. Menjalankan Development Server

```bash
php artisan serve
# Akses: http://127.0.0.1:8000
```

Pastikan MySQL XAMPP sudah running sebelum migrate.
