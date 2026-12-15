"""Latih K-Means dari CSV ekspor Laravel. python -m pip install -r ml/requirements.txt"""
import csv
import json
import re
from pathlib import Path
import numpy as np
from sklearn.cluster import KMeans
from sklearn.preprocessing import StandardScaler
from sklearn.metrics import silhouette_score

BASE = Path(__file__).resolve().parent.parent
CSV = BASE / 'storage' / 'app' / 'ml' / 'penginapan.csv'
OUT = BASE / 'storage' / 'app' / 'ml' / 'model_kmeans.json'
FEATURES = ['wifi', 'ac', 'kolam_renang', 'parkir', 'restoran']
PATTERNS = [r'\bwi[\s-]?fi\b', r'\bac\b', r'kolam\s+renang', r'parkir', r'restoran']

def convert(row):
    harga = float(row['harga_per_malam'])
    if harga <= 0: raise ValueError('Harga harus positif')
    fasilitas = (row.get('fasilitas') or '').lower()
    flags = [int(bool(re.search(p, fasilitas, re.I))) for p in PATTERNS]
    return [harga, *flags]

def train():
    if not CSV.exists():
        raise SystemExit('Jalankan: php artisan penginapan:export-ml')
    with CSV.open(encoding='utf-8-sig', newline='') as f:
        rows = list(csv.DictReader(f))
    accepted = []
    for row in rows:
        try:
            accepted.append((str(row['id']).strip(), convert(row)))
        except (ValueError, KeyError):
            continue
    if len(accepted) < 3:
        raise SystemExit('Minimal 3 data penginapan valid untuk demonstrasi K-Means.')
    X = np.array([v for _,v in accepted], dtype=float)
    scaler = StandardScaler()
    scaled = scaler.fit_transform(X)
    unique = len(np.unique(scaled, axis=0))
    if unique < 2:
        raise SystemExit('Data terlalu seragam: perlu minimal 2 kombinasi harga/fasilitas berbeda.')
    k = min(3, unique, len(accepted)-1)
    model = KMeans(n_clusters=k, n_init=10, random_state=42)
    labels = model.fit_predict(scaled)
    score = None
    if 1 < len(set(labels)) < len(accepted):
        score = round(float(silhouette_score(scaled, labels)), 5)
    payload = {
        'algorithm': 'K-Means Clustering',
        'features': ['harga_per_malam', *FEATURES],
        'mean': scaler.mean_.tolist(),
        'scale': scaler.scale_.tolist(),
        'centers': model.cluster_centers_.tolist(),
        'labels': {id_: int(label) for (id_, _), label in zip(accepted, labels)},
        'data_count': len(accepted),
        'clusters': int(k),
        'silhouette_score': score,
        'note': 'Hasil eksperimen awal; validasi dataset dan evaluasi lebih lanjut diperlukan.'
    }
    OUT.parent.mkdir(parents=True,exist_ok=True)
    OUT.write_text(json.dumps(payload, indent=2, ensure_ascii=False), encoding='utf8')
    print(f'Selesai: {len(accepted)} data, {k} cluster; silhouette={score}. Simpan {OUT}')

if __name__ == '__main__': train()
