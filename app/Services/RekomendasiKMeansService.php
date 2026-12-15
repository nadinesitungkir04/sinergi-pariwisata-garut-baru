<?php

namespace App\Services;

use App\Models\Penginapan;
use Illuminate\Support\Collection;

class RekomendasiKMeansService
{
    public function rekomendasikan(int $anggaran, string $fasilitas): array
    {
        $path = storage_path('app/ml/model_kmeans.json');
        $model = is_file($path) ? json_decode(file_get_contents($path), true) : null;
        $valid = is_array($model) && isset($model['centers'], $model['mean'], $model['scale'], $model['labels']);

        $fasilitas = strtolower(trim($fasilitas));
        $semua = Penginapan::all();
        // Filter keras: harga dan fasilitas wajib. ML digunakan untuk urutan kedekatan.
        $cocok = $semua->filter(function ($p) use ($anggaran, $fasilitas) {
            if ((int) $p->harga_per_malam > $anggaran || (int) $p->harga_per_malam < 1) return false;
            return $fasilitas === '' || $this->punyaFasilitas((string) $p->fasilitas, $fasilitas);
        });

        if (!$valid) {
            return ['data' => $cocok->sortBy('harga_per_malam')->values(), 'modelAktif' => false,
                'pesan' => 'Model K-Means belum dilatih; hasil sementara menggunakan filter harga dan fasilitas.'];
        }
        $fitur = ['wifi', 'ac', 'kolam_renang', 'parkir', 'restoran'];
        $pilihan = [$anggaran];
        foreach ($fitur as $nama) $pilihan[] = ($nama === $fasilitas ? 1 : 0);
        $normal = $this->scale($pilihan, $model);
        $centers = $model['centers'];
        $preferCluster = $this->nearest($normal, $centers);

        $hasil = $cocok->map(function ($p) use ($model, $centers, $normal, $preferCluster) {
            $f = [(int)$p->harga_per_malam];
            foreach (['wifi','ac','kolam_renang','parkir','restoran'] as $nama) {
                $f[] = $this->punyaFasilitas((string)$p->fasilitas, $nama) ? 1 : 0;
            }
            $vector = $this->scale($f, $model);
            $cluster = $model['labels'][(string)$p->id] ?? $this->nearest($vector, $centers);
            $p->cluster_kmeans = (int)$cluster + 1;
            $p->skor_rekomendasi = $this->distance($normal, $vector)
                + ((int)$cluster === $preferCluster ? 0 : 0.25);
            return $p;
        })->sortBy('skor_rekomendasi')->values();

        return ['data' => $hasil, 'modelAktif' => true,
            'pesan' => 'Urutan menggunakan kedekatan fitur dengan preferensi dan hasil cluster K-Means.'];
    }

    private function punyaFasilitas(string $text, string $nama): bool
    {
        $patterns = [
            'wifi' => '/\bwi[\s-]?fi\b/i', 'ac' => '/\bac\b/i',
            'kolam_renang' => '/kolam\s+renang/i', 'parkir' => '/parkir/i',
            'restoran' => '/restoran/i',
        ];
        return preg_match($patterns[$nama] ?? '/(?!)_/', $text) === 1;
    }

    private function scale(array $v, array $model): array
    {
        $out = [];
        foreach ($v as $i => $value) {
            $scale = max(0.000001, (float)($model['scale'][$i] ?? 1));
            $out[] = ((float)$value - (float)($model['mean'][$i] ?? 0)) / $scale;
        }
        return $out;
    }

    private function distance(array $a, array $b): float
    {
        $sum = 0;
        foreach ($a as $i=>$v) $sum += ($v - ($b[$i] ?? 0)) ** 2;
        return sqrt($sum);
    }

    private function nearest(array $v, array $centers): int
    {
        $best = 0; $d = INF;
        foreach ($centers as $i=>$center) {
            $current = $this->distance($v, $center);
            if ($current < $d) { $d = $current; $best = $i; }
        }
        return $best;
    }
}
