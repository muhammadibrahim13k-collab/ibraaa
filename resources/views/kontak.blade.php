@extends('layouts.app')

@section('title', 'Kontak Kami — Toko Kita')

@section('content')
@verbatim
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .tk-contact-wrap {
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

    .tk-contact-hero {
        border-radius: 20px;
        padding: 32px 28px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #312e81 100%);
        color: #ffffff;
        box-shadow: 0 16px 32px rgba(15, 23, 42, 0.18);
        margin-bottom: 24px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .tk-contact-badge {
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
        margin-bottom: 12px;
    }

    .tk-contact-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #34d399;
        box-shadow: 0 0 10px #34d399;
    }

    .tk-contact-hero h1 {
        margin: 0 0 8px;
        font-size: clamp(1.75rem, 3vw, 2.35rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #ffffff;
    }

    .tk-contact-hero p {
        margin: 0;
        max-width: 580px;
        color: #cbd5e1;
        font-size: 0.96rem;
        line-height: 1.6;
    }

    .tk-hero-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 13px 22px;
        border-radius: 14px;
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        color: #ffffff !important;
        font-weight: 700;
        font-size: 0.92rem;
        text-decoration: none;
        box-shadow: 0 10px 24px rgba(22, 163, 74, 0.35);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .tk-hero-cta:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 28px rgba(22, 163, 74, 0.45);
    }

    .tk-contact-layout {
        display: grid;
        grid-template-columns: 1.05fr 1.15fr;
        gap: 24px;
        align-items: start;
    }

    .tk-info-stack {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .tk-info-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 22px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        transition: transform 0.2s ease, border-color 0.2s ease;
    }

    .tk-info-card:hover {
        transform: translateY(-3px);
        border-color: #c7d2fe;
    }

    .tk-info-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
    }

    .tk-info-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.82rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #4f46e5;
    }

    .tk-copy-btn {
        padding: 5px 11px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        font-family: inherit;
        font-size: 0.76rem;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .tk-copy-btn:hover {
        background: #eef2ff;
        border-color: #818cf8;
        color: #3730a3;
    }

    .tk-copy-btn.copied {
        background: #dcfce7;
        border-color: #86efac;
        color: #166534;
    }

    .tk-info-value {
        font-size: 1.15rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
        word-break: break-word;
    }

    .tk-info-sub {
        font-size: 0.86rem;
        color: #64748b;
        margin: 0 0 14px;
        line-height: 1.5;
    }

    .tk-mini-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.85rem;
        font-weight: 700;
        color: #4f46e5;
        text-decoration: none;
    }

    .tk-mini-link:hover {
        text-decoration: underline;
    }

    .tk-form-card {
        background: #ffffff;
        border-radius: 22px;
        padding: 26px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.06);
    }

    .tk-form-card h2 {
        margin: 0 0 6px;
        font-size: 1.3rem;
        font-weight: 800;
        color: #0f172a;
    }

    .tk-form-card .tk-form-desc {
        margin: 0 0 20px;
        font-size: 0.9rem;
        color: #64748b;
        line-height: 1.55;
    }

    .tk-field {
        margin-bottom: 16px;
    }

    .tk-field label {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
    }

    .tk-input,
    .tk-select,
    .tk-textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 14px;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-family: inherit;
        font-size: 0.92rem;
        color: #0f172a;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .tk-input:focus,
    .tk-select:focus,
    .tk-textarea:focus {
        background: #ffffff;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14);
    }

    .tk-textarea {
        min-height: 112px;
        resize: vertical;
    }

    .tk-submit-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 8px;
    }

    .tk-btn-send-wa {
        padding: 12px 16px;
        border-radius: 13px;
        border: none;
        background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
        color: #ffffff;
        font-family: inherit;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(22, 163, 74, 0.28);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .tk-btn-send-wa:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 22px rgba(22, 163, 74, 0.38);
    }

    .tk-btn-send-mail {
        padding: 12px 16px;
        border-radius: 13px;
        border: 1px solid #c7d2fe;
        background: #eef2ff;
        color: #3730a3;
        font-family: inherit;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .tk-btn-send-mail:hover {
        background: #e0e7ff;
    }

    @media (max-width: 860px) {
        .tk-contact-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .tk-contact-wrap {
            padding: 18px;
            border-radius: 16px;
        }
        .tk-contact-hero,
        .tk-form-card {
            padding: 20px;
        }
        .tk-submit-row {
            grid-template-columns: 1fr;
        }
    }
</style>
@endverbatim

<div class="tk-contact-wrap">
    <section class="tk-contact-hero">
        <div>
            <div class="tk-contact-badge">
                <span class="tk-contact-dot"></span>
                PUSAT BANTUAN & PEMESANAN
            </div>
            <h1>Kontak Toko Kita</h1>
            <p>
                Punya pertanyaan soal stok produk, pesanan khusus, atau kerja sama? Hubungi kami langsung melalui kanal resmi di bawah ini.
            </p>
        </div>

        <a href="https://wa.me/6282238775247?text=Halo%20Toko%20Kita%2C%20saya%20ingin%20bertanya%20mengenai%20produk." target="_blank" rel="noopener" class="tk-hero-cta">
            Chat WhatsApp Sekarang
        </a>
    </section>

    <div class="tk-contact-layout">
        <div class="tk-info-stack">
            <div class="tk-info-card">
                <div class="tk-info-top">
                    <span class="tk-info-label">WhatsApp / Telepon</span>
                    <button type="button" class="tk-copy-btn" data-copy="082238775247">Salin Nomor</button>
                </div>
                <div class="tk-info-value">082238775247</div>
                <p class="tk-info-sub">Respon cepat untuk cek ketersediaan barang dan konfirmasi pesanan.</p>
                <a href="https://wa.me/6282238775247" target="_blank" rel="noopener" class="tk-mini-link">Buka obrolan WhatsApp →</a>
            </div>

            <div class="tk-info-card">
                <div class="tk-info-top">
                    <span class="tk-info-label">Email Resmi</span>
                    <button type="button" class="tk-copy-btn" data-copy="zairafifah@gmail.com">Salin Email</button>
                </div>
                <div class="tk-info-value">zairafifah@gmail.com</div>
                <p class="tk-info-sub">Cocok untuk pertanyaan detail, katalog permintaan khusus, atau kerja sama.</p>
                <a href="mailto:zairafifah@gmail.com" class="tk-mini-link">Kirim email langsung →</a>
            </div>

            <div class="tk-info-card">
                <div class="tk-info-top">
                    <span class="tk-info-label">Jam Operasional</span>
                </div>
                <div class="tk-info-value">Senin – Sabtu, 08.00 – 20.00 WIB</div>
                <p class="tk-info-sub" style="margin-bottom: 0;">Pesan di luar jam operasional tetap akan kami balas pada hari kerja berikutnya.</p>
            </div>
        </div>

        <div class="tk-form-card">
            <h2>Kirim Pesan Cepat</h2>
            <p class="tk-form-desc">Tulis pesanmu di bawah ini, lalu kirim otomatis lewat WhatsApp atau Email.</p>

            <form id="tkQuickContactForm">
                <div class="tk-field">
                    <label for="tkNama">Nama Kamu</label>
                    <input type="text" id="tkNama" class="tk-input" placeholder="Contoh: Rina Wijaya" required>
                </div>

                <div class="tk-field">
                    <label for="tkTopik">Keperluan</label>
                    <select id="tkTopik" class="tk-select">
                        <option value="Tanya Stok & Harga Produk">Tanya Stok & Harga Produk</option>
                        <option value="Pemesanan Produk">Pemesanan Produk</option>
                        <option value="Informasi Pengiriman">Informasi Pengiriman</option>
                        <option value="Kerja Sama / Lainnya">Kerja Sama / Lainnya</option>
                    </select>
                </div>

                <div class="tk-field">
                    <label for="tkPesan">Pesan</label>
                    <textarea id="tkPesan" class="tk-textarea" placeholder="Tuliskan nama produk atau pertanyaan yang ingin kamu sampaikan..." required></textarea>
                </div>

                <div class="tk-submit-row">
                    <button type="button" id="tkSendWaBtn" class="tk-btn-send-wa">Kirim ke WhatsApp</button>
                    <button type="button" id="tkSendMailBtn" class="tk-btn-send-mail">Kirim via Email</button>
                </div>
            </form>
        </div>
    </div>
</div>

@verbatim
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.tk-copy-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const text = this.getAttribute('data-copy');
                const original = this.textContent;

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text).catch(function () {});
                } else {
                    const temp = document.createElement('textarea');
                    temp.value = text;
                    document.body.appendChild(temp);
                    temp.select();
                    document.execCommand('copy');
                    document.body.removeChild(temp);
                }

                this.textContent = 'Tersalin!';
                this.classList.add('copied');

                const buttonRef = this;
                setTimeout(function () {
                    buttonRef.textContent = original;
                    buttonRef.classList.remove('copied');
                }, 1800);
            });
        });

        function buildMessage() {
            const nama = document.getElementById('tkNama').value.trim() || 'Customer';
            const topik = document.getElementById('tkTopik').value;
            const pesan = document.getElementById('tkPesan').value.trim() || 'Halo Toko Kita, saya ingin menanyakan informasi produk.';
            return { nama, topik, pesan };
        }

        const waBtn = document.getElementById('tkSendWaBtn');
        if (waBtn) {
            waBtn.addEventListener('click', function () {
                const { nama, topik, pesan } = buildMessage();
                const fullText = `Halo Toko Kita, saya *${nama}*.\nTopik: *${topik}*\n\n${pesan}`;
                window.open('https://wa.me/6282238775247?text=' + encodeURIComponent(fullText), '_blank', 'noopener');
            });
        }

        const mailBtn = document.getElementById('tkSendMailBtn');
        if (mailBtn) {
            mailBtn.addEventListener('click', function () {
                const { nama, topik, pesan } = buildMessage();
                const subject = encodeURIComponent(`[Toko Kita] ${topik} - ${nama}`);
                const body = encodeURIComponent(`Halo Toko Kita,\n\nNama: ${nama}\nKeperluan: ${topik}\n\nPesan:\n${pesan}`);
                window.location.href = `mailto:zairafifah@gmail.com?subject=${subject}&body=${body}`;
            });
        }
    });
</script>
@endverbatim
@endsection