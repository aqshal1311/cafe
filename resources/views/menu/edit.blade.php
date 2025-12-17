<x-app-layout title="Edit Menu Café">

<div class="container mt-4" style="max-width: 600px;">

    <h2 class="mb-4 fw-bold">Edit Menu: {{ $menu->nama }}</h2>

    <a href="{{ route('menu.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <div class="card shadow-sm p-4">

        <form action="{{ route('menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Menu</label>
                <input type="text" name="nama" value="{{ $menu->nama }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" value="{{ $menu->harga }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->nama }}" {{ $menu->kategori == $cat->nama ? 'selected' : '' }}>
                            {{ $cat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ $menu->deskripsi }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Menu Saat Ini</label><br>

                @if($menu->gambar)
                    <img src="{{ asset('gambar_menu/'.$menu->gambar) }}" 
                         class="rounded mb-2" style="width:150px; height:150px; object-fit:cover;">
                @else
                    <p class="text-muted">Tidak ada gambar</p>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Ganti Gambar Baru</label>
                <input type="file" name="gambar" class="form-control">
            </div>

            <button class="btn btn-warning w-100">Update Menu</button>

        </form>

    </div>
</div>

</x-app-layout>
