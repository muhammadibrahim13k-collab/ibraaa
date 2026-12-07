@extends('layouts.app')

@section('title', 'Tentang Kami — ' . ($nama ?? 'Toko Kita'))

@section('content')
@verbatim
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .tk-about-wrap {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        border-radius: 24px;
        padding: 32px;
        background:
            radial-gradient(circle at 12% 12%, rgba(79, 70, 229, 0.14), transparent 45%),
            radial-gradient(circle at 88% 18%, rgba(236, 72, 153, 0.12), transparent 45%),
            linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%);
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.85);
    }

    .tk-about-hero {
        border-radius: 20px;
        padding: 34px 30px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #312e81 100%);
        color: #ffffff;
        box-shadow: 0 16px 32px rgba(15, 23, 42, 0.18);
        margin-bottom: 24px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .tk-about-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        color: #e0e7ff;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        margin-bottom: 14px;
    }

    .tk-about-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #34d399;
        box-shadow: 0 0 10px #34d399;
    }

    .tk-about-hero h1 {
        margin: 0 0 10px;
        font-size: clamp(1.8rem, 3.2vw, 2.5rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #ffffff;
    }

    .tk-about-hero p {
        margin: 0;
        max-width: 620px;
        color: #cbd5e1;
        font-size: 0.98rem;
        line-height: 1.65;
    }

    .tk-about-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .tk-btn-gold {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 20px;
        border-radius: 14px;
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        color: #ffffff !important;
        font-weight: 700;
        font-size: 0.92rem;
        text-decoration: none;
        box-shadow: 0 10px 22px rgba(249, 115, 22, 0.35);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .tk-btn-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 28px rgba(249, 115, 22, 0.45);
    }

    .tk-btn-ghost {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 20px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff !important;
        font-weight: 700;
        font-size: 0.92rem;
        text-decoration: none;
        border: 1px solid rgba(255, 255, 255, 0.22);
        transition: background 0.2s ease;
    }

    .tk-btn-ghost:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .tk-pillars-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }

    .tk-pillar-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 24px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }

    .tk-pillar-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 18px 34px rgba(79, 70, 229, 0.12);
        border-color: #c7d2fe;
    }

    .tk-pillar-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1rem;
        margin-bottom: 16px;
        color: #ffffff;
    }

    .tk-pillar-card:nth-child(1) .tk-pillar-icon {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
    }

    .tk-pillar-card:nth-child(2) .tk-pillar-icon {
        background: linear-gradient(135deg, #0284c7, #2563eb);
    }

    .tk-pillar-card:nth-child(3) .tk-pillar-icon {
        background: linear-gradient(135deg, #059669, #0d9488);
    }

    .tk-pillar-card h2 {
        margin: 0 0 8px;
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f172a;
    }

    .tk-pillar-card p {
        margin: 0;
        color: #64748b;
        font-size: 0.92rem;
        line-height: 1.6;
    }

    .tk-story-banner {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 26px 28px;
        border: 1px solid #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .tk-story-banner h3 {
        margin: 0 0 6px;
        font-size: 1.2rem;
        font-weight: 800;
        color: #0f172a;
    }

    .tk-story-banner p {
        margin: 0;
        color: #475569;
        font-size: 0.93rem;
        line-height: 1.6;
        max-width: 640px;
    }

    .tk-highlights {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .tk-chip {
        background: #eef2ff;
        color: #3730a3;
        border: 1px solid #c7d2fe;
        padding: 9px 15px;
        border-radius: 999px;
        font-size: 0.84rem;
        font-weight: 700;
    }

    .tk-lecturer-banner {
        margin-top: 20px;
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
        color: #ffffff;
        border-radius: 20px;
        padding: 24px 28px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        box-shadow: 0 12px 28px rgba(49, 46, 129, 0.22);
    }

    .tk-lecturer-banner h3 {
        margin: 0 0 4px;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #a5b4fc;
        font-weight: 700;
    }

    .tk-lecturer-name {
        margin: 0;
        font-size: 1.35rem;
        font-weight: 800;
        letter-spacing: 0.02em;
        color: #ffffff;
    }

    .tk-lecturer-chip {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #e0e7ff;
        padding: 9px 16px;
        border-radius: 999px;
        font-size: 0.84rem;
        font-weight: 700;
    }

    @media (max-width: 640px) {
        .tk-about-wrap {
            padding: 18px;
            border-radius: 16px;
        }
        .tk-about-hero,
        .tk-story-banner,
        .tk-lecturer-banner {
            padding: 22px 20px;
        }
    }
</style>
@endverbatim

<div class="tk-about-wrap">
    <section class="tk-about-hero">
        <div>
            <div class="tk-about-tag">
                <span class="tk-about-dot"></span>
                PROFIL & KOMITMEN LAYANAN
            </div>
            <h1>Tentang {{ $nama ?? 'Toko Kita' }}</h1>
            <p>
                {{ $nama ?? 'Toko Kita' }} hadir sebagai etalase belanja modern yang mengutamakan kenyamanan customer,
                kejelasan informasi produk, serta pengelolaan katalog yang cepat dan terstruktur.
            </p>
        </div>

        <div class="tk-about-actions">
            <a href="/produk" class="tk-btn-gold">Jelajahi Katalog</a>
            <a href="/kontak" class="tk-btn-ghost">Hubungi Kami</a>
        </div>
    </section>

    <section class="tk-pillars-grid">
        <article class="tk-pillar-card">
            <div class="tk-pillar-icon">01</div>
            <h2>Kualitas Terjaga</h2>
            <p>Setiap produk dipilih dengan cermat dan dipantau ketersediaannya secara berkala agar tetap layak dan siap dikirim ke tangan customer.</p>
        </article>

        <article class="tk-pillar-card">
            <div class="tk-pillar-icon">02</div>
            <h2>Harga Transparan</h2>
            <p>Informasi harga serta jumlah stok tampil jelas di setiap kartu katalog tanpa biaya tersembunyi, sehingga customer bisa berbelanja dengan tenang.</p>
        </article>

        <article class="tk-pillar-card">
            <div class="tk-pillar-icon">03</div>
            <h2>Mudah Dikelola</h2>
            <p>Pemilik toko dapat menambah, memperbarui, maupun menghapus data produk secara langsung dan responsif agar katalog selalu up-to-date.</p>
        </article>
    </section>

    <section class="tk-story-banner">
        <div>
            <h3>Belanja Lebih Praktis & Terpercaya</h3>
            <p>
                Mulai dari cek stok produk harian hingga pemesanan cepat melalui kontak resmi, seluruh pengalaman dirancang
                agar terlihat bersih, modern, dan ramah di segala perangkat.
            </p>
        </div>

        <div class="tk-highlights">
            <span class="tk-chip">Katalog Real-Time</span>
            <span class="tk-chip">Respon Cepat</span>
            <span class="tk-chip">Layanan Ramah</span>
        </div>
    </section>

    <section class="tk-lecturer-banner">
        <div>
            <h3>Dosen Pengampu</h3>
            <p class="tk-lecturer-name">MUHAMMAD IHSAN</p>
        </div>
        <span class="tk-lecturer-chip">Pengembangan Web Laravel · Toko Kita</span>
    </section>
</div>
@endsection