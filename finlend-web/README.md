# 🏦 FinLend - Sistem Analisis Kredit (Laravel + FastAPI)

## 📦 Teknologi

**Backend AI (FastAPI):** Feedforward Neural Network (MLPClassifier) + Fuzzy Logic  
**Frontend Web (Laravel):** Form input + Tampilan hasil

---

## 🚀 Cara Menjalankan

### 1. Jalankan FastAPI (AI Engine)

```bash
cd "AIML PROYEK/VSC"
python -m pip install -r requirements.txt
python 1_data_cleaning.py
python 2_model_training.py
uvicorn main:app --reload --port 8000
```

Atau dengan uvicorn:
```bash
uvicorn main:app --reload
```

Akses: http://127.0.0.1:8000/docs

---

### 2. Jalankan Laravel (Web Interface)

**Terminal Baru:**
```bash
cd "AIML PROYEK/finlend-web"
php artisan serve --port=8080
```

Akses: http://127.0.0.1:8080

---

## 📋 Alur Kerja

1. User isi form 25 fitur yang dipakai model di Laravel
2. Laravel kirim data ke FastAPI `/hitung-kredit`
3. FastAPI:
   - Feedforward Neural Network → hitung risiko gagal bayar
   - Fuzzy Logic → hitung limit & bunga
4. Laravel tampilkan hasil (DISETUJUI/DITOLAK)

---

## 🔧 Troubleshooting

**Laravel tidak bisa koneksi ke FastAPI:**
- Pastikan FastAPI sudah running di port 8000
- Cek `KreditController.php` line 28, pastikan URL: `http://127.0.0.1:8000/hitung-kredit`

**Port bentrok:**
- FastAPI: gunakan port `8000`
- Laravel: gunakan port `8080`
- Update URL di controller jika port FastAPI berubah

## Catatan Data

Dataset Loan Default memakai skala mortgage Amerika Serikat. Karena itu,
pendapatan dan rekomendasi limit pada demo ini menggunakan USD. Ini adalah
simulasi akademik, bukan keputusan kredit produksi.

---

## 📁 Struktur File

```
AIML PROYEK/
│
├── VSC/                        # FastAPI AI Engine
│   ├── main.py                 # API endpoint
│   ├── finlend_nn_model.pkl
│   ├── finlend_scaler.pkl
│   └── ...
│
└── finlend-web/                # Laravel Web
    ├── app/Http/Controllers/
    │   └── KreditController.php    # HTTP logic
    ├── resources/views/kredit/
    │   ├── form.blade.php          # Input form
    │   └── hasil.blade.php         # Result page
    └── routes/web.php
```
