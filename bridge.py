# SCRIPT JEMBATAN UNIVERSAL - "SMART BRIDGE"
# ==========================================
# Fungsi: Menerima UID dari Arduino dan langsung mengirimkannya
# ke 'smart_handler.php'. Server yang akan menentukan aksinya.

import serial
import requests
import time

# --- KONFIGURASI ---
ARDUINO_PORT = "COM3" 
BAUD_RATE = 9600
API_URL = "http://localhost/sigap/smart_handler.php"

def run_smart_bridge():
    print(">>> SISTEM CERDAS SiGAP AKTIF <<<")
    print(f"Mencoba menghubungkan ke Arduino di port {ARDUINO_PORT}")
    try:
        arduino = serial.Serial(port=ARDUINO_PORT, baudrate=BAUD_RATE, timeout=2)
        print(">>> Berhasil terhubung ke Arduino!")
        time.sleep(2)
        print(">>> Siap menerima scan RFID (Kadet atau Senjata)...")
    except serial.SerialException as e:
        print(f"!!! ERROR: Tidak bisa membuka port {ARDUINO_PORT}. {e}")
        return

    while True:
        try:
            uid_data = arduino.readline().decode('utf-8').strip()
            if uid_data and ":" in uid_data:
                print(f"\n[PC] Menerima UID: {uid_data}")
                
                # Cukup kirim UID, biarkan server yang berpikir
                params = {'uid': uid_data}
                
                print(f"[PC] Mengirim UID ke server cerdas...")
                try:
                    response = requests.get(API_URL, params=params, timeout=5)
                    response.raise_for_status()
                    json_response = response.json()
                    
                    # Tampilkan pesan dari server agar operator tahu hasilnya
                    print(f"[Server] Balasan: {json_response.get('message')}")

                except Exception as e:
                    print(f"!!! ERROR saat menghubungi server: {e}")
        except KeyboardInterrupt:
            break
        except Exception as e:
            print(f"!!! Terjadi error: {e}")
            break
    
    arduino.close()
    print("\nKoneksi ditutup.")

if __name__ == '__main__':
    run_smart_bridge()