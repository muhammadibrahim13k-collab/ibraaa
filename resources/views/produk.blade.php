@extends('layouts.app')

@section('title', 'Katalog Produk — Toko Kita')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .tk-catalog-wrapper {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        position: relative;
        border-radius: 24px;
        padding: 32px;
        background:
            radial-gradient(circle at 10% 10%, rgba(99, 102, 241, 0.14), transparent 45%),
            radial-gradient(circle at 90% 15%, rgba(236, 72, 153, 0.12), transparent 45%),
            linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%);
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.8);
        overflow: hidden;
    }

    .tk-hero {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 28px;
        border-radius: 20px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #312e81 100%);
        color: #ffffff;
        box-shadow: 0 16px 32px rgba(15, 23, 42, 0.18);
        margin-bottom: 24px;
    }

    .tk-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.04em;
        color: #e0e7ff;
        margin-bottom: 12px;
    }

    .tk-hero-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #34d399;
        box-shadow: 0 0 10px #34d399;
    }

    .tk-hero h1 {
        margin: 0 0 8px;
        font-size: clamp(1.75rem, 3vw, 2.4rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #ffffff;
    }

    .tk-hero p {
        margin: 0;
        color: #cbd5e1;
        font-size: 0.98rem;
        max-width: 540px;
        line-height: 1.55;
    }

    .tk-btn-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 13px 22px;
        border-radius: 14px;
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        color: #ffffff !important;
        font-weight: 700;
        font-size: 0.95rem;
        text-decoration: none;
        box-shadow: 0 10px 24px rgba(249, 115, 22, 0.35);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .tk-btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 28px rgba(249, 115, 22, 0.45);
    }

    .tk-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 24px;
        background: rgba(255, 255, 255, 0.82);
        backdrop-filter: blur(12px);
        padding: 14px 18px;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
    }

    .tk-search-box {
        position: relative;
        flex: 1 1 260px;
        max-width: 420px;
    }

    .tk-search-input {
        width: 100%;
        box-sizing: border-box;
        padding: 10px 16px 10px 40px;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-family: inherit;
        font-size: 0.92rem;
        color: #0f172a;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .tk-search-input:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    .tk-search-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 15px;
        pointer-events: none;
    }

    .tk-stats {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        font-size: 0.86rem;
        color: #475569;
        font-weight: 600;
    }

    .tk-stat-pill {
        background: #f1f5f9;
        padding: 7px 14px;
        border-radius: 999px;
        color: #1e293b;
    }

    .tk-alert-success {
        padding: 14px 18px;
        border-radius: 14px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        font-weight: 600;
        margin-bottom: 22px;
    }

    .tk-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(275px, 1fr));
        gap: 22px;
    }

    .tk-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .tk-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 36px rgba(79, 70, 229, 0.14);
        border-color: #c7d2fe;
    }

    .tk-card-banner {
        height: 112px;
        padding: 16px 18px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        position: relative;
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 60%, #db2777 100%);
    }

    .tk-card:nth-child(3n+2) .tk-card-banner {
        background: linear-gradient(135deg, #0284c7 0%, #2563eb 60%, #4f46e5 100%);
    }

    .tk-card:nth-child(3n) .tk-card-banner {
        background: linear-gradient(135deg, #059669 0%, #0d9488 60%, #0284c7 100%);
    }

    .tk-num-tag {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(6px);
        color: #ffffff;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
    }

    .tk-stock-badge {
        font-size: 0.76rem;
        font-weight: 700;
        padding: 5px 11px;
        border-radius: 999px;
        background: #dcfce7;
        color: #166534;
    }

    .tk-stock-badge.low {
        background: #fef3c7;
        color: #92400e;
    }

    .tk-stock-badge.out {
        background: #fee2e2;
        color: #991b1b;
    }

    .tk-card-body {
        padding: 20px;
        flex: 1;
    }

    .tk-product-title {
        margin: 0 0 8px;
        font-size: 1.18rem;
        font-weight: 800;
        color: #0f172a;
    }

    .tk-product-desc {
        margin: 0 0 18px;
        font-size: 0.9rem;
        color: #64748b;
        line-height: 1.55;
        min-height: 42px;
    }

    .tk-price-box {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        padding-top: 12px;
        border-top: 1px dashed #e2e8f0;
    }

    .tk-price-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94a3b8;
        font-weight: 700;
    }

    .tk-price-value {
        font-size: 1.25rem;
        font-weight: 800;
        color: #4f46e5;
    }

    .tk-card-footer {
        padding: 14px 20px 18px;
        background: #f8fafc;
        border-top: 1px solid #f1f5f9;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .tk-btn-wa {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        box-sizing: border-box;
        padding: 10px 14px;
        border-radius: 12px;
        background: #16a34a;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 0.88rem;
        text-decoration: none;
        transition: background 0.2s ease, transform 0.15s ease;
    }

    .tk-btn-wa:hover {
        background: #15803d;
        transform: translateY(-1px);
    }

    .tk-admin-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .tk-btn-edit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border-radius: 10px;
        background: #fef3c7;
        color: #92400e !important;
        font-weight: 700;
        font-size: 0.83rem;
        text-decoration: none;
        border: 1px solid #fde68a;
        transition: background 0.2s ease;
    }

    .tk-btn-edit:hover {
        background: #fde68a;
    }

    .tk-delete-form {
        margin: 0;
        display: flex;
    }

    .tk-btn-delete {
        width: 100%;
        padding: 8px 12px;
        border-radius: 10px;
        background: #fee2e2;
        color: #991b1b;
        font-family: inherit;
        font-weight: 700;
        font-size: 0.83rem;
        border: 1px solid #fecaca;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .tk-btn-delete:hover {
        background: #fecaca;
    }

    .tk-empty-state {
        text-align: center;
        padding: 56px 24px;
        background: #ffffff;
        border-radius: 20px;
        border: 1px dashed #cbd5e1;
    }

    .tk-empty-state h3 {
        margin: 0 0 8px;
        font-size: 1.25rem;
        color: #0f172a;
    }

    .tk-empty-state p {
        margin: 0 0 20px;
        color: #64748b;
    }

    @media (max-width: 640px) {
        .tk-catalog-wrapper {
            padding: 18px;
            border-radius: 16px;
        }
        .tk-hero {
            padding: 20px;
        }
    }
</style>

<div class="tk-catalog-wrapper">
    <div class="tk-hero">
        <div>
            <div class="tk-hero-badge">
                <span class="tk-hero-dot"></span>
                KOLEKSI PILIHAN TERBARU
            </div>
            <h1>Katalog Produk Toko Kita</h1>
            <p>Temukan produk berkualitas dengan harga terbaik untuk kebutuhan harian, gaya kasual, hingga aktivitas produktifmu.</p>
        </div>
        <a href="/produk/create" class="tk-btn-add">+ Tambah Produk</a>
    </div>

    @if (session('success'))
        <div class="tk-alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="tk-toolbar">
        <div class="tk-search-box">
            <span class="tk-search-icon">🔍</span>
            <input type="text" id="tkSearchInput" class="tk-search-input" placeholder="Cari nama atau deskripsi produk...">
        </div>
        <div class="tk-stats">
            <span class="tk-stat-pill">Total Produk: <strong id="tkVisibleCount">{{ $produks->count() }}</strong></span>
            <span class="tk-stat-pill">Total Stok: <strong>{{ $produks->sum('stok') }} unit</strong></span>
        </div>
    </div>

    @if ($produks->isEmpty())
        <div class="tk-empty-state">
            <h3>Belum Ada Produk di Katalog</h3>
            <p>Mulai tambahkan produk pertama agar customer dapat melihat koleksi terbaik toko kamu.</p>
            <a href="/produk/create" class="tk-btn-add">+ Tambah Produk Pertama</a>
        </div>
    @else
        <div class="tk-grid" id="tkProductGrid">
            @foreach ($produks as $index => $p)
                @php
                    $stok = (int) $p->stok;
                    $harga = (int) $p->harga;
                    $waText = urlencode("Halo Toko Kita, saya tertarik dengan produk *{$p->nama}* (Rp " . number_format($harga, 0, ',', '.') . "). Apakah stok masih tersedia?");
                @endphp
                <article class="tk-card" data-search="{{ strtolower($p->nama . ' ' . ($p->deskripsi ?? '')) }}">
                    <div>
                        <div class="tk-card-banner">
                            <span class="tk-num-tag">#{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            @if ($stok <= 0)
                                <span class="tk-stock-badge out">Habis</span>
                            @elseif ($stok <= 10)
                                <span class="tk-stock-badge low">Stok Menipis ({{ $stok }})</span>
                            @else
                                <span class="tk-stock-badge">Tersedia · {{ $stok }} unit</span>
                            @endif
                        </div>

                        <div class="tk-card-body">
                            <h2 class="tk-product-title">{{ $p->nama }}</h2>
                            <p class="tk-product-desc">{{ $p->deskripsi ?: 'Produk pilihan berkualitas dari Toko Kita.' }}</p>
                            <div class="tk-price-box">
                                <span class="tk-price-label">Harga</span>
                                <span class="tk-price-value">Rp {{ number_format($harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="tk-card-footer">
                        <a href="https://wa.me/6282238775247?text={{ $waText }}" target="_blank" rel="noopener" class="tk-btn-wa">
                            Pesan via WhatsApp
                        </a>
                        <div class="tk-admin-actions">
                            <a href="/produk/{{ $p->id }}/edit" class="tk-btn-edit">Edit</a>
                            <form action="/produk/{{ $p->id }}" method="POST" class="tk-delete-form" onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($p->nama) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="tk-btn-delete">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="tk-empty-state" id="tkNoMatch" style="display: none; margin-top: 20px;">
            <h3>Produk Tidak Ditemukan</h3>
            <p>Coba gunakan kata kunci pencarian yang berbeda.</p>
        </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('tkSearchInput');
        const cards = document.querySelectorAll('#tkProductGrid .tk-card');
        const countEl = document.getElementById('tkVisibleCount');
        const noMatchEl = document.getElementById('tkNoMatch');

        if (!searchInput || !cards.length) return;

        searchInput.addEventListener('input', function () {
            const query = this.value.trim().toLowerCase();
            let visible = 0;

            cards.forEach(function (card) {
                const hay = card.getAttribute('data-search') || '';
                const match = hay.includes(query);
                card.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            if (countEl) countEl.textContent = visible;
            if (noMatchEl) noMatchEl.style.display = visible === 0 ? '' : 'none';
        });
    });
</script>
@endsection