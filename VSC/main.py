

from fastapi import FastAPI, HTTPException
from pydantic import BaseModel, Field
import joblib
import pandas as pd
from sklearn.neural_network import MLPClassifier
from pathlib import Path

from fuzzy_engine import MAX_MONTHLY_INCOME_USD, calculate_fuzzy_decision

app = FastAPI(title="FinLend AI Engine")

print("Memuat model, scaler, encoders...")
BASE_DIR = Path(__file__).resolve().parent
nn_model = joblib.load(BASE_DIR / 'finlend_nn_model.pkl')
scaler = joblib.load(BASE_DIR / 'finlend_scaler.pkl')
encoders = joblib.load(BASE_DIR / 'finlend_encoders.pkl')
COL_ORDER = joblib.load(BASE_DIR / 'finlend_columns.pkl')
NUM_COLS = joblib.load(BASE_DIR / 'finlend_num_cols.pkl')
CAT_COLS = joblib.load(BASE_DIR / 'finlend_cat_cols.pkl')

if not isinstance(nn_model, MLPClassifier):
    raise RuntimeError(
        'finlend_nn_model.pkl bukan MLPClassifier. Jalankan 2_model_training.py '
        'untuk melatih ulang Feedforward Neural Network.'
    )

def map_age(age: float) -> str:
    if age < 25:   return '<25'
    elif age < 35: return '25-34'
    elif age < 45: return '35-44'
    elif age < 55: return '45-54'
    elif age < 65: return '55-64'
    elif age < 75: return '65-74'
    else:          return '>74'

class DataNasabah(BaseModel):
    features: list[str | float | int]
    gaji_bulanan: float = Field(ge=0, le=MAX_MONTHLY_INCOME_USD)

# ── Endpoint ─────────────────────────────────────────────
@app.post("/hitung-kredit")
def hitung_kelayakan_kredit(data: DataNasabah):
    
    if len(data.features) != len(COL_ORDER):
        raise HTTPException(
            status_code=422,
            detail=f'features harus berisi tepat {len(COL_ORDER)} nilai sesuai urutan model.',
        )

    # TAHAP 1: Encode input form ke format yang sama dengan training.
    row = {}
    try:
        for i, col in enumerate(COL_ORDER):
            val = data.features[i]
            if col == 'age':
                row[col] = encoders['age'].transform([map_age(float(val))])[0]
            elif col in CAT_COLS:
                row[col] = encoders[col].transform([str(val)])[0]
            else:
                row[col] = float(val)
    except (TypeError, ValueError) as exc:
        raise HTTPException(status_code=422, detail=f'Input feature tidak valid: {exc}') from exc

    input_df = pd.DataFrame([row], columns=COL_ORDER)
    input_df[NUM_COLS] = scaler.transform(input_df[NUM_COLS])
    input_scaled = input_df

    probabilities = nn_model.predict_proba(input_scaled)[0]
    default_class_index = list(nn_model.classes_).index(1)
    persentase_risiko = float(probabilities[default_class_index] * 100)

    # TAHAP 2: Fuzzy memakai monthly income pada skala USD dataset.
    hasil_limit, hasil_bunga = calculate_fuzzy_decision(
        persentase_risiko, data.gaji_bulanan
    )
    status = "DISETUJUI" if hasil_limit >= 1 and persentase_risiko < 70 else "DITOLAK"

    return {
        "tahap_1_neural_network": {
            "risiko_gagal_bayar": f"{persentase_risiko:.2f}%"
        },
        "tahap_2_fuzzy_logic": {
            "status_pengajuan": status,
            "rekomendasi_limit": round(hasil_limit, 2),
            "rekomendasi_bunga": round(hasil_bunga, 2)
        }
    }
