<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->withCount('assets')
            ->withSum('assets as unit_total', 'quantity')
            ->orderBy('name')
            ->get();

        $editing = null;
        if ($request->filled('edit')) {
            $editing = Category::find((int) $request->query('edit'));
        }

        return view('categories.index', [
            'categories' => $categories,
            'editing' => $editing,
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['description'] = (string) ($data['description'] ?? '');

        $category = Category::create($data);

        ActivityLog::record(
            'CREATE',
            'category',
            $category->id,
            $category->code . ' — ' . $category->name,
            'Menambahkan kategori aset via Laravel'
        );

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori "' . $category->name . '" berhasil ditambahkan.');
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        $data['description'] = (string) ($data['description'] ?? '');

        $category->update($data);

        ActivityLog::record(
            'UPDATE',
            'category',
            $category->id,
            $category->code . ' — ' . $category->name,
            'Memperbarui kategori aset via Laravel'
        );

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori "' . $category->name . '" berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $count = $category->assets()->count();
        if ($count > 0) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Kategori "' . $category->name . '" tidak dapat dihapus karena masih dipakai oleh ' . $count . ' aset.');
        }

        $label = $category->code . ' — ' . $category->name;
        $name = $category->name;
        $id = $category->id;

        $category->delete();

        ActivityLog::record('DELETE', 'category', $id, $label, 'Menghapus kategori aset via Laravel');

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori "' . $name . '" berhasil dihapus.');
    }
}
