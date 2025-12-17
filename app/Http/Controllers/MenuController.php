<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // ======================================================
    // TAMPILKAN SEMUA MENU UNTUK ADMIN
    // ======================================================
    public function index(Request $request)
    {
        $categories = Category::all();

        if ($request->category) {
            $category = Category::find($request->category);
            if ($category) {
                $menus = Menu::where('kategori', $category->nama)->get();
            } else {
                $menus = Menu::all();
            }
        } else {
            $menus = Menu::all();
        }

        return view('menu.index', compact('menus', 'categories'));
    }

    // ======================================================
    // FORM TAMBAH MENU
    // ======================================================
    public function create()
    {
        $categories = Category::all();
        return view('menu.create', compact('categories'));
    }

    // ======================================================
    // SIMPAN MENU BARU
    // ======================================================
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'kategori' => 'required',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload gambar
        $gambarName = null;
        if ($request->hasFile('gambar')) {
            $gambarName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('gambar_menu'), $gambarName);
        }

        Menu::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambarName,
        ]);

        return redirect('/menu-cafe')->with('success', 'Menu berhasil ditambahkan!');
    }

    // ======================================================
    // FORM EDIT MENU
    // ======================================================
    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        $categories = Category::all();
        return view('menu.edit', compact('menu', 'categories'));
    }

    // ======================================================
    // UPDATE MENU
    // ======================================================
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'kategori' => 'required',
            'deskripsi' => 'nullable',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $menu = Menu::findOrFail($id);

        // Upload gambar baru jika ada
        if ($request->hasFile('gambar')) {
            $gambarName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('gambar_menu'), $gambarName);
        } else {
            $gambarName = $menu->gambar;
        }

        $menu->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambarName,
        ]);

        return redirect('/menu-cafe')->with('success', 'Menu berhasil diperbarui!');
    }

    // ======================================================
    // HAPUS MENU
    // ======================================================
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        // hapus file gambar jika ada
        if ($menu->gambar && file_exists(public_path('gambar_menu/' . $menu->gambar))) {
            unlink(public_path('gambar_menu/' . $menu->gambar));
        }

        $menu->delete();

        return redirect('/menu-cafe')->with('success', 'Menu berhasil dihapus!');
    }

    // ======================================================
    // HALAMAN PELANGGAN
    // ======================================================
    public function customerView(Request $request)
    {
        $categories = Category::all();

        if ($request->category) {
            $category = Category::find($request->category);
            if ($category) {
                $menus = Menu::where('kategori', $category->nama)->get();
            } else {
                $menus = Menu::all();
            }
        } else {
            $menus = Menu::all();
        }

        return view('customer.menu', compact('menus', 'categories'));
    }

    // ======================================================
    // DASHBOARD ADMIN
    // ======================================================
    public function adminDashboard()
    {
        $menus = Menu::all();
        return view('admin.dashboard', compact('menus'));
    }

    // ======================================================
    // TOGGLE MENU STATUS (ACTIVE/INACTIVE)
    // ======================================================
    public function toggleStatus($id)
    {
        $menu = Menu::findOrFail($id);
        
        // Add status field if it doesn't exist (we'll add this to migration later)
        $currentStatus = $menu->status ?? 'active';
        $newStatus = $currentStatus === 'active' ? 'inactive' : 'active';
        
        $menu->update(['status' => $newStatus]);
        
        $statusText = $newStatus === 'active' ? 'diaktifkan' : 'dinonaktifkan';
        return redirect('/menu-cafe')->with('success', "Menu berhasil {$statusText}!");
    }

    // ======================================================
    // DUPLICATE MENU
    // ======================================================
    public function duplicate($id)
    {
        $menu = Menu::findOrFail($id);
        
        $newMenu = $menu->replicate();
        $newMenu->nama = $menu->nama . ' (Copy)';
        $newMenu->save();
        
        return redirect('/menu-cafe')->with('success', 'Menu berhasil diduplikasi!');
    }

    // ======================================================
    // BULK DELETE
    // ======================================================
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'menu_ids' => 'required|array',
            'menu_ids.*' => 'exists:menus,id'
        ]);

        $menus = Menu::whereIn('id', $request->menu_ids)->get();
        
        // Delete images
        foreach ($menus as $menu) {
            if ($menu->gambar && file_exists(public_path('gambar_menu/' . $menu->gambar))) {
                unlink(public_path('gambar_menu/' . $menu->gambar));
            }
        }
        
        Menu::whereIn('id', $request->menu_ids)->delete();
        
        $count = count($request->menu_ids);
        return redirect('/menu-cafe')->with('success', "{$count} menu berhasil dihapus!");
    }

    // ======================================================
    // SEARCH MENU
    // ======================================================
    public function search(Request $request)
    {
        $query = $request->get('q');
        $categories = Category::all();
        
        if ($query) {
            $menus = Menu::where('nama', 'LIKE', "%{$query}%")
                        ->orWhere('deskripsi', 'LIKE', "%{$query}%")
                        ->orWhere('kategori', 'LIKE', "%{$query}%")
                        ->get();
        } else {
            $menus = Menu::all();
        }
        
        return view('menu.index', compact('menus', 'categories', 'query'));
    }

    // ======================================================
    // GET MENU DETAILS (API)
    // ======================================================
    public function getMenuDetails($id)
    {
        $menu = Menu::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'menu' => [
                'id' => $menu->id,
                'nama' => $menu->nama,
                'harga' => $menu->harga,
                'kategori' => $menu->kategori,
                'deskripsi' => $menu->deskripsi,
                'gambar' => $menu->gambar ? asset('gambar_menu/' . $menu->gambar) : null,
                'created_at' => $menu->created_at->format('d M Y H:i'),
                'updated_at' => $menu->updated_at->format('d M Y H:i'),
            ]
        ]);
    }
}
