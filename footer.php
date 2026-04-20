<style>
    /* Footer Style Override */
    .main-footer {
        background: #0f172a !important;
        color: #94a3b8 !important;
        padding: 5rem 0 2rem !important;
        font-family: 'Outfit', 'Inter', sans-serif !important;
        margin-top: 4rem !important;
        width: 100% !important;
        box-sizing: border-box !important;
        text-align: left !important;
    }

    .main-footer .container {
        max-width: 1200px !important;
        margin: 0 auto !important;
        padding: 0 5% !important;
        box-sizing: border-box !important;
    }

    .footer-grid {
        display: grid !important;
        grid-template-columns: 1.5fr 1fr 1fr 1fr !important;
        gap: 3rem !important;
        margin-bottom: 4rem !important;
    }

    .footer-col h4 {
        color: #ffffff !important;
        font-size: 1.2rem !important;
        font-weight: 700 !important;
        margin-bottom: 1.5rem !important;
        position: relative !important;
        padding-bottom: 0.5rem !important;
        text-transform: none !important;
        font-family: 'Playfair Display', serif !important;
    }

    .footer-col h4::after {
        content: '' !important;
        position: absolute !important;
        left: 0 !important;
        bottom: 0 !important;
        width: 30px !important;
        height: 2px !important;
        background: #0061FF !important;
    }

    .footer-col p {
        line-height: 1.8 !important;
        margin-bottom: 1.5rem !important;
        color: #94a3b8 !important;
        font-size: 0.95rem !important;
    }

    .footer-contact-info, .footer-links-list {
        list-style: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    .footer-contact-info li {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        margin-bottom: 1rem !important;
        color: #94a3b8 !important;
    }

    .footer-contact-info i {
        color: #0061FF !important;
        width: 20px !important;
    }

    .footer-links-list li {
        margin-bottom: 0.8rem !important;
    }

    .footer-links-list a {
        color: #94a3b8 !important;
        text-decoration: none !important;
        transition: all 0.3s ease !important;
        font-size: 0.95rem !important;
        display: inline-block !important;
    }

    .footer-links-list a:hover {
        color: #3b82f6 !important;
        transform: translateX(5px) !important;
    }

    .footer-social {
        display: flex !important;
        gap: 1rem !important;
    }

    .social-icon {
        width: 40px !important;
        height: 40px !important;
        border-radius: 50% !important;
        background: rgba(255, 255, 255, 0.05) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: #ffffff !important;
        text-decoration: none !important;
        transition: all 0.3s ease !important;
    }

    .social-icon:hover {
        background: #0061FF !important;
        transform: translateY(-3px) !important;
        color: #fff !important;
    }

    .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
        padding-top: 2rem !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        font-size: 0.9rem !important;
        color: #64748b !important;
    }

    .footer-logo {
        font-family: 'Outfit', sans-serif !important;
        font-size: 1.5rem !important;
        font-weight: 800 !important;
        color: #fff !important;
        text-decoration: none !important;
        display: flex !important;
        align-items: center !important;
        gap: 0.5rem !important;
        margin-bottom: 1.5rem !important;
    }

    @media (max-width: 992px) {
        .footer-grid {
            grid-template-columns: 1fr 1fr !important;
        }
    }

    @media (max-width: 576px) {
        .footer-grid {
            grid-template-columns: 1fr !important;
        }
        .footer-bottom {
            flex-direction: column !important;
            gap: 1rem !important;
            text-align: center !important;
        }
    }
</style>

<footer class="main-footer">
    <div class="container">
        <div class="footer-grid">
            <!-- 1. Tentang Perpustakaan -->
            <div class="footer-col">
                <a href="index.php" class="footer-logo">
                    <i class="fas fa-book-reader"></i> E-Library
                </a>
                <p>Perpustakaan umum yang menyediakan koleksi buku fisik dan digital untuk mendukung literasi dan pembelajaran masyarakat.</p>
                <ul class="footer-contact-info">
                    <li><i class="fas fa-map-marker-alt"></i> Jl.Hm Said No 213, Sigmabal Labuhanbatu</li>
                    <li><i class="fas fa-envelope"></i> info@elibrary.id</li>
                    <li><i class="fas fa-phone"></i> 08123456789</li>
                </ul>
            </div>

            <!-- 2. Menu Cepat -->
            <div class="footer-col">
                <h4>Menu Cepat</h4>
                <ul class="footer-links-list">
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="katalog.php">Katalog</a></li>
                    <li><a href="index.php?view=berita">Berita</a></li>
                    <li><a href="informasi.php">Informasi</a></li>
                    <li><a href="index.php?view=kontak">Kontak</a></li>
                    <li><a href="login.php">Masuk Anggota</a></li>
                </ul>
            </div>

            <!-- 3. Jam Operasional -->
            <div class="footer-col">
                <h4>Jam Operasional</h4>
                <ul class="footer-links-list">
                    <li>
                        <span style="display: block; color: #fff; font-weight: 600;">Senin – Jumat</span>
                        <span>08.00 – 16.00</span>
                    </li>
                    <li style="margin-top: 1rem;">
                        <span style="display: block; color: #fff; font-weight: 600;">Sabtu</span>
                        <span>09.00 – 14.00</span>
                    </li>
                    <li style="margin-top: 1rem;">
                        <span style="display: block; color: #fff; font-weight: 600;">Minggu & Libur Nasional</span>
                        <span>Tutup</span>
                    </li>
                </ul>
            </div>

            <!-- 4. Ikuti Kami -->
            <div class="footer-col">
                <h4>Ikuti Kami</h4>
                <p>Terhubung dengan kami melalui media sosial untuk informasi terbaru.</p>
                <div class="footer-social">
                    <a href="https://www.instagram.com/smks_sitibanun?igsh=d3YwNTd5amU1eTZ4" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.facebook.com/smksiti.banun.12?mibextid=wwXIfr&mibextid=wwXIfr" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                </div>
                <div style="margin-top: 2rem;">
                    <small style="display: block; color: #64748b; margin-bottom: 0.5rem;">Sistem Informasi Perpustakaan</small>
                    <span style="background: rgba(59, 130, 246, 0.1); color: #3b82f6; padding: 0.3rem 0.8rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600;">-</span>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> E-Library. All Rights Smks SITI BANUN.</p>
            <div>
                <span>Dikembangkan oleh Tim IT SMKS SITI BANUN</span>
            </div>
        </div>
    </div>
</footer>

