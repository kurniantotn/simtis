from flask import Flask, jsonify
from flask_cors import CORS
import serial
import threading
import time

app = Flask(__name__)
CORS(app)

# =========================================================
# KONFIGURASI TIMBANGAN
# =========================================================

SERIAL_PORT = "COM3"
BAUDRATE = 9600

# Data terakhir
data_timbangan = {
    "berat": None,
    "raw": None,
    "connected": False,
    "time": None
}

lock = threading.Lock()


# =========================================================
# PEMBACA TIMBANGAN
# =========================================================

def baca_timbangan():

    global data_timbangan

    buffer = ""

    while True:

        try:

            print(
                f"Mencoba membuka {SERIAL_PORT}..."
            )

            ser = serial.Serial(
                SERIAL_PORT,
                BAUDRATE,
                timeout=1
            )

            print(
                f"{SERIAL_PORT} berhasil terhubung."
            )

            with lock:
                data_timbangan["connected"] = True

            buffer = ""

            while True:

                raw = ser.read(100)

                if not raw:
                    continue

                # Simpan RAW untuk monitoring
                text = raw.decode(
                    errors="ignore"
                )

                # Hapus STX
                text = text.replace(
                    "\x02",
                    ""
                )

                # ETX menjadi pemisah data
                text = text.replace(
                    "\x03",
                    "\n"
                )

                buffer += text

                lines = buffer.split("\n")

                # Data terakhir belum lengkap
                buffer = lines[-1]

                for line in lines[:-1]:

                    line = line.strip()

                    # Format minimal
                    if len(line) < 10:
                        continue

                    try:

                        # Format:
                        # karakter 0 = sign
                        # karakter 1-8 = berat
                        # karakter 9 = status

                        sign = line[0]

                        value = line[1:9]

                        status = line[9]

                        berat = int(value) / 100

                        if sign == "-":
                            berat = -berat

                        print(
                            f"Data Masuk : {berat} kg"
                        )

                        with lock:

                            data_timbangan[
                                "berat"
                            ] = berat

                            data_timbangan[
                                "raw"
                            ] = line

                            data_timbangan[
                                "time"
                            ] = time.strftime(
                                "%Y-%m-%d %H:%M:%S"
                            )

                            data_timbangan[
                                "connected"
                            ] = True

                    except Exception as e:

                        print(
                            "Error parsing:",
                            e
                        )

        except Exception as e:

            print(
                f"Gagal membuka {SERIAL_PORT}:",
                e
            )

            with lock:

                data_timbangan[
                    "connected"
                ] = False

            time.sleep(3)


# =========================================================
# API BERAT
# =========================================================

@app.route("/api/berat")
def api_berat():

    with lock:

        return jsonify(
            data_timbangan.copy()
        )


# =========================================================
# API STATUS
# =========================================================

@app.route("/api/status")
def api_status():

    with lock:

        return jsonify({
            "connected":
                data_timbangan["connected"],

            "berat":
                data_timbangan["berat"],

            "time":
                data_timbangan["time"]
        })


# =========================================================
# HALAMAN UTAMA SERVICE
# =========================================================

@app.route("/")
def index():

    return """
    <h2>SIMTIS Timbangan Service</h2>
    <p>Python service aktif.</p>
    <p>
        <a href="/api/berat">
            Lihat Data Berat
        </a>
    </p>
    <p>
        <a href="/api/status">
            Lihat Status
        </a>
    </p>
    """


# =========================================================
# START
# =========================================================

if __name__ == "__main__":

    thread = threading.Thread(
        target=baca_timbangan,
        daemon=True
    )

    thread.start()

    print()
    print("========================================")
    print("       SIMTIS TIMBANGAN SERVICE")
    print("========================================")
    print(
        f"Serial : {SERIAL_PORT}"
    )
    print(
        f"Baud   : {BAUDRATE}"
    )
    print(
        "API    : http://127.0.0.1:5050"
    )
    print("========================================")
    print()

    app.run(
        host="127.0.0.1",
        port=5050,
        debug=False,
        use_reloader=False
    )