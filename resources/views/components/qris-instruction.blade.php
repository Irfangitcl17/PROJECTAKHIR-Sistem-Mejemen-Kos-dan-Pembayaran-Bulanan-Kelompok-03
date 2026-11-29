@props([
    'id' => 'qrisInstructionBox',
    'title' => 'Instruksi Pembayaran QRIS KosHaven',
    'subtitle' => 'Scan QRIS resmi KosHaven menggunakan aplikasi mobile banking atau e-wallet Anda.',
    'hidden' => true,
])

@once
    <style>
        .kh-qris-box {
            border-radius: 14px;
            border: 1px solid rgba(198, 164, 119, 0.28);
            background: linear-gradient(180deg, rgba(198, 164, 119, 0.08), rgba(25, 29, 34, 0.72));
            padding: 14px;
            margin-top: 10px;
            margin-bottom: 12px;
        }
        .kh-qris-box[hidden] {
            display: none !important;
        }
        .kh-qris-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }
        .kh-qris-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 14.5px;
            font-weight: 700;
            color: #C6A477;
            margin: 0 0 3px;
        }
        .kh-qris-sub {
            font-size: 11.5px;
            color: rgba(213, 218, 223, 0.78);
            margin: 0;
            line-height: 1.45;
        }
        .kh-qris-badge {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 8px;
            border-radius: 999px;
            border: 1px solid rgba(198, 164, 119, 0.35);
            background: rgba(198, 164, 119, 0.14);
            color: #E5C99F;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.03em;
        }
        .kh-qris-body {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
        }
        .kh-qris-preview {
            position: relative;
            width: 132px;
            height: 162px;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: #191D22;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .kh-qris-skeleton {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(255,255,255,0.04) 25%, rgba(198,164,119,0.16) 50%, rgba(255,255,255,0.04) 75%);
            background-size: 200% 100%;
            animation: khQrisShimmer 1.35s infinite linear;
        }
        @keyframes khQrisShimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        .kh-qris-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            cursor: zoom-in;
        }
        .kh-qris-img[hidden],
        .kh-qris-skeleton[hidden],
        .kh-qris-error[hidden] {
            display: none !important;
        }
        .kh-qris-error {
            padding: 10px;
            text-align: center;
            font-size: 11px;
            color: #FCA5A5;
            line-height: 1.4;
        }
        .kh-qris-info {
            flex: 1 1 180px;
            min-width: 0;
        }
        .kh-qris-steps {
            margin: 0 0 12px;
            padding-left: 16px;
            font-size: 11.5px;
            color: rgba(213, 218, 223, 0.85);
            line-height: 1.55;
        }
        .kh-qris-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .kh-qris-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 9px;
            border: 1px solid rgba(198, 164, 119, 0.35);
            background: rgba(198, 164, 119, 0.14);
            color: #F3E5CE;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.18s ease, border-color 0.18s ease, opacity 0.18s ease;
        }
        .kh-qris-btn:hover:not(:disabled) {
            background: rgba(198, 164, 119, 0.24);
            border-color: rgba(198, 164, 119, 0.6);
        }
        .kh-qris-btn:disabled {
            opacity: 0.48;
            cursor: not-allowed;
        }
        .kh-qris-btn--solid {
            background: #C6A477;
            border-color: #C6A477;
            color: #191D22;
        }
        .kh-qris-btn--solid:hover:not(:disabled) {
            background: #D7B88E;
            border-color: #D7B88E;
        }

        /* Lightbox Zoom Modal */
        .kh-qris-lightbox {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(10, 12, 16, 0.84);
            backdrop-filter: blur(6px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .kh-qris-lightbox[hidden] {
            display: none !important;
        }
        .kh-qris-lightbox-card {
            width: 100%;
            max-width: 400px;
            background: #242A31;
            border: 1px solid rgba(198, 164, 119, 0.35);
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
            text-align: center;
        }
        .kh-qris-lightbox-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .kh-qris-lightbox-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 16px;
            font-weight: 700;
            color: #C6A477;
            margin: 0;
        }
        .kh-qris-lightbox-close {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.05);
            color: #E5E7EB;
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
        }
        .kh-qris-lightbox-img {
            width: 100%;
            max-height: 68vh;
            object-fit: contain;
            border-radius: 12px;
            background: #191D22;
            margin-bottom: 14px;
        }
    </style>
@endonce

<div
    id="{{ $id }}"
    class="kh-qris-box"
    data-kh-qris-box
    data-qris-endpoint="{{ route('api.payment.qris', [], false) }}"
    @if ($hidden) hidden @endif
>
    <div class="kh-qris-head">
        <div>
            <p class="kh-qris-title">{{ $title }}</p>
            <p class="kh-qris-sub">{{ $subtitle }}</p>
        </div>
        <span class="kh-qris-badge">Privat • Terproteksi</span>
    </div>

    <div class="kh-qris-body">
        <div class="kh-qris-preview">
            <div class="kh-qris-skeleton" data-qris-skeleton aria-label="Memuat QRIS KosHaven..."></div>
            <img
                class="kh-qris-img"
                data-qris-img
                alt="QRIS KosHaven"
                hidden
            >
            <div class="kh-qris-error" data-qris-error hidden>
                <span data-qris-error-text>Gagal memuat QRIS.</span><br>
                <button type="button" class="kh-qris-btn" data-qris-retry style="margin-top:6px;padding:4px 8px;font-size:11px;">Coba Lagi</button>
            </div>
        </div>

        <div class="kh-qris-info">
            <ol class="kh-qris-steps">
                <li>Scan kode <strong>QRIS KosHaven</strong> menggunakan mobile banking atau e-wallet.</li>
                <li>Pastikan nama merchant <strong>KosHaven Hunian Nyaman</strong> dan nominal sesuai.</li>
                <li>Simpan bukti pembayaran dan unggah jika diminta pada formulir ini.</li>
            </ol>

            <div class="kh-qris-actions">
                <button type="button" class="kh-qris-btn" data-qris-zoom disabled>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                    Perbesar
                </button>
                <button type="button" class="kh-qris-btn kh-qris-btn--solid" data-qris-download disabled>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Unduh QR
                </button>
            </div>
        </div>
    </div>
</div>

@once
    <div id="khQrisLightbox" class="kh-qris-lightbox" hidden role="dialog" aria-modal="true" aria-label="Perbesar QRIS KosHaven">
        <div class="kh-qris-lightbox-card">
            <div class="kh-qris-lightbox-top">
                <h4 class="kh-qris-lightbox-title">QRIS KosHaven</h4>
                <button type="button" class="kh-qris-lightbox-close" id="khQrisLightboxClose" aria-label="Tutup">&times;</button>
            </div>
            <img id="khQrisLightboxImg" class="kh-qris-lightbox-img" alt="QRIS KosHaven Diperbesar">
            <div class="kh-qris-actions" style="justify-content:center;">
                <button type="button" class="kh-qris-btn kh-qris-btn--solid" id="khQrisLightboxDownload">
                    Unduh QRIS-KosHaven.svg
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            if (window.KosHavenQris) return;

            let cachedBlobUrl = null;
            let inflightPromise = null;

            function getLightbox() {
                return {
                    overlay: document.getElementById('khQrisLightbox'),
                    img: document.getElementById('khQrisLightboxImg'),
                    closeBtn: document.getElementById('khQrisLightboxClose'),
                    downloadBtn: document.getElementById('khQrisLightboxDownload'),
                };
            }

            async function fetchProtectedBlobUrl(endpoint, forceReload) {
                if (cachedBlobUrl && !forceReload) {
                    return cachedBlobUrl;
                }
                if (inflightPromise && !forceReload) {
                    return inflightPromise;
                }

                inflightPromise = (async () => {
                    const response = await fetch(endpoint, {
                        method: 'GET',
                        credentials: 'same-origin',
                        cache: 'no-store',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'image/svg+xml, image/*, */*',
                        },
                    });

                    if (response.status === 401) {
                        throw new Error('Sesi login tidak valid. Silakan login kembali.');
                    }
                    if (!response.ok) {
                        throw new Error('Gagal memuat gambar QRIS (' + response.status + ').');
                    }

                    const blob = await response.blob();
                    if (cachedBlobUrl) {
                        URL.revokeObjectURL(cachedBlobUrl);
                    }
                    cachedBlobUrl = URL.createObjectURL(blob);
                    return cachedBlobUrl;
                })();

                try {
                    return await inflightPromise;
                } finally {
                    inflightPromise = null;
                }
            }

            function triggerDownload(blobUrl) {
                if (!blobUrl) return;
                const link = document.createElement('a');
                link.href = blobUrl;
                link.download = 'QRIS-KosHaven.svg';
                document.body.appendChild(link);
                link.click();
                link.remove();
            }

            function openLightbox(blobUrl) {
                if (!blobUrl) return;
                const lb = getLightbox();
                if (!lb.overlay || !lb.img) return;
                lb.img.src = blobUrl;
                lb.overlay.hidden = false;
            }

            function closeLightbox() {
                const lb = getLightbox();
                if (lb.overlay) {
                    lb.overlay.hidden = true;
                }
            }

            async function loadBox(box, forceReload) {
                if (!box) return;
                const endpoint = box.getAttribute('data-qris-endpoint') || '/api/payment/qris';
                const skeleton = box.querySelector('[data-qris-skeleton]');
                const img = box.querySelector('[data-qris-img]');
                const errBox = box.querySelector('[data-qris-error]');
                const errText = box.querySelector('[data-qris-error-text]');
                const zoomBtn = box.querySelector('[data-qris-zoom]');
                const downloadBtn = box.querySelector('[data-qris-download]');

                if (skeleton) skeleton.hidden = false;
                if (img) img.hidden = true;
                if (errBox) errBox.hidden = true;
                if (zoomBtn) zoomBtn.disabled = true;
                if (downloadBtn) downloadBtn.disabled = true;

                try {
                    const blobUrl = await fetchProtectedBlobUrl(endpoint, !!forceReload);
                    if (img) {
                        img.src = blobUrl;
                        img.hidden = false;
                    }
                    if (skeleton) skeleton.hidden = true;
                    if (zoomBtn) zoomBtn.disabled = false;
                    if (downloadBtn) downloadBtn.disabled = false;
                } catch (err) {
                    if (skeleton) skeleton.hidden = true;
                    if (errText) errText.textContent = err && err.message ? err.message : 'Gagal memuat QRIS.';
                    if (errBox) errBox.hidden = false;
                }
            }

            function bindBox(box) {
                if (!box || box.dataset.khQrisBound === '1') return;
                box.dataset.khQrisBound = '1';

                const img = box.querySelector('[data-qris-img]');
                const zoomBtn = box.querySelector('[data-qris-zoom]');
                const downloadBtn = box.querySelector('[data-qris-download]');
                const retryBtn = box.querySelector('[data-qris-retry]');

                if (zoomBtn) {
                    zoomBtn.addEventListener('click', () => openLightbox(cachedBlobUrl));
                }
                if (img) {
                    img.addEventListener('click', () => openLightbox(cachedBlobUrl));
                }
                if (downloadBtn) {
                    downloadBtn.addEventListener('click', () => triggerDownload(cachedBlobUrl));
                }
                if (retryBtn) {
                    retryBtn.addEventListener('click', () => loadBox(box, true));
                }

                if (!box.hidden) {
                    loadBox(box, false);
                }
            }

            function initAll() {
                document.querySelectorAll('[data-kh-qris-box]').forEach(bindBox);

                const lb = getLightbox();
                if (lb.overlay && lb.overlay.dataset.khBound !== '1') {
                    lb.overlay.dataset.khBound = '1';
                    lb.closeBtn?.addEventListener('click', closeLightbox);
                    lb.downloadBtn?.addEventListener('click', () => triggerDownload(cachedBlobUrl));
                    lb.overlay.addEventListener('click', (e) => {
                        if (e.target === lb.overlay) closeLightbox();
                    });
                    document.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape' && !lb.overlay.hidden) closeLightbox();
                    });
                }
            }

            window.KosHavenQris = {
                init: initAll,
                show: function (boxOrId) {
                    const box = typeof boxOrId === 'string' ? document.getElementById(boxOrId) : boxOrId;
                    if (!box) return;
                    bindBox(box);
                    box.hidden = false;
                    loadBox(box, false);
                },
                hide: function (boxOrId) {
                    const box = typeof boxOrId === 'string' ? document.getElementById(boxOrId) : boxOrId;
                    if (!box) return;
                    box.hidden = true;
                },
                toggle: function (boxOrId, visible) {
                    if (visible) {
                        this.show(boxOrId);
                    } else {
                        this.hide(boxOrId);
                    }
                },
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initAll);
            } else {
                initAll();
            }
        })();
    </script>
@endonce
