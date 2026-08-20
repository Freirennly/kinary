<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Umkm;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Services\ProductImportService;

class ImportProductsCommand extends Command
{
    protected $signature = 'app:import-products {file : Path to the CSV file} {--commit : Execute the database insertion}';
    protected $description = 'Import products from a CSV file (Phase 13). Supports auditing (Tahap 1) and inserting with --commit (Tahap 2).';

    public function handle(ProductImportService $service)
    {
        $filePath = $this->argument('file');
        
        if (!file_exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return \Symfony\Component\Console\Command\Command::FAILURE;
        }

        $this->info("Membaca file: {$filePath}");
        
        try {
            $result = $service->parseAndAudit($filePath);
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            return \Symfony\Component\Console\Command\Command::FAILURE;
        }

        $stats = $result['stats'];
        $preview = [];
        foreach ($result['preview'] as $row) {
            $preview[] = [$row['umkm'], $row['product'], $row['status'] === 'READY' ? "READY (Harga: {$row['price']})" : "{$row['status']}: {$row['problem']}"];
        }

        $this->table(['UMKM', 'Product', 'Status/Problem'], $preview);

        $this->info("Total data: {$stats['total']}");
        $this->info("Matched UMKM: {$stats['matched']}");
        $this->info("Unmatched UMKM: {$stats['unmatched']}");
        $this->info("Ambiguous UMKM: {$stats['ambiguous']}");
        $this->info("Invalid: {$stats['invalid']}");
        $this->info("Duplicate: {$stats['duplicate']}");
        $this->info("Ready to import: {$stats['ready']}");

        if ($this->option('commit')) {
            if (empty($result['toInsert'])) {
                $this->warn("Tidak ada data valid yang bisa di-import.");
                return \Symfony\Component\Console\Command\Command::SUCCESS;
            }

            $this->info("Memulai proses INSERT dengan transaction...");
            try {
                $inserted = $service->commitImport($result['toInsert']);
                $this->info("BERHASIL: {$inserted} produk dimasukkan ke database.");
            } catch (\Exception $e) {
                $this->error("FATAL ERROR: Transaksi dibatalkan secara penuh. Gagal insert: " . $e->getMessage());
                return \Symfony\Component\Console\Command\Command::FAILURE;
            }
        } else {
            $this->warn("\nTAHAP 1 SELESAI. Ini hanya mode Audit.");
            $this->warn("Untuk melanjutkan import nyata, panggil command ini dengan flag --commit.");
        }

        return \Symfony\Component\Console\Command\Command::SUCCESS;
    }

    // Removed generateUniqueSlug because it is now in the service
}
