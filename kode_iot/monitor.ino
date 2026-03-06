#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>
#include <EEPROM.h>

// ========================
// Pin Sensor
// ========================
#define PH_PIN 34        // Analog pH Sensor
#define TDS_PIN 35       // Analog TDS Sensor (Gravity)
#define TURBIDITY_PIN 32 // Turbidity Sensor

#define SAMPLES 30
#define MA_SIZE 20
#define EEPROM_SIZE 32  // Increased for calibration flags

// ========================
// WIFI + FIREBASE
// ========================
const char* ssid = "Dimas123";
const char* password = "12345678";
String firebaseHost = "https://drone-1e267-default-rtdb.asia-southeast1.firebasedatabase.app";
String devicePath = "/sensors/device_01";

// ========================
// Moving Average
// ========================
float ph_history[MA_SIZE], tds_history[MA_SIZE], turb_history[MA_SIZE];
int ph_ma_index = 0, tds_ma_index = 0, turb_ma_index = 0;
bool ph_ma_filled = false, tds_ma_filled = false, turb_ma_filled = false;

// ========================
// Kalibrasi pH (Analog pH Sensor)
// ========================
float ph_offset = 0.0;      // Offset kalibrasi pH
float ph_suhu = 25.0;       // Suhu kompensasi

// Auto-calibration pH
float ph_baseline = 0.0;
int ph_stable_count = 0;
bool ph_calibrated = true;

// ========================
// Kalibrasi TDS (Gravity TDS Sensor)
// ========================
float tdsKValue = 1.0;      // K value untuk TDS sensor
float tds_suhu = 25.0;      // Suhu kompensasi
#define VREF 3.3            // Voltage reference ESP32
#define SCOUNT 30           // Sample count untuk TDS

// Auto-calibration TDS
float tds_baseline = 0.0;
int tds_stable_count = 0;
bool tds_calibrated = true;

// ========================
// Kalibrasi Turbidity
// ========================
float turb_offset = 0.0;    // Offset kalibrasi turbidity

// Auto-calibration Turbidity
float turb_baseline = 0.0;
int turb_stable_count = 0;
bool turb_calibrated = true;

// ========================
// Auto-Calibration Settings
// ========================
#define STABLE_THRESHOLD 0.05  // Threshold untuk mendeteksi nilai stabil
#define STABLE_SAMPLES 20      // Jumlah sample stabil yang dibutuhkan
#define CALIBRATION_TIMEOUT 60000  // Timeout kalibrasi (60 detik)

// ========================
// Helper Functions
// ========================
float bacaVoltage(int pin) {
  int buffer[SAMPLES];
  for (int i = 0; i < SAMPLES; i++) {
    buffer[i] = analogRead(pin);
    delay(20);
  }
  
  // Sorting untuk median filtering
  for (int i = 0; i < SAMPLES - 1; i++) {
    for (int j = i + 1; j < SAMPLES; j++) {
      if (buffer[i] > buffer[j]) {
        int t = buffer[i];
        buffer[i] = buffer[j];
        buffer[j] = t;
      }
    }
  }
  
  // Ambil nilai tengah (median)
  long sum = 0;
  int start = SAMPLES / 4;
  int end = SAMPLES * 3 / 4;
  for (int i = start; i < end; i++) sum += buffer[i];

  return (float)sum / (end - start) * VREF / 4095.0;
}

float movingAverage(float val, float* history, int& index, bool& filled) {
  history[index] = val;
  index = (index + 1) % MA_SIZE;
  if (index == 0) filled = true;

  int count = filled ? MA_SIZE : index;
  float sum = 0;
  for (int i = 0; i < count; i++) sum += history[i];
  return sum / count;
}

// ========================
// pH Sensor Functions (Analog pH Sensor)
// ========================
float voltageToPH(float voltage) {
  // Jika voltage terlalu tinggi atau rendah (sensor tidak tercelup), return nilai default
  if (voltage > 3.2 || voltage < 0.3) {
    return 7.0;  // Return netral jika sensor tidak tercelup
  }
  
  // Formula untuk Analog pH Sensor
  // pH = 7 + ((2.5 - voltage) / 0.18)
  // Dengan kompensasi suhu
  float kompensasi = 1.0 + 0.003 * (ph_suhu - 25.0);
  float ph = 7.0 + ((2.5 - voltage) / 0.18);
  ph = ph * kompensasi + ph_offset;
  return constrain(ph, 0.0, 14.0);
}

// ========================
// TDS Sensor Functions (Gravity TDS Sensor)
// ========================
float voltageToTDS(float voltage) {
  // Jika voltage terlalu tinggi (sensor tidak tercelup), return 0
  if (voltage > 3.0) {
    return 0;  // Sensor tidak tercelup dalam air
  }
  
  // Kompensasi suhu
  float compensationCoefficient = 1.0 + 0.02 * (tds_suhu - 25.0);
  float compensationVoltage = voltage / compensationCoefficient;
  
  // Konversi ke TDS (ppm)
  float tdsValue = (133.42 * compensationVoltage * compensationVoltage * compensationVoltage 
                    - 255.86 * compensationVoltage * compensationVoltage 
                    + 857.39 * compensationVoltage) * 0.5 * tdsKValue;
  
  return max(0.0f, tdsValue);
}

// ========================
// Turbidity Sensor Functions
// ========================
float voltageToNTU(float voltage) {
  // Deteksi sensor tidak tercelup atau error
  // Turbidity sensor biasanya output 4-5V saat tidak tercelup (tergantung model)
  if (voltage < 0.3) {
    return -1;  // Error: voltage terlalu rendah
  }
  
  if (voltage > 4.8) {
    return -1;  // Error: sensor tidak tercelup atau error
  }
  
  // Formula untuk Turbidity Sensor
  // Voltage tinggi = air jernih, voltage rendah = air keruh
  // Menggunakan formula linear interpolation untuk hasil lebih smooth
  // MAKSIMAL: 100 NTU
  float ntu;
  
  if (voltage >= 4.0) {
    // Air sangat jernih
    ntu = (4.5 - voltage) * 10.0;  // 0-5 NTU (4.5V = 0, 4.0V = 5)
  } else if (voltage >= 3.5) {
    // Linear interpolation: 4.0V = 5 NTU, 3.5V = 10 NTU
    ntu = 5.0 + (4.0 - voltage) * 10.0;  // 5-10 NTU
  } else if (voltage >= 3.0) {
    // Linear interpolation: 3.5V = 10 NTU, 3.0V = 25 NTU
    ntu = 10.0 + (3.5 - voltage) * 30.0;  // 10-25 NTU
  } else if (voltage >= 2.5) {
    // Linear interpolation: 3.0V = 25 NTU, 2.5V = 50 NTU
    ntu = 25.0 + (3.0 - voltage) * 50.0;  // 25-50 NTU
  } else if (voltage >= 2.0) {
    // Linear interpolation: 2.5V = 50 NTU, 2.0V = 100 NTU
    ntu = 50.0 + (2.5 - voltage) * 100.0;  // 50-100 NTU
  } else {
    // Sangat keruh - cap at 100 NTU
    ntu = 100.0;  // Maksimal 100 NTU
  }
  
  ntu = ntu + turb_offset;
  
  // Pastikan tidak melebihi 100 NTU
  if (ntu > 100.0) ntu = 100.0;
  
  return max(0.0f, ntu);
}

void loadSemuaKalibrasi() {
  EEPROM.get(0, ph_offset);
  EEPROM.get(4, tdsKValue);
  EEPROM.get(8, turb_offset);
  EEPROM.get(12, ph_calibrated);
  EEPROM.get(13, tds_calibrated);
  EEPROM.get(14, turb_calibrated);
  
  if (isnan(ph_offset)) ph_offset = 0.0;
  if (isnan(tdsKValue) || tdsKValue <= 0) tdsKValue = 1.0;
  if (isnan(turb_offset)) turb_offset = 0.0;
}

void saveKalibrasi() {
  EEPROM.put(0, ph_offset);
  EEPROM.put(4, tdsKValue);
  EEPROM.put(8, turb_offset);
  EEPROM.put(12, ph_calibrated);
  EEPROM.put(13, tds_calibrated);
  EEPROM.put(14, turb_calibrated);
  EEPROM.commit();
}

// ========================
// Auto-Calibration Functions
// ========================
bool isValueStable(float current, float baseline, float threshold) {
  return abs(current - baseline) < threshold;
}

void autoCalibratePH(float ph_raw, float ph_volt) {
  if (ph_calibrated) return;
  
  // Deteksi sensor tercelup dalam air netral (pH ~7)
  if (ph_volt > 2.3 && ph_volt < 2.7) {  // Range voltage untuk pH 7
    if (ph_baseline == 0.0) {
      ph_baseline = ph_raw;
      ph_stable_count = 0;
    } else if (isValueStable(ph_raw, ph_baseline, STABLE_THRESHOLD)) {
      ph_stable_count++;
      if (ph_stable_count >= STABLE_SAMPLES) {
        // Kalibrasi: asumsikan air netral pH 7.0
        ph_offset = 7.0 - ph_baseline;
        ph_calibrated = true;
        saveKalibrasi();
        Serial.println("\n✓ pH AUTO-CALIBRATED!");
        Serial.print("  Offset: "); Serial.println(ph_offset);
      }
    } else {
      ph_baseline = ph_raw;
      ph_stable_count = 0;
    }
  }
}

void autoCalibrateTDS(float tds_raw, float tds_volt) {
  if (tds_calibrated) return;
  
  // Deteksi sensor tercelup dalam air bersih (TDS rendah)
  if (tds_volt > 0.5 && tds_volt < 1.5) {  // Range voltage untuk air bersih
    if (tds_baseline == 0.0) {
      tds_baseline = tds_raw;
      tds_stable_count = 0;
    } else if (isValueStable(tds_raw, tds_baseline, 10.0)) {  // Threshold 10 ppm
      tds_stable_count++;
      if (tds_stable_count >= STABLE_SAMPLES) {
        // Kalibrasi: asumsikan air bersih ~50 ppm
        if (tds_baseline > 50) {
          tdsKValue = 50.0 / tds_baseline;
        }
        tds_calibrated = true;
        saveKalibrasi();
        Serial.println("\n✓ TDS AUTO-CALIBRATED!");
        Serial.print("  K-Value: "); Serial.println(tdsKValue);
      }
    } else {
      tds_baseline = tds_raw;
      tds_stable_count = 0;
    }
  }
}

void autoCalibrateTurbidity(float ntu_raw, float turb_volt) {
  if (turb_calibrated) return;
  
  // Skip jika sensor error
  if (ntu_raw < 0) return;
  
  // Deteksi sensor tercelup dalam air jernih
  // Range voltage lebih lebar untuk menangkap berbagai kondisi air jernih
  // PENTING: Kalibrasi otomatis akan menganggap kondisi saat ini sebagai air jernih (0 NTU)
  if (turb_volt > 2.0 && turb_volt < 4.8) {  // Range voltage sangat lebar untuk fleksibilitas
    if (turb_baseline == 0.0) {
      turb_baseline = ntu_raw;
      turb_stable_count = 0;
      Serial.println("\n>>> Turbidity calibration started...");
      Serial.print("    Baseline voltage: "); Serial.print(turb_volt, 3); Serial.println("V");
    } else if (isValueStable(ntu_raw, turb_baseline, 10.0)) {  // Threshold 10 NTU (sangat toleran)
      turb_stable_count++;
      
      // Tampilkan progress setiap 5 sample
      if (turb_stable_count % 5 == 0) {
        Serial.print("    Progress: "); 
        Serial.print(turb_stable_count); 
        Serial.print("/"); 
        Serial.println(STABLE_SAMPLES);
      }
      
      if (turb_stable_count >= STABLE_SAMPLES) {
        // Kalibrasi: asumsikan air jernih ~0 NTU
        turb_offset = -turb_baseline;
        turb_calibrated = true;
        saveKalibrasi();
        Serial.println("\n╔════════════════════════════════════════╗");
        Serial.println("║  ✓ TURBIDITY AUTO-CALIBRATED!         ║");
        Serial.println("╚════════════════════════════════════════╝");
        Serial.print("  Voltage: "); Serial.print(turb_volt, 3); Serial.println("V");
        Serial.print("  Raw NTU: "); Serial.println(turb_baseline, 2);
        Serial.print("  Offset: "); Serial.println(turb_offset, 2);
        Serial.println("  Calibrated to: 0 NTU (Air Jernih)\n");
      }
    } else {
      turb_baseline = ntu_raw;
      turb_stable_count = 0;
    }
  }
}

void resetCalibration() {
  ph_calibrated = false;
  tds_calibrated = false;
  turb_calibrated = false;
  ph_offset = 0.0;
  tdsKValue = 1.0;
  turb_offset = 0.0;
  ph_baseline = 0.0;
  tds_baseline = 0.0;
  turb_baseline = 0.0;
  ph_stable_count = 0;
  tds_stable_count = 0;
  turb_stable_count = 0;
  saveKalibrasi();
  Serial.println("\n⚠ CALIBRATION RESET!");
}

// ========================
// STATUS LAYAK MINUM
// ========================
String tentukanStatus(float ph, float tds_ppm, float ntu) {
  // Standar kualitas air minum (WHO/Permenkes)
  bool ph_ok = (ph >= 6.5 && ph <= 8.5);
  bool tds_ok = (tds_ppm < 500);    // < 500 ppm
  bool turb_ok = (ntu < 25);         // < 25 NTU (standar PDAM)
  
  if (ph_ok && tds_ok && turb_ok) {
    return "Layak Minum";
  } else {
    return "Tidak Layak Minum";
  }
}

// ========================
// FIREBASE SEND
// ========================
void kirimKeFirebase(float ph, float tds_ppm, float ntu) {
  if (WiFi.status() != WL_CONNECTED) return;

  String status = tentukanStatus(ph, tds_ppm, ntu);

  HTTPClient http;
  StaticJsonDocument<256> doc;
  doc["ph"] = ph;
  doc["tds"] = tds_ppm;
  doc["turbidity"] = ntu;
  doc["status"] = status;
  doc["timestamp"] = millis() / 1000;

  String jsonData;
  serializeJson(doc, jsonData);

  // Update current
  http.begin(firebaseHost + devicePath + "/current.json");
  http.addHeader("Content-Type", "application/json");
  http.PUT(jsonData);
  http.end();

  // Add logs
  http.begin(firebaseHost + devicePath + "/logs.json");
  http.addHeader("Content-Type", "application/json");
  http.POST(jsonData);
  http.end();
}

// ========================
// ARDUINO SETUP
// ========================
void setup() {
  Serial.begin(115200);
  delay(1000);
  
  Serial.println("\n\n=================================");
  Serial.println("  WATER QUALITY MONITORING");
  Serial.println("  ESP32 - Starting...");
  Serial.println("=================================\n");
  
  EEPROM.begin(EEPROM_SIZE);
  loadSemuaKalibrasi();
  
  Serial.println("Kalibrasi loaded:");
  Serial.print("  pH offset: "); Serial.print(ph_offset);
  Serial.println(ph_calibrated ? " [CALIBRATED]" : " [NOT CALIBRATED]");
  Serial.print("  TDS K-value: "); Serial.print(tdsKValue);
  Serial.println(tds_calibrated ? " [CALIBRATED]" : " [NOT CALIBRATED]");
  Serial.print("  Turbidity offset: "); Serial.print(turb_offset);
  Serial.println(turb_calibrated ? " [CALIBRATED]" : " [NOT CALIBRATED]");
  Serial.println();
  
  if (!ph_calibrated || !tds_calibrated || !turb_calibrated) {
    Serial.println("╔════════════════════════════════════════╗");
    Serial.println("║   AUTO-CALIBRATION MODE ACTIVE         ║");
    Serial.println("║                                        ║");
    Serial.println("║   Celupkan sensor ke dalam:           ║");
    if (!ph_calibrated) {
      Serial.println("║   • pH: Air netral (pH ~7)             ║");
    }
    if (!tds_calibrated) {
      Serial.println("║   • TDS: Air bersih/mineral            ║");
    }
    if (!turb_calibrated) {
      Serial.println("║   • Turbidity: Air JERNIH/BERSIH       ║");
      Serial.println("║     (Pastikan air benar-benar jernih!) ║");
    }
    Serial.println("║                                        ║");
    Serial.println("║   Tunggu hingga nilai stabil...        ║");
    Serial.println("║                                        ║");
    Serial.println("║   Manual Calibration:                  ║");
    Serial.println("║   Ketik 'T' untuk kalibrasi turbidity  ║");
    Serial.println("║   Ketik 'R' untuk reset semua         ║");
    Serial.println("║   Ketik 'I' untuk info kalibrasi      ║");
    Serial.println("╚════════════════════════════════════════╝");
    Serial.println();
  }

  Serial.print("Connecting to WiFi: ");
  Serial.println(ssid);
  WiFi.begin(ssid, password);
  
  int attempts = 0;
  while (WiFi.status() != WL_CONNECTED && attempts < 20) {
    delay(500);
    Serial.print(".");
    attempts++;
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("\n✓ WiFi connected!");
    Serial.print("IP Address: ");
    Serial.println(WiFi.localIP());
  } else {
    Serial.println("\n✗ WiFi connection failed!");
  }
  
  Serial.println("\n=================================");
  Serial.println("  System Ready - Starting Loop");
  Serial.println("=================================\n");
}

// ========================
// MAIN LOOP
// ========================
unsigned long lastSend = 0;
const unsigned long interval = 10000; // 10 detik

void loop() {
  // Cek serial input untuk reset kalibrasi atau kalibrasi manual
  if (Serial.available() > 0) {
    char cmd = Serial.read();
    if (cmd == 'r' || cmd == 'R') {
      Serial.println("\n>>> RESETTING CALIBRATION...");
      resetCalibration();
      Serial.println(">>> Calibration reset complete. Please recalibrate sensors.\n");
    } else if (cmd == 't' || cmd == 'T') {
      // Manual turbidity calibration - set current reading as 0 NTU
      Serial.println("\n>>> MANUAL TURBIDITY CALIBRATION...");
      float turb_volt = bacaVoltage(TURBIDITY_PIN);
      float ntu_raw = voltageToNTU(turb_volt);
      turb_offset = -ntu_raw;
      turb_calibrated = true;
      saveKalibrasi();
      Serial.println("✓ Turbidity calibrated to 0 NTU!");
      Serial.print("  Voltage: "); Serial.print(turb_volt, 3); Serial.println("V");
      Serial.print("  Offset: "); Serial.println(turb_offset, 2);
      Serial.println();
    } else if (cmd == 'i' || cmd == 'I') {
      // Show calibration info
      Serial.println("\n╔════════════════════════════════════════╗");
      Serial.println("║       CALIBRATION INFO                 ║");
      Serial.println("╚════════════════════════════════════════╝");
      Serial.print("pH Offset: "); Serial.print(ph_offset, 3);
      Serial.println(ph_calibrated ? " [CALIBRATED]" : " [NOT CALIBRATED]");
      Serial.print("TDS K-Value: "); Serial.print(tdsKValue, 3);
      Serial.println(tds_calibrated ? " [CALIBRATED]" : " [NOT CALIBRATED]");
      Serial.print("Turbidity Offset: "); Serial.print(turb_offset, 3);
      Serial.println(turb_calibrated ? " [CALIBRATED]" : " [NOT CALIBRATED]");
      Serial.println("\nCommands:");
      Serial.println("  R - Reset all calibration");
      Serial.println("  T - Manual turbidity calibration (set to 0 NTU)");
      Serial.println("  I - Show this info");
      Serial.println();
    }
  }
  
  // Baca pH Sensor
  float ph_volt = bacaVoltage(PH_PIN);
  float ph_raw = voltageToPH(ph_volt);
  float ph_stabil = movingAverage(ph_raw, ph_history, ph_ma_index, ph_ma_filled);

  // Auto-calibrate pH jika belum dikalibrasi
  if (!ph_calibrated) {
    autoCalibratePH(ph_stabil, ph_volt);
  }

  // Baca TDS Sensor (dalam ppm)
  float tds_volt = bacaVoltage(TDS_PIN);
  float tds_ppm = voltageToTDS(tds_volt);
  float tds_stabil = movingAverage(tds_ppm, tds_history, tds_ma_index, tds_ma_filled);

  // Auto-calibrate TDS jika belum dikalibrasi
  if (!tds_calibrated) {
    autoCalibrateTDS(tds_stabil, tds_volt);
  }

  // Baca Turbidity Sensor (dalam NTU)
  float turb_volt = bacaVoltage(TURBIDITY_PIN);
  float ntu_raw = voltageToNTU(turb_volt);
  float ntu_stabil = movingAverage(ntu_raw, turb_history, turb_ma_index, turb_ma_filled);

  // Auto-calibrate Turbidity jika belum dikalibrasi
  if (!turb_calibrated) {
    autoCalibrateTurbidity(ntu_stabil, turb_volt);
  }

  // Tentukan status
  String status = tentukanStatus(ph_stabil, tds_stabil, ntu_stabil);

  // Tampilkan Serial dengan format lebih jelas
  Serial.println("┌─────────────────────────────────────────┐");
  
  Serial.print("│ pH Level    : "); 
  Serial.print(ph_stabil, 2); 
  Serial.print(" ("); Serial.print(ph_volt, 3); Serial.print("V)");
  if (!ph_calibrated) Serial.print(" [CALIBRATING...]");
  else if (ph_volt > 3.2 || ph_volt < 0.3) Serial.print(" [NOT IN WATER]");
  Serial.println();
  
  Serial.print("│ TDS         : "); 
  Serial.print(tds_stabil, 0); 
  Serial.print(" ppm ("); Serial.print(tds_volt, 3); Serial.print("V)");
  if (!tds_calibrated) Serial.print(" [CALIBRATING...]");
  else if (tds_volt > 3.0) Serial.print(" [NOT IN WATER]");
  Serial.println();
  
  Serial.print("│ Turbidity   : "); 
  if (ntu_stabil < 0) {
    Serial.print("ERROR");
    Serial.print(" ("); Serial.print(turb_volt, 3); Serial.print("V)");
    Serial.print(" [SENSOR ERROR]");
  } else {
    Serial.print(ntu_stabil, 2);  // Ubah dari 1 desimal ke 2 desimal untuk lebih detail
    Serial.print(" NTU ("); Serial.print(turb_volt, 3); Serial.print("V)");
    if (!turb_calibrated) Serial.print(" [CALIBRATING...]");
    else if (turb_volt < 0.3 || turb_volt > 4.8) Serial.print(" [SENSOR ERROR]");
  }
  Serial.println();
  
  Serial.print("│ Status      : "); 
  Serial.println(status);
  
  Serial.print("│ WiFi        : ");
  Serial.println(WiFi.status() == WL_CONNECTED ? "Connected" : "Disconnected");
  
  // Tampilkan progress kalibrasi
  if (!ph_calibrated || !tds_calibrated || !turb_calibrated) {
    Serial.print("│ Calibration : ");
    if (!ph_calibrated) Serial.print("pH(" + String(ph_stable_count) + "/" + String(STABLE_SAMPLES) + ") ");
    if (!tds_calibrated) Serial.print("TDS(" + String(tds_stable_count) + "/" + String(STABLE_SAMPLES) + ") ");
    if (!turb_calibrated) Serial.print("TURB(" + String(turb_stable_count) + "/" + String(STABLE_SAMPLES) + ")");
    Serial.println();
  }
  
  Serial.println("└─────────────────────────────────────────┘");
  Serial.println();

  // Kirim tiap 10 detik (KIRIM MESKIPUN BELUM DIKALIBRASI)
  if (millis() - lastSend >= interval) {
    lastSend = millis();
    
    // Tampilkan warning jika belum dikalibrasi
    if (!ph_calibrated || !tds_calibrated || !turb_calibrated) {
      Serial.println("⚠ WARNING: Sending uncalibrated data!");
    }
    
    Serial.println(">>> Sending data to Firebase...");
    kirimKeFirebase(ph_stabil, tds_stabil, ntu_stabil);
    Serial.println(">>> ✓ Data sent successfully!\n");
  }

  delay(1000);
}