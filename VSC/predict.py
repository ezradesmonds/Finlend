import json
import sys

from fastapi import HTTPException

from main import DataNasabah, hitung_kelayakan_kredit


def cli_main() -> None:
    if len(sys.argv) != 2:
        raise SystemExit("Usage: python predict.py '<json payload>'")

    try:
        payload = DataNasabah.model_validate_json(sys.argv[1])
        result = hitung_kelayakan_kredit(payload)
    except HTTPException as exc:
        raise SystemExit(json.dumps({"error": exc.detail})) from exc

    print(json.dumps(result))


if __name__ == "__main__":
    cli_main()

"""Retired duplicate implementation. The CLI now calls the FastAPI pipeline above.

# Terima input dari Laravel via argumen command line
data = json.loads(sys.argv[1])
features     = data['features']
gaji_bulanan = data['gaji_bulanan']

# ── Load model ──
nn_model = joblib.load('/Users/fransescoshawn/Documents/AIML PROYEK/VSC/finlend_nn_model.pkl')
scaler   = joblib.load('/Users/fransescoshawn/Documents/AIML PROYEK/VSC/finlend_scaler.pkl')

# ── Tahap 1: Neural Network ──
input_scaled = scaler.transform(np.array(features).reshape(1, -1))
probabilitas = nn_model.predict_proba(input_scaled)[0]
persentase_risiko = float(probabilitas[1] * 100)

# ── Tahap 2: Fuzzy Logic ──
risiko    = ctrl.Antecedent(np.arange(0, 101, 1), 'risiko')
pendapatan = ctrl.Antecedent(np.arange(0, 20001, 1), 'pendapatan')
limit     = ctrl.Consequent(np.arange(0, 50001, 1), 'limit')
bunga     = ctrl.Consequent(np.arange(5, 26, 1), 'bunga')

risiko['rendah'] = fuzz.trimf(risiko.universe, [0, 0, 40])
risiko['sedang'] = fuzz.trimf(risiko.universe, [20, 50, 80])
risiko['tinggi'] = fuzz.trimf(risiko.universe, [60, 100, 100])

pendapatan['rendah']   = fuzz.trimf(pendapatan.universe, [0, 0, 5000])
pendapatan['menengah'] = fuzz.trimf(pendapatan.universe, [3000, 10000, 15000])
pendapatan['tinggi']   = fuzz.trimf(pendapatan.universe, [10000, 20000, 20000])

limit['tolak']   = fuzz.trimf(limit.universe, [0, 0, 0])
limit['sedikit'] = fuzz.trimf(limit.universe, [1000, 5000, 15000])
limit['sedang']  = fuzz.trimf(limit.universe, [10000, 25000, 35000])
limit['maksimal']= fuzz.trimf(limit.universe, [30000, 50000, 50000])

bunga['rendah'] = fuzz.trimf(bunga.universe, [5, 5, 12])
bunga['sedang'] = fuzz.trimf(bunga.universe, [10, 15, 20])
bunga['tinggi'] = fuzz.trimf(bunga.universe, [18, 25, 25])

rules = [
    ctrl.Rule(risiko['tinggi'] & pendapatan['rendah'],   (limit['tolak'],   bunga['tinggi'])),
    ctrl.Rule(risiko['tinggi'] & pendapatan['menengah'], (limit['sedikit'], bunga['tinggi'])),
    ctrl.Rule(risiko['tinggi'] & pendapatan['tinggi'],   (limit['sedang'],  bunga['tinggi'])),
    ctrl.Rule(risiko['sedang'] & pendapatan['rendah'],   (limit['sedikit'], bunga['sedang'])),
    ctrl.Rule(risiko['sedang'] & pendapatan['menengah'], (limit['sedang'],  bunga['sedang'])),
    ctrl.Rule(risiko['sedang'] & pendapatan['tinggi'],   (limit['maksimal'],bunga['sedang'])),
    ctrl.Rule(risiko['rendah'] & pendapatan['rendah'],   (limit['sedang'],  bunga['rendah'])),
    ctrl.Rule(risiko['rendah'] & pendapatan['menengah'], (limit['maksimal'],bunga['rendah'])),
    ctrl.Rule(risiko['rendah'] & pendapatan['tinggi'],   (limit['maksimal'],bunga['rendah'])),
]

sim = ctrl.ControlSystemSimulation(ctrl.ControlSystem(rules))
sim.input['risiko']     = persentase_risiko
sim.input['pendapatan'] = gaji_bulanan
sim.compute()

hasil_limit = float(sim.output['limit'])
hasil_bunga = float(sim.output['bunga'])
status = "DISETUJUI" if hasil_limit >= 1000 else "DITOLAK"

# ── Output JSON ke stdout (dibaca Laravel) ──
print(json.dumps({
    "tahap_1_neural_network": {
        "risiko_gagal_bayar": f"{persentase_risiko:.2f}%"
    },
    "tahap_2_fuzzy_logic": {
        "status_pengajuan": status,
        "rekomendasi_limit": round(hasil_limit, 2),
        "rekomendasi_bunga": round(hasil_bunga, 2)
    }
}))
"""
