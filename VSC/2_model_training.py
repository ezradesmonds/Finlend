import pandas as pd
import numpy as np
from sklearn.metrics import accuracy_score, classification_report, roc_auc_score
from sklearn.neural_network import MLPClassifier
import joblib

print("==================================================")
print("  TAHAP 2: MELATIH MODEL NEURAL NETWORK (FNN)     ")
print("==================================================\n")

print("1. Memuat data bersih (training dan testing) dari folder...")
X_train = pd.read_csv('X_train_clean.csv')
X_test = pd.read_csv('X_test_clean.csv')

y_train = pd.read_csv('y_train_clean.csv').values.ravel()
y_test = pd.read_csv('y_test_clean.csv').values.ravel()

print("2. Membangun Arsitektur Feedforward Neural Network...")
# MLPClassifier adalah Feedforward Neural Network (FNN):
# 64 dan 32 neuron pada dua hidden layer, ReLU activation, Adam optimizer.
# Kelas minoritas di-oversample pada data training agar model tidak hanya
# mengejar kelas mayoritas default/non-default.
rng = np.random.default_rng(42)
classes, class_counts = np.unique(y_train, return_counts=True)
target_count = class_counts.max()
balanced_indices = []
for label, count in zip(classes, class_counts):
    indices = np.flatnonzero(y_train == label)
    balanced_indices.append(rng.choice(indices, size=target_count, replace=count < target_count))
balanced_indices = np.concatenate(balanced_indices)
rng.shuffle(balanced_indices)

X_train_balanced = X_train.iloc[balanced_indices]
y_train_balanced = y_train[balanced_indices]

nn_model = MLPClassifier(
    hidden_layer_sizes=(64, 32),
    activation='relu',
    solver='adam',
    learning_rate_init=0.001,
    batch_size=256,
    early_stopping=True,
    validation_fraction=0.1,
    n_iter_no_change=15,
    max_iter=300,
    random_state=42,
)

print("3. Proses Pelatihan AI Dimulai (Memakan waktu beberapa saat)...\n")
nn_model.fit(X_train_balanced, y_train_balanced)

print("\n4. Mengevaluasi Hasil Belajar AI pada Soal Ujian (Testing)...")
y_pred = nn_model.predict(X_test)

# Menghitung Nilai/Akurasi
accuracy = accuracy_score(y_test, y_pred)
probabilities = nn_model.predict_proba(X_test)
positive_class_index = list(nn_model.classes_).index(1)
roc_auc = roc_auc_score(y_test, probabilities[:, positive_class_index])
print("==================================================")
print(f"AKURASI NEURAL NETWORK : {accuracy * 100:.2f}%")
print(f"ROC-AUC NEURAL NETWORK  : {roc_auc:.4f}")
print("==================================================")

print("\n--- Rapor Detail Akurasi (Classification Report) ---")
print(classification_report(y_test, y_pred))

print("\n5. Menyimpan 'Otak' AI ke dalam file .pkl...")
# Menyimpan model yang sudah pintar agar tidak perlu dilatih ulang dari nol
joblib.dump(nn_model, 'finlend_nn_model.pkl')

print("Selesai! File 'finlend_nn_model.pkl' berhasil dibuat.")
