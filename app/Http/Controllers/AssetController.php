<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssetRequest;
use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssetController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $categoryId = (int) $request->query('category', 0);
        $statusFilter = trim((string) $request->query('status', ''));
        if ($statusFilter !== '' && ! array_key_exists($statusFilter, Asset::STATUSES)) {
            $statusFilter = '';
        }

        $sortKey = (string) $request->query('sort', 'newest');
        $query = Asset::query()->with('category');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $like = '%' . $q . '%';
                $sub->where('asset_code', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('brand', 'like', $like)
                    ->orWhere('serial_number', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhere('pic_name', 'like', $like);
            });
        }

        if ($categoryId > 0) {
            $query->where('category_id', $categoryId);
        }

        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        match ($sortKey) {
            'oldest' => $query->orderBy('id'),
            'name_asc' => $query->orderBy('name'),
            'name_desc' => $query->orderByDesc('name'),
            'value_desc' => $query->orderByRaw('(quantity * unit_price) DESC'),
            'value_asc' => $query->orderByRaw('(quantity * unit_price) ASC'),
            'code_asc' => $query->orderBy('asset_code'),
            default => $query->orderByDesc('id'),
        };

        $assets = $query->paginate(10)->withQueryString();

        $stats = Asset::query()
            ->selectRaw("
                COUNT(*) AS total_items,
                COALESCE(SUM(quantity), 0) AS total_units,
                COALESCE(SUM(quantity * unit_price), 0) AS total_value,
                COALESCE(SUM(CASE WHEN status = 'aktif' THEN 1 ELSE 0 END), 0) AS total_aktif,
                COALESCE(SUM(CASE WHEN status = 'maintenance' THEN 1 ELSE 0 END), 0) AS total_maintenance,
                COALESCE(SUM(CASE WHEN status = 'rusak' THEN 1 ELSE 0 END), 0) AS total_rusak
            ")
            ->first();

        $categories = Category::query()->orderBy('name')->get();

        return view('assets.index', [
            'assets' => $assets,
            'stats' => $stats,
            'categories' => $categories,
            'statuses' => Asset::STATUSES,
            'q' => $q,
            'categoryId' => $categoryId,
            'statusFilter' => $statusFilter,
            'sortKey' => $sortKey,
            'hasFilter' => ($q !== '' || $categoryId > 0 || $statusFilter !== ''),
        ]);
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $suggestedCodes = [];
        foreach ($categories as $cat) {
            $suggestedCodes[$cat->id] = Asset::suggestCode($cat->code);
        }

        $firstCat = $categories->first();

        return view('assets.create', [
            'categories' => $categories,
            'statuses' => Asset::STATUSES,
            'defaultCode' => $firstCat ? $suggestedCodes[$firstCat->id] : 'AST-001',
            'suggestedCodes' => $suggestedCodes,
        ]);
    }

    public function store(AssetRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['brand'] = (string) ($data['brand'] ?? '');
        $data['serial_number'] = (string) ($data['serial_number'] ?? '');
        $data['location'] = (string) ($data['location'] ?? '');
        $data['pic_name'] = (string) ($data['pic_name'] ?? '');
        $data['notes'] = (string) ($data['notes'] ?? '');

        $asset = Asset::create($data);

        ActivityLog::record(
            'CREATE',
            'asset',
            $asset->id,
            $asset->asset_code . ' — ' . $asset->name,
            'Menambahkan ' . $asset->quantity . ' unit (' . $asset->formatted_unit_price . '/unit) via Laravel'
        );

        return redirect()
            ->route('assets.show', $asset)
            ->with('success', 'Aset "' . $asset->name . '" (' . $asset->asset_code . ') berhasil ditambahkan.');
    }

    public function show(Asset $asset): View
    {
        $asset->load('category');
        $logs = $asset->activityLogs()->limit(10)->get();

        return view('assets.show', [
            'asset' => $asset,
            'logs' => $logs,
        ]);
    }

    public function edit(Asset $asset): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('assets.edit', [
            'asset' => $asset,
            'categories' => $categories,
            'statuses' => Asset::STATUSES,
        ]);
    }

    public function update(AssetRequest $request, Asset $asset): RedirectResponse
    {
        $oldStatus = $asset->status;
        $oldQty = (int) $asset->quantity;
        $oldPrice = (float) $asset->unit_price;
        $oldLocation = $asset->location;

        $data = $request->validated();
        $data['brand'] = (string) ($data['brand'] ?? '');
        $data['serial_number'] = (string) ($data['serial_number'] ?? '');
        $data['location'] = (string) ($data['location'] ?? '');
        $data['pic_name'] = (string) ($data['pic_name'] ?? '');
        $data['notes'] = (string) ($data['notes'] ?? '');

        $asset->update($data);

        $changes = [];
        if ($oldStatus !== $asset->status) {
            $changes[] = 'status: ' . $oldStatus . ' -> ' . $asset->status;
        }
        if ($oldQty !== (int) $asset->quantity) {
            $changes[] = 'qty: ' . $oldQty . ' -> ' . $asset->quantity;
        }
        if ($oldPrice !== (float) $asset->unit_price) {
            $changes[] = 'harga diperbarui';
        }
        if ($oldLocation !== $asset->location) {
            $changes[] = 'lokasi diperbarui';
        }
        $detail = count($changes) > 0 ? implode(', ', $changes) : 'Informasi aset diperbarui';

        ActivityLog::record(
            'UPDATE',
            'asset',
            $asset->id,
            $asset->asset_code . ' — ' . $asset->name,
            $detail . ' via Laravel'
        );

        return redirect()
            ->route('assets.show', $asset)
            ->with('success', 'Perubahan aset "' . $asset->name . '" berhasil disimpan.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        $label = $asset->asset_code . ' — ' . $asset->name;
        $name = $asset->name;
        $code = $asset->asset_code;
        $id = $asset->id;

        $asset->delete();

        ActivityLog::record('DELETE', 'asset', $id, $label, 'Menghapus aset dari inventaris via Laravel');

        return redirect()
            ->route('assets.index')
            ->with('success', 'Aset "' . $name . '" (' . $code . ') berhasil dihapus.');
    }

    public function export(Request $request): StreamedResponse
    {
        $q = trim((string) $request->query('q', ''));
        $categoryId = (int) $request->query('category', 0);
        $statusFilter = trim((string) $request->query('status', ''));

        $query = Asset::query()->with('category')->orderBy('id');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $like = '%' . $q . '%';
                $sub->where('asset_code', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('brand', 'like', $like)
                    ->orWhere('serial_number', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhere('pic_name', 'like', $like);
            });
        }
        if ($categoryId > 0) {
            $query->where('category_id', $categoryId);
        }
        if ($statusFilter !== '' && array_key_exists($statusFilter, Asset::STATUSES)) {
            $query->where('status', $statusFilter);
        }

        $rows = $query->get();

        ActivityLog::record(
            'EXPORT',
            'asset',
            null,
            'Export CSV',
            'Mengunduh ' . $rows->count() . ' baris data aset ke CSV via Laravel'
        );

        $filename = 'panelvault-laravel-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Kode Aset', 'Nama Aset', 'Kategori', 'Merek', 'Nomor Seri',
                'Lokasi', 'PIC', 'Jumlah Unit', 'Harga Satuan', 'Total Nilai',
                'Tanggal Beli', 'Status', 'Catatan',
            ]);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->asset_code,
                    $row->name,
                    $row->category->name ?? '-',
                    $row->brand,
                    $row->serial_number,
                    $row->location,
                    $row->pic_name,
                    $row->quantity,
                    (float) $row->unit_price,
                    $row->total_value,
                    $row->purchase_date ? $row->purchase_date->format('Y-m-d') : '',
                    $row->status,
                    (string) $row->notes,
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=utf-8',
        ]);
    }
}
