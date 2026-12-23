<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class IngredientController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        $categories = Ingredient::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $summary = [
            'total' => Ingredient::count(),
            'aman' => Ingredient::where('current_stock', '>', 0)
                ->whereColumn('current_stock', '>', 'min_stock')
                ->count(),
            'menipis' => Ingredient::where('current_stock', '>', 0)
                ->whereColumn('current_stock', '<=', 'min_stock')
                ->count(),
            'habis' => Ingredient::where('current_stock', '<=', 0)->count(),
        ];

        $ingredients = Ingredient::query()
            ->when($search !== '', function ($query) use ($search) {
                $escaped = addcslashes($search, '%_\\');
                $query->where(function ($subQuery) use ($escaped) {
                    $subQuery->where('name', 'like', "%{$escaped}%")
                        ->orWhere('category', 'like', "%{$escaped}%");
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($status === 'habis', fn ($query) => $query->where('current_stock', '<=', 0))
            ->when($status === 'menipis', fn ($query) => $query->where('current_stock', '>', 0)->whereColumn('current_stock', '<=', 'min_stock'))
            ->when($status === 'aman', fn ($query) => $query->where('current_stock', '>', 0)->whereColumn('current_stock', '>', 'min_stock'))
            ->orderByRaw('CASE WHEN current_stock <= 0 THEN 0 WHEN current_stock <= min_stock THEN 1 ELSE 2 END')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.ingredients.index', compact('ingredients', 'categories', 'summary', 'search', 'category', 'status'));
    }

    public function create(): View
    {
        $ingredient = new Ingredient();

        return view('admin.ingredients.form', compact('ingredient'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateIngredient($request);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('ingredients', 'public');
            $data['image'] = 'storage/'.$path;
        }

        Ingredient::create($data);

        return redirect()->route('admin.ingredients.index')->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(Ingredient $ingredient): View
    {
        return view('admin.ingredients.form', compact('ingredient'));
    }

    public function update(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $data = $this->validateIngredient($request);

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($ingredient->image);
            $path = $request->file('image')->store('ingredients', 'public');
            $data['image'] = 'storage/'.$path;
        } elseif ($request->boolean('remove_image')) {
            $this->deleteStoredImage($ingredient->image);
            $data['image'] = null;
        }

        $ingredient->update($data);

        return redirect()->route('admin.ingredients.index')->with('success', 'Data bahan baku berhasil diperbarui.');
    }

    public function destroy(Ingredient $ingredient): RedirectResponse
    {
        $this->deleteStoredImage($ingredient->image);
        $ingredient->delete();

        return redirect()->route('admin.ingredients.index')->with('success', 'Bahan baku berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateIngredient(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'current_stock' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'unit' => ['required', 'string', 'max:50'],
            'min_stock' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama bahan wajib diisi.',
            'category.required' => 'Kategori bahan wajib diisi.',
            'current_stock.required' => 'Jumlah stok saat ini wajib diisi.',
            'current_stock.numeric' => 'Stok harus berupa angka.',
            'unit.required' => 'Satuan wajib diisi.',
            'min_stock.required' => 'Batas minimum stok wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar yang diizinkan: JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    private function deleteStoredImage(?string $imagePath): void
    {
        if ($imagePath && str_starts_with($imagePath, 'storage/')) {
            Storage::disk('public')->delete(Str::after($imagePath, 'storage/'));
        }
    }
}