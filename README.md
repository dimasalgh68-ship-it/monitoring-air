# 💧 Water Quality Monitoring System

Real-time water quality monitoring system menggunakan ESP32, Laravel, dan Firebase untuk memantau pH, TDS, dan Turbidity air.

## 🚀 Features

- ⚡ **Real-time Monitoring** - Data sensor diupdate setiap 2 detik
- 🎨 **Modern Tron UI** - Interface futuristik dengan animasi neon
- 📊 **Live Charts** - Grafik real-time untuk visualisasi data
- 🔄 **Auto-Calibration** - Kalibrasi otomatis untuk sensor turbidity
- 📱 **Responsive Design** - Tampilan optimal di semua device
- 🔥 **Firebase Integration** - Database real-time dengan Firebase
- 📈 **Data Logging** - Histori data dengan pagination

## 🛠️ Tech Stack

### Hardware
- ESP32 Development Board
- pH Sensor (Analog)
- TDS Sensor (Gravity)
- Turbidity Sensor

### Software
- **Backend**: Laravel 11
- **Frontend**: Tailwind CSS, Chart.js
- **Database**: Firebase Realtime Database
- **Firmware**: Arduino C++ (ESP32)

## 📋 Requirements

- PHP >= 8.2
- Composer
- Node.js & NPM
- Arduino IDE / PlatformIO
- Firebase Account

## 🔧 Installation

### 1. Clone Repository
```bash
git clone https://github.com/dimasalgh68-ship-it/monitoring-air.git
cd monitoring-air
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

### 4. Configure Firebase
Update `.env` dengan Firebase credentials Anda

### 5. Run Development Server
```bash
php artisan serve
npm run dev
```

### 6. Upload Arduino Code
1. Buka `kode_iot/monitor.ino` di Arduino IDE
2. Update WiFi credentials dan Firebase URL
3. Upload ke ESP32

## 📊 Sensor Standards

### pH Level
- **Range**: 0 - 14
- **Standard**: 6.5 - 8.5 (Air Minum)
- **Status**:
  - < 3: Sangat Asam
  - 3-5: Asam
  - 5-6.5: Sedikit Asam
  - 6.5-7.5: Netral ✅
  - 7.5-9: Sedikit Basa
  - 9-11: Basa
  - > 11: Sangat Basa

### TDS (Total Dissolved Solids)
- **Unit**: ppm (parts per million)
- **Standard**: < 500 ppm (WHO)
- **Status**:
  - 0-50: Sangat Murni
  - 50-150: Murni
  - 150-300: Baik
  - 300-500: Cukup ✅
  - 500-1000: Tinggi
  - > 1000: Sangat Tinggi

### Turbidity (Kekeruhan)
- **Unit**: NTU (Nephelometric Turbidity Units)
- **Standard**: < 25 NTU (PDAM)
- **Status**:
  - < 5: Sangat Jernih
  - 5-10: Jernih
  - 10-25: Cukup Jernih ✅
  - 25-50: Agak Keruh
  - 50-100: Keruh
  - ≥ 100: Sangat Keruh

## 🎮 Usage

### Web Interface
Akses dashboard di: `http://localhost:8000`

### Serial Monitor Commands
- `T` - Manual turbidity calibration
- `R` - Reset all calibration
- `I` - Show calibration info
- `D` - Toggle debug mode

## 📁 Project Structure

```
monitoring-air/
├── app/
│   └── Http/Controllers/
│       └── MonitoringController2.php
├── resources/
│   └── views/
│       └── monitoring/
│           └── index2.blade.php
├── kode_iot/
│   ├── monitor.ino          # Main firmware
│   └── monitor_simple.ino   # Simple version
├── public/
│   └── favicon.svg
└── routes/
    └── web.php
```

## 🔐 Firebase Setup

1. Buat project di [Firebase Console](https://console.firebase.google.com/)
2. Enable Realtime Database
3. Set rules ke public (untuk testing):
```json
{
  "rules": {
    ".read": true,
    ".write": true
  }
}
```
4. Copy Database URL ke kode Arduino

## 🐛 Troubleshooting

### Data tidak terkirim ke Firebase
- Cek koneksi WiFi di Serial Monitor
- Pastikan Firebase URL benar
- Cek Firebase rules (harus allow read/write)

### Sensor tidak terbaca
- Cek koneksi pin sensor
- Pastikan voltage sensor sesuai (3.3V untuk ESP32)
- Gunakan command `D` untuk debug mode

### Turbidity tidak akurat
- Kalibrasi dengan air jernih menggunakan command `T`
- Pastikan sensor tercelup sempurna
- Bersihkan sensor dari kotoran

## 📝 License

MIT License - feel free to use this project!

## 👨‍💻 Author

**Dimas Alghifari**
- GitHub: [@dimasalgh68-ship-it](https://github.com/dimasalgh68-ship-it)

## 🙏 Acknowledgments

- Laravel Framework
- Firebase Realtime Database
- ESP32 Community
- Chart.js
- Tailwind CSS

---

⭐ Star this repo if you find it helpful!
