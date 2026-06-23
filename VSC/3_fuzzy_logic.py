from fuzzy_engine import calculate_fuzzy_decision

print("==================================================")
print("  TAHAP 3: MEMBANGUN SISTEM PENGAMBIL KEPUTUSAN   ")
print("               (FUZZY LOGIC)                      ")
print("==================================================\n")

print("Sistem Fuzzy memakai rule base yang sama dengan FastAPI.\n")

# =====================================================================
# SIMULASI PENGUJIAN (Anggaplah ini input dari web nanti)
# =====================================================================
print("--- SIMULASI KASUS NASABAH BARU ---")
# Misalnya Neural Network tadi memprediksi risiko orang ini adalah 75%
# Dan gajinya adalah $4,500
input_risiko = 75
input_pendapatan = 4500

print(f"Input Risiko dari Neural Network : {input_risiko}%")
print(f"Input Gaji dari Nasabah          : ${input_pendapatan}")

hasil_limit, hasil_bunga = calculate_fuzzy_decision(input_risiko, input_pendapatan)

print("\n--- KEPUTUSAN SISTEM FINLEND ---")
if hasil_limit < 1000:
    print("Status Pembiayaan : DITOLAK (Risiko Terlalu Tinggi)")
else:
    print("Status Pembiayaan : DISETUJUI")
    print(f"Limit Maksimal    : ${hasil_limit:,.2f}")
    print(f"Suku Bunga        : {hasil_bunga:.2f}%")
