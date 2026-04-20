    <!-- Informasi Section -->
    <?php
    $announcements = getNewsByCategory('Pengumuman');
    ?>
    <section id="tentang" style="padding: 3rem 10%; background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-attachment: fixed; color: white;">
        <div style="margin-bottom: 3rem; display: flex; align-items: center; gap: 1rem;">
             <i class="fas fa-info-circle" style="font-size: 2.5rem; color: var(--accent);"></i>
             <h2 style="font-size: 2.5rem; font-weight: 800;">Informasi Perpustakaan</h2>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            <!-- Pengumuman -->
            <div style="background: rgba(0, 51, 153, 0.6); backdrop-filter: blur(10px); border-radius: 20px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);">
                <div style="padding: 1.5rem; background: rgba(0, 51, 153, 0.4); display: flex; align-items: center; gap: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <i class="fas fa-bullhorn" style="font-size: 1.5rem; color: var(--accent);"></i>
                    <h3 style="font-weight: 800;">Pengumuman</h3>
                </div>
                <ul style="padding: 2rem; list-style: none; display: flex; flex-direction: column; gap: 1rem;">
                    <?php if (empty($announcements)): ?>
                        <li style="display: flex; align-items: center; gap: 0.8rem;"><i class="fas fa-info-circle" style="font-size: 0.5rem; color: var(--accent);"></i> Belum ada pengumuman terbaru.</li>
                    <?php else: ?>
                        <?php foreach (array_slice($announcements, 0, 3) as $ann): ?>
                            <li style="display: flex; align-items: center; gap: 0.8rem;">
                                <i class="fas fa-circle" style="font-size: 0.5rem; color: var(--accent);"></i> 
                                <?= $ann['title'] ?>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Jam Operasional -->
            <div style="background: white; color: var(--text-dark); border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div style="padding: 1.5rem; background: #f8fafc; display: flex; align-items: center; gap: 1rem; border-bottom: 1px solid #edf2f7;">
                    <i class="far fa-clock" style="font-size: 1.5rem; color: var(--primary);"></i>
                    <h3 style="font-weight: 800; color: var(--primary);">Jam Operasional</h3>
                </div>
                <ul style="padding: 2rem; list-style: none; display: flex; flex-direction: column; gap: 1.2rem;">
                    <li style="display: flex; justify-content: space-between;">
                        <span><i class="fas fa-circle" style="font-size: 0.5rem; color: var(--secondary); margin-right: 0.8rem;"></i>Senin – Jumat</span>
                        <span style="font-weight: 700;">08.00 - 16.00</span>
                    </li>
                    <li style="display: flex; justify-content: space-between;">
                        <span><i class="fas fa-circle" style="font-size: 0.5rem; color: var(--secondary); margin-right: 0.8rem;"></i>Sabtu</span>
                        <span style="font-weight: 700;">09.00 - 14.00</span>
                    </li>
                    <li style="display: flex; justify-content: space-between;">
                        <span><i class="fas fa-circle" style="font-size: 0.5rem; color: var(--secondary); margin-right: 0.8rem;"></i>Minggu & Libur Nasional</span>
                        <span style="font-weight: 800; color: #ef4444;">Tutup</span>
                    </li>
                </ul>
            </div>

            <!-- Layanan Perpustakaan -->
            <div style="background: white; color: var(--text-dark); border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div style="padding: 1.5rem; background: #f8fafc; display: flex; align-items: center; gap: 1rem; border-bottom: 1px solid #edf2f7;">
                    <i class="fas fa-concierge-bell" style="font-size: 1.5rem; color: var(--primary);"></i>
                    <h3 style="font-weight: 800; color: var(--primary);">Layanan Perpustakaan</h3>
                </div>
                <ul style="padding: 2rem; list-style: none; display: flex; flex-direction: column; gap: 1.2rem;">
                    <li style="display: flex; align-items: center; gap: 0.8rem;"><i class="fas fa-circle" style="font-size: 0.5rem; color: var(--secondary);"></i> Peminjaman & Pengembalian</li>
                    <li style="display: flex; align-items: center; gap: 0.8rem;"><i class="fas fa-circle" style="font-size: 0.5rem; color: var(--secondary);"></i> Akses Jurnal Digital</li>
                    <li style="display: flex; align-items: center; gap: 0.8rem;"><i class="fas fa-circle" style="font-size: 0.5rem; color: var(--secondary);"></i> Ruang Baca & Diskusi</li>
                </ul>
            </div>

            <!-- Syarat & Ketentuan -->
            <div style="background: white; color: var(--text-dark); border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div style="padding: 1.5rem; background: #f8fafc; display: flex; align-items: center; gap: 1rem; border-bottom: 1px solid #edf2f7;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 1.5rem; color: var(--accent);"></i>
                    <h3 style="font-weight: 800; color: var(--primary);">Syarat & Ketentuan</h3>
                </div>
                <ul style="padding: 2rem; list-style: none; display: flex; flex-direction: column; gap: 1.2rem;">
                    <li style="display: flex; align-items: center; gap: 0.8rem;"><i class="fas fa-circle" style="font-size: 0.5rem; color: var(--secondary);"></i> Maksimal 3 Buku / 7 Hari</li>
                    <li style="display: flex; align-items: center; gap: 0.8rem;"><i class="fas fa-circle" style="font-size: 0.5rem; color: var(--secondary);"></i> Denda <span style="font-weight: 700; color: var(--secondary);">Rp 2.000 / Hari</span></li>
                    <li style="display: flex; align-items: center; gap: 0.8rem;"><i class="fas fa-circle" style="font-size: 0.5rem; color: var(--secondary);"></i> Wajib Kartu Anggota</li>
                </ul>
            </div>
        </div>
    </section>
