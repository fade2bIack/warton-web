<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = (string) $request->query('category_id', '');
        $status = (string) $request->query('status', '');

        $categories = Category::orderBy('name')->get();

        $menus = Menu::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $escaped = addcslashes($search, '%_\\');
                $query->where('name', 'like', "%{$escaped}%");
            })
            ->when($categoryId !== '', fn ($query) => $query->where('category_id', $categoryId))
            ->when(in_array($status, ['tersedia', 'menipis', 'habis'], true), fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.menus.index', compact('menus', 'categories', 'search', 'categoryId', 'status'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $menu = new Menu(['status' => 'tersedia']);

        return view('admin.menus.form', compact('categories', 'menu'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateMenu($request);
        $data['slug'] = $this->generateUniqueSlug($data['name']);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('menus', 'public');
            $data['image'] = 'storage/'.$path;
        }

        Menu::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.menus.form', compact('categories', 'menu'));
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $data = $this->validateMenu($request);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($data['name'] !== $menu->name) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $menu->id);
        }

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($menu->image);
            $path = $request->file('image')->store('menus', 'public');
            $data['image'] = 'storage/'.$path;
        } elseif ($request->boolean('remove_image')) {
            $this->deleteStoredImage($menu->image);
            $data['image'] = null;
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $this->deleteStoredImage($menu->image);
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateMenu(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'price' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:tersedia,menipis,habis'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'name.required' => 'Nama menu wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat.',
            'status.required' => 'Status ketersediaan wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar yang diizinkan: JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 10 MB.',
        ]);
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'menu';
        $slug = $baseSlug;
        $counter = 2;

        while (
            Menu::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function deleteStoredImage(?string $imagePath): void
    {
        if ($imagePath && str_starts_with($imagePath, 'storage/')) {
            Storage::disk('public')->delete(Str::after($imagePath, 'storage/'));
        }
    }
}