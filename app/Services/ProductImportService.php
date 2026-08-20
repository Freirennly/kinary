<?php

namespace App\Services;

use App\Models\Umkm;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProductImportService
{
    public function parseAndAudit(string $filePath)
    {
        if (!file_exists($filePath)) {
            throw new \Exception("File not found");
        }

        $file = fopen($filePath, 'r');
        $headers = fgetcsv($file);
        
        $headerMap = [];
        foreach ($headers as $index => $header) {
            $headerMap[strtolower(trim($header))] = $index;
        }

        $expectedHeaders = ['umkm_name', 'product_name'];
        $missing = array_diff($expectedHeaders, array_keys($headerMap));
        if (count($missing) > 0) {
            fclose($file);
            throw new \Exception("Format tidak valid: Harus memiliki kolom umkm_name dan product_name.");
        }

        $rows = [];
        while (($row = fgetcsv($file)) !== false) {
            if (empty(array_filter($row))) continue;
            
            $rowData = [];
            foreach ($headerMap as $key => $index) {
                $rowData[$key] = $row[$index] ?? null;
            }
            $rows[] = $rowData;
        }
        fclose($file);

        $stats = [
            'total' => count($rows),
            'matched' => 0,
            'unmatched' => 0,
            'ambiguous' => 0,
            'invalid' => 0,
            'duplicate' => 0,
            'ready' => 0,
        ];

        $preview = [];
        $toInsert = [];

        foreach ($rows as $row) {
            $umkmName = trim($row['umkm_name'] ?? '');
            $productName = trim($row['product_name'] ?? '');
            
            if (empty($productName)) {
                $stats['invalid']++;
                $preview[] = $this->buildPreviewRow($umkmName, $productName, null, 'INVALID', 'Nama produk atau nama UMKM belum diisi.', $row);
                continue;
            }
            
            if (empty($umkmName)) {
                $stats['invalid']++;
                $preview[] = $this->buildPreviewRow($umkmName, $productName, null, 'INVALID', 'Nama produk atau nama UMKM belum diisi.', $row);
                continue;
            }

            $normalizedUmkmName = strtolower(preg_replace('/\s+/', ' ', $umkmName));
            
            $umkms = Umkm::all()->filter(function ($u) use ($normalizedUmkmName, $umkmName) {
                if (trim($u->name) === $umkmName) return true;
                if (strtolower(trim($u->name)) === strtolower($umkmName)) return true;
                if (strtolower(preg_replace('/\s+/', ' ', $u->name)) === $normalizedUmkmName) return true;
                return false;
            });

            if ($umkms->count() === 0) {
                $stats['unmatched']++;
                $preview[] = $this->buildPreviewRow($umkmName, $productName, null, 'UNMATCHED', 'UMKM tidak ditemukan. Gunakan nama UMKM sesuai daftar referensi.', $row);
                continue;
            }
            
            if ($umkms->count() > 1) {
                $stats['ambiguous']++;
                $preview[] = $this->buildPreviewRow($umkmName, $productName, null, 'AMBIGUOUS', 'Nama UMKM cocok dengan lebih dari satu data. Periksa nama UMKM.', $row);
                continue;
            }

            $matchedUmkm = $umkms->first();

            $priceRaw = $row['price'] ?? '';
            $price = null;
            if (!empty(trim($priceRaw))) {
                $priceClean = preg_replace('/[^0-9]/', '', $priceRaw);
                if (is_numeric($priceClean)) {
                    $price = (int) $priceClean;
                }
            }

            $normalizedProductName = strtolower(preg_replace('/\s+/', ' ', $productName));
            
            $isDuplicate = Product::where('umkm_id', $matchedUmkm->id)
                ->get()
                ->contains(function ($p) use ($normalizedProductName) {
                    return strtolower(preg_replace('/\s+/', ' ', $p->name)) === $normalizedProductName;
                }) || collect($toInsert)->contains(function($t) use ($matchedUmkm, $normalizedProductName) {
                    return $t['umkm_id'] == $matchedUmkm->id && strtolower(preg_replace('/\s+/', ' ', $t['name'])) === $normalizedProductName;
                });

            if ($isDuplicate) {
                $stats['duplicate']++;
                $preview[] = $this->buildPreviewRow($umkmName, $productName, $price, 'DUPLICATE', 'Produk ini sudah terdaftar untuk UMKM tersebut.', $row);
                continue;
            }

            $stats['matched']++;
            $stats['ready']++;
            
            $isActive = isset($row['is_active']) ? (intval($row['is_active']) === 1 || strtolower(trim($row['is_active'])) === 'true') : true;

            $imageRaw = trim($row['image'] ?? '');
            $imageStatus = 'IMAGE_EMPTY';
            $imageProblem = '';
            
            if (!empty($imageRaw)) {
                $imageStatus = 'IMAGE_NOT_IMPORTED';
                $imageProblem = 'Gambar tidak diimport dari URL. Tambahkan gambar melalui Edit Produk.';
            }

            $toInsert[] = [
                'umkm_id' => $matchedUmkm->id,
                'name' => $productName,
                'description' => !empty(trim($row['description'] ?? '')) ? trim($row['description']) : null,
                'price' => $price,
                'image' => null, // For now image is null
                'is_active' => $isActive,
                'umkm_name_matched' => $matchedUmkm->name,
            ];
            
            $preview[] = $this->buildPreviewRow($matchedUmkm->name, $productName, $price, 'READY', $imageProblem, $row, $imageStatus);
        }

        return [
            'stats' => $stats,
            'preview' => $preview,
            'toInsert' => $toInsert
        ];
    }

    public function commitImport(array $toInsert)
    {
        DB::beginTransaction();
        try {
            foreach ($toInsert as $data) {
                $slug = $this->generateUniqueSlug($data['name'], $data['umkm_name_matched']);
                
                Product::create([
                    'umkm_id' => $data['umkm_id'],
                    'name' => $data['name'],
                    'slug' => $slug,
                    'description' => $data['description'],
                    'price' => $data['price'],
                    'image' => $data['image'],
                    'is_active' => $data['is_active'],
                ]);
            }
            DB::commit();
            return count($toInsert);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function buildPreviewRow($umkm, $product, $price, $status, $problem, $rawRow, $imageStatus = 'IMAGE_EMPTY')
    {
        return [
            'umkm' => $umkm,
            'product' => $product,
            'price' => $price,
            'status' => $status,
            'problem' => $problem,
            'image_status' => $imageStatus,
            'raw' => $rawRow
        ];
    }

    private function generateUniqueSlug($productName, $umkmName)
    {
        $baseSlug = Str::slug($productName);
        $slug = $baseSlug;

        if (!Product::where('slug', $slug)->exists()) {
            return $slug;
        }

        $slug = Str::slug($productName . '-' . $umkmName);
        if (!Product::where('slug', $slug)->exists()) {
            return $slug;
        }

        $counter = 2;
        while (Product::where('slug', $slug . '-' . $counter)->exists()) {
            $counter++;
        }

        return $slug . '-' . $counter;
    }
}
