from flask import Flask, jsonify
from flask_cors import CORS
import threading
import time
import random

app = Flask(__name__)
CORS(app)

# =========================================================
# DATA SIMULASI
# =========================================================

data_timbangan = {
    "berat": 10000,
    "raw": "SIMULASI",
    "time": None,
    "connected": True
}

lock = threading.Lock()


# =========================================================
# SIMULATOR TIMBANGAN
# =========================================================

def simulator():

    global data_timbangan

    berat = 10000

    while True:

        # Simulasi perubahan berat kecil
        perubahan = random.choice([
            -100,
            -50,
            0,
            0,
            50,
            100
        ])

        berat += perubahan

        # Batas simulasi
        if berat < 5000:
            berat = 5000

        if berat > 30000:
            berat = 30000

        with lock:

            data_timbangan["berat"] = berat

            data_timbangan["raw"] = (
                f"{berat:08d} kg"
            )

            data_timbangan["time"] = (
                time.strftime(
                    "%Y-%m-%d %H:%M:%S"
                )
            )

            data_timbangan["connected"] = True

        print(
            f"Berat simulasi: {berat:,} Kg"
        )

        time.sleep(1)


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

    return jsonify({
        "status": True,
        "connected": True,
        "mode": "SIMULATOR"
    })


# =========================================================
# START
# =========================================================

if __name__ == "__main__":

    thread = threading.Thread(
        target=simulator,
        daemon=True
    )

    thread.start()

    print()
    print("======================================")
    print("       SIMTIS TIMBANGAN SIMULATOR")
    print("======================================")
    print()
    print(
        "API : http://127.0.0.1:5050"
    )
    print()
    print(
        "Tekan CTRL+C untuk menghentikan."
    )
    print("======================================")
    print()

    app.run(
        host="127.0.0.1",
        port=5050,
        debug=False,
        use_reloader=False
    )