import pandas as pd
import numpy as np
from sklearn.preprocessing import LabelEncoder, StandardScaler
from sklearn.model_selection import train_test_split
import joblib

df = pd.read_csv('Loan_Default.csv')

# Hapus kolom yang NaN-nya berkorelasi dengan target (data leakage)
df = df.drop(columns=['ID', 'year', 'Interest_rate_spread', 'rate_of_interest', 'Upfront_charges', 'LTV', 'property_value', 'dtir1'])

print(f"Data awal: {len(df)} baris")

# Hapus semua baris yang punya NaN
df = df.dropna()
print(f"Setelah dropna: {len(df)} baris")
print(f"Distribusi sebelum dropna: {pd.read_csv('Loan_Default.csv')['Status'].value_counts().to_dict()}")
print(f"Distribusi setelah dropna: {df['Status'].value_counts().to_dict()}")

y = df.pop('Status')
X = df.copy()

# Identifikasi kolom
cat_cols = [c for c in X.columns if str(X[c].dtype) in ('object', 'string', 'str')]
num_cols = [c for c in X.columns if c not in cat_cols]
print(f"Cat cols ({len(cat_cols)}): {cat_cols}")
print(f"Num cols ({len(num_cols)}): {num_cols}")

# Label encode kolom kategorikal
encoders = {}
for col in cat_cols:
    le = LabelEncoder()
    X[col] = le.fit_transform(X[col].astype(str))
    encoders[col] = le

# Encoder usia (untuk konversi angka dari form ke kategori)
age_le = LabelEncoder()
age_le.fit(['<25','25-34','35-44','45-54','55-64','65-74','>74'])
encoders['age'] = age_le

print(f"NaN setelah encoding: {X.isnull().sum().sum()}")
print(f"Distribusi target: {y.value_counts().to_dict()}")

# Split dulu BARU scale
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.2, random_state=42, stratify=y
)

# Scale hanya kolom numerik
scaler = StandardScaler()
X_train[num_cols] = scaler.fit_transform(X_train[num_cols])
X_test[num_cols]  = scaler.transform(X_test[num_cols])

# Simpan semua artefak
joblib.dump(scaler,          'finlend_scaler.pkl')
joblib.dump(encoders,        'finlend_encoders.pkl')
joblib.dump(list(X.columns), 'finlend_columns.pkl')
joblib.dump(num_cols,        'finlend_num_cols.pkl')
joblib.dump(cat_cols,        'finlend_cat_cols.pkl')

X_train.to_csv('X_train_clean.csv', index=False)
X_test.to_csv('X_test_clean.csv',   index=False)
y_train.to_csv('y_train_clean.csv', index=False)
y_test.to_csv('y_test_clean.csv',   index=False)

print(f"Train: {len(X_train)} | Test: {len(X_test)}")
print(f"NaN di X_train: {X_train.isnull().sum().sum()}")
print("SELESAI!")
