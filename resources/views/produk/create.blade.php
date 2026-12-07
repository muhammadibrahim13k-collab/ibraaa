@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
    <div class="card-box form-card">
        <h1>Tambah Produk Baru</h1>
        <p class="sub-text">Lengkapi informasi produk untuk ditambahkan ke katalog Toko Kita.</p>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/produk" method="POST" class="form-grid">
            @csrf

            <div class="form-group">
                <label for="nama">Nama Produk</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Hoodie Polos" required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Tuliskan detail singkat produk...">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="harga">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" value="{{ old('harga', 0) }}" min="0" required>
                </div>

                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok', 0) }}" min="0" required>
                </div>
            </div>

            <div class="form-actions">
                <a href="/produk" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Produk</button>
            </div>
        </form>
    </div>
@endsection