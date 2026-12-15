<?php

namespace App\Console\Commands;

use App\Models\Penginapan;
use Illuminate\Console\Command;

class ExportPenginapanML extends Command
{
    protected $signature = 'penginapan:export-ml';
    protected $description = 'Ekspor data penginapan ke CSV untuk pelatihan K-Means';

    public function handle(): int
    {
        $path = storage_path('app/ml');
        if (!is_dir($path)) mkdir($path, 0775, true);
        $file = fopen($path . '/penginapan.csv', 'w');
        fputcsv($file, ['id', 'harga_per_malam', 'fasilitas']);
        foreach (Penginapan::all(['id', 'harga_per_malam', 'fasilitas']) as $p) {
            fputcsv($file, [$p->id, $p->harga_per_malam, $p->fasilitas]);
        }
        fclose($file);
        $this->info('CSV disimpan di storage/app/ml/penginapan.csv');
        return self::SUCCESS;
    }
}
