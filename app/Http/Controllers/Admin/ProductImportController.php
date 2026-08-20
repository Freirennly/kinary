<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ProductImportService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Session;

class ProductImportController extends Controller
{
    public function index()
    {
        return view('admin.products.import.index');
    }

    public function downloadTemplate()
    {
        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=product_import_template.csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = ['umkm_name', 'product_name', 'description', 'price', 'image', 'is_active'];

        $callback = function() use($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function downloadUmkmReference()
    {
        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=referensi_umkm.csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = ['No', 'Nama UMKM', 'Pemilik', 'Kategori'];
        $umkms = \App\Models\Umkm::orderBy('name')->get();

        $callback = function() use($columns, $umkms) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            $no = 1;
            foreach ($umkms as $umkm) {
                fputcsv($file, [
                    $no++,
                    $umkm->name,
                    $umkm->owner_name ?? '-',
                    $umkm->category ?? '-'
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function upload(Request $request, ProductImportService $service)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:5120'],
        ]);

        $file = $request->file('file');
        
        $path = $file->storeAs('temp/imports', 'import_' . time() . '.' . $file->getClientOriginalExtension(), 'local');
        $fullPath = Storage::disk('local')->path($path);

        try {
            $result = $service->parseAndAudit($fullPath);
            Session::put('import_result', $result);
            Session::put('import_file_path', $fullPath);
            
            return redirect()->route('admin.products.import.preview');
        } catch (\Exception $e) {
            if (Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete($path);
            }
            return back()->withErrors(['file' => $e->getMessage()]);
        }
    }

    public function preview(Request $request)
    {
        if (!Session::has('import_result')) {
            return redirect()->route('admin.products.import.index')->withErrors(['file' => 'Sesi import berakhir atau tidak ditemukan.']);
        }

        $result = Session::get('import_result');
        
        $filter = $request->query('filter', 'all');
        $search = strtolower($request->query('search', ''));

        $preview = collect($result['preview']);
        
        if ($filter !== 'all') {
            $preview = $preview->where('status', strtoupper($filter));
        }
        
        if ($search) {
            $preview = $preview->filter(function($item) use ($search) {
                return str_contains(strtolower($item['umkm']), $search) || str_contains(strtolower($item['product']), $search);
            });
        }

        return view('admin.products.import.preview', [
            'stats' => $result['stats'],
            'preview' => $preview,
            'toInsertCount' => count($result['toInsert']),
            'filter' => $filter,
            'search' => $request->query('search', '')
        ]);
    }

    public function commit(ProductImportService $service)
    {
        if (!Session::has('import_result') || !Session::has('import_file_path')) {
            return redirect()->route('admin.products.import.index')
                ->withErrors(['file' => 'Sesi import berakhir atau tidak ditemukan.']);
        }

        $result = Session::get('import_result');
        $path = Session::get('import_file_path');

        if (empty($result['toInsert'])) {
            $this->cleanUp($path);
            return redirect()->route('admin.products.import.index')->withErrors(['file' => 'Tidak ada data READY untuk diimport.']);
        }

        try {
            $inserted = $service->commitImport($result['toInsert']);
            
            $report = [
                'total' => $result['stats']['total'],
                'inserted' => $inserted,
                'duplicate' => $result['stats']['duplicate'],
                'unmatched' => $result['stats']['unmatched'],
                'ambiguous' => $result['stats']['ambiguous'],
                'invalid' => $result['stats']['invalid'],
                'current_products' => \App\Models\Product::count()
            ];
            
            $this->cleanUp($path);
            
            return view('admin.products.import.report', compact('report'));
        } catch (\Exception $e) {
            $this->cleanUp($path);
            return redirect()->route('admin.products.import.index')->withErrors(['file' => 'Gagal import: ' . $e->getMessage()]);
        }
    }
    
    public function cancel()
    {
        if (Session::has('import_file_path')) {
            $this->cleanUp(Session::get('import_file_path'));
        }
        return redirect()->route('admin.products.index');
    }

    private function cleanUp($path)
    {
        if ($path && file_exists($path)) {
            unlink($path);
        }
        Session::forget('import_result');
        Session::forget('import_file_path');
    }
}
