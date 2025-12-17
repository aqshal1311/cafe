<x-app-layout title="Dashboard Admin — Daftar Menu">

<div class="container mt-5">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Dashboard Admin — Daftar Menu</h2>
        <a href="{{ route('menu.create') }}" class="btn btn-primary btn-lg">
            + Tambah Menu
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($menus->count() == 0)
        <div class="text-center text-muted mt-5 fs-4">
            Belum ada menu yang ditambahkan.
        </div>

    @else

    {{-- TABEL DAFTAR MENU --}}
    <div class="card shadow-lg p-4"
         style="background: rgba(255,255,255,0.85); border-radius: 15px;">

        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th width="120">Gambar</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($menus as $menu)
                <tr>

                    {{-- GAMBAR --}}
                    <td>
                        @if($menu->gambar)
                            <img src="{{ asset('gambar_menu/'.$menu->gambar) }}"
                                 style="width: 100px; height: 70px; object-fit:cover; border-radius:6px;">
                        @else
                            <span class="text-muted">Tidak ada gambar</span>
                        @endif
                    </td>

                    {{-- NAMA --}}
                    <td class="fw-bold">{{ $menu->nama }}</td>

                    {{-- KATEGORI --}}
                    <td>{{ $menu->category->nama ?? '-' }}</td>

                    {{-- HARGA --}}
                    <td>Rp {{ number_format($menu->harga) }}</td>

                    {{-- TOMBOL AKSI --}}
                    <td>
                        <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('menu.destroy', $menu->id) }}" 
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus menu ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>

    </div>
    @endif

</div>

</x-app-layout>
