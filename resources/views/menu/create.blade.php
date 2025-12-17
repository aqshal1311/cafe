<x-app-layout title="Tambah Menu Café">

<div class="container mt-4" style="max-width: 600px;">
    
    <h2 class="mb-4 fw-bold">Tambah Menu Baru</h2>

    <a href="{{ route('menu.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <div class="card shadow-sm p-4">

        <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Menu</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control" required>
            </div>

            <div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="kategori" class="form-select" required>
        <option value="">-- Pilih Kategori --</option>

        @foreach($categories as $cat)
            <option value="{{ $cat->nama }}">{{ $cat->nama }}</option>
        @endforeach
    </select>
</div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Menu</label>
                <input type="file" name="gambar" class="form-control">
            </div>

            <button class="btn btn-primary w-100">Simpan Menu</button>

        </form>

    </div>
</div>

</x-app-layout>
