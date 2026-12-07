@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <div class="card-box form-card">
        <h1>Edit Produk</h1>
        <p class="sub-text">Perbarui detail produk untuk <strong>{{ $produk->nama }}</strong>.</p>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/produk/{{ $produk->id }}" method="POST" class="form-grid">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama">Nama Produk</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $produk->nama) }}" required>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="harga">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" value="{{ old('harga', $produk->harga) }}" min="0" required>
                </div>

                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok', $produk->stok) }}" min="0" required>
                </div>
            </div>

            <div class="form-actions">
                <a href="/produk" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update Produk</button>
            </div>
        </form>
    </div>
@endsection