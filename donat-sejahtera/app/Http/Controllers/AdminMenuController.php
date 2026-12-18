<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminMenuController extends Controller
{
    /**
     * Halaman Admin: Kelola Menu (CRUD + upload foto + edit harga) & Data Transaksi.
     */
    public function index(Request $request): View
    {
        $menus = Menu::orderBy('category')->orderBy('name')->get();
        $orders = Order::with('items')
            ->orderByRaw('COALESCE(sold_at, created_at) DESC')
            ->orderByDesc('id')
            ->get();

        $activeTab = $request->query('tab') === 'transaksi' ? 'transaksi' : 'menu';

        return view('admin', [
            'menus' => $menus,
            'orders' => $orders,
            'activeTab' => $activeTab,
        ]);
    }

    /**
     * Tambah menu baru beserta upload foto ke public/assets/images/menu/.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(['doughnut', 'drink'])],
            'price' => ['required', 'string', 'max:30'],
            'desc' => ['required', 'string', 'max:500'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'name.required' => 'Nama menu wajib diisi.',
            'price.required' => 'Harga menu wajib diisi.',
            'desc.required' => 'Deskripsi menu wajib diisi.',
            'photo.required' => 'Foto menu wajib di-upload.',
            'photo.image' => 'File yang di-upload harus berupa gambar.',
        ]);

        $imgPath = $this->storeMenuPhoto($request->file('photo'), $validated['category'], $validated['name']);

        Menu::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => Menu::normalizePriceLabel($validated['price']),
            'desc' => $validated['desc'],
            'img' => $imgPath,
        ]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'menu'])
            ->with('success', "Menu {$validated['name']} berhasil ditambahkan.");
    }

    /**
     * Edit detail menu lengkap (termasuk ganti foto jika di-upload).
     */
    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(['doughnut', 'drink'])],
            'price' => ['required', 'string', 'max:30'],
            'desc' => ['required', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'name.required' => 'Nama menu wajib diisi.',
            'price.required' => 'Harga menu wajib diisi.',
            'desc.required' => 'Deskripsi menu wajib diisi.',
            'photo.image' => 'File yang di-upload harus berupa gambar.',
        ]);

        $imgPath = $menu->img;
        if ($request->hasFile('photo')) {
            $oldImg = $menu->img;
            $imgPath = $this->storeMenuPhoto($request->file('photo'), $validated['category'], $validated['name']);
            $this->deleteUnusedMenuPhoto($oldImg, $menu->id);
        }

        $menu->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => Menu::normalizePriceLabel($validated['price']),
            'desc' => $validated['desc'],
            'img' => $imgPath,
        ]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'menu'])
            ->with('success', "Menu {$menu->name} berhasil diperbarui.");
    }

    /**
     * Edit cepat harga menu langsung dari tabel admin.
     */
    public function updatePrice(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'price' => ['required', 'string', 'max:30'],
        ], [
            'price.required' => 'Harga tidak boleh kosong.',
        ]);

        $menu->update([
            'price' => Menu::normalizePriceLabel($validated['price']),
        ]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'menu'])
            ->with('success', "Harga {$menu->name} diubah menjadi {$menu->price}.");
    }

    /**
     * Hapus menu dari database.
     */
    public function destroy(Menu $menu): RedirectResponse
    {
        $name = $menu->name;
        $oldImg = $menu->img;
        $menuId = $menu->id;

        $menu->delete();
        $this->deleteUnusedMenuPhoto($oldImg, $menuId);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'menu'])
            ->with('success', "Menu {$name} berhasil dihapus.");
    }

    private function storeMenuPhoto(UploadedFile $file, string $category, string $menuName): string
    {
        $folder = $category === 'drink' ? 'minuman' : 'donat';
        $relativeDir = "menu/{$folder}";
        $targetDir = public_path("assets/images/{$relativeDir}");

        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $slug = Str::slug($menuName, '_') ?: 'menu';
        $filename = "{$slug}_" . now()->format('YmdHis') . '_' . strtolower(Str::random(4)) . ".{$ext}";

        $file->move($targetDir, $filename);

        return "{$relativeDir}/{$filename}";
    }

    private function deleteUnusedMenuPhoto(?string $relativeImgPath, int $excludingMenuId): void
    {
        if (! $relativeImgPath) {
            return;
        }

        $stillReferenced = Menu::where('img', $relativeImgPath)
            ->where('id', '!=', $excludingMenuId)
            ->exists();

        if ($stillReferenced) {
            return;
        }

        $fullPath = public_path('assets/images/' . ltrim($relativeImgPath, '/'));
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
