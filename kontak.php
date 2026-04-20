    <!-- Kontak Section -->
    <section id="informasi" style="padding: 5rem 10%; background: #F8FAFC;">
        <div style="text-align: center; margin-bottom: 5rem;">
            <h2 style="font-size: 2.2rem; font-weight: 800; color: #0f172a; margin-bottom: 1rem;">Hubungi Kami</h2>
            <p style="color: #64748b; font-size: 1.1rem; max-width: 600px; margin: 0 auto;">Punya pertanyaan? Kami siap membantu Anda. Silakan hubungi tim kami melalui formulir di bawah ini.</p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: stretch;">
            <!-- Contact Info & Map -->
            <div style="display: flex; flex-direction: column; gap: 2rem;">
                <div style="background: white; padding: 2.5rem; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #f1f5f9;">
                    <h4 style="font-size: 1.2rem; font-weight: 800; margin-bottom: 1.5rem; color: var(--primary);">Informasi Utama</h4>
                    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <div style="display: flex; gap: 1rem; align-items: flex-start;">
                            <div style="width: 50px; height: 50px; background: rgba(0,51,153,0.1); border-radius: 15px; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h5 style="font-weight: 800; margin-bottom: 0.2rem;">Alamat Lengkap</h5>
                                <p style="font-size: 0.9rem; color: var(--text-muted); line-height: 1.6;"><strong>Perpustakaan Digital Nasional</strong><br>Jl. Hm Said No.213, Lingkungan Perdamean, Kota Medan</p>
                            </div>
                        </div>
                        <div style="display: flex; gap: 1rem; align-items: flex-start;">
                            <div style="width: 50px; height: 50px; background: rgba(0,51,153,0.1); border-radius: 15px; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h5 style="font-weight: 800; margin-bottom: 0.2rem;">Email Resmi</h5>
                                <p style="font-size: 0.9rem; color: var(--text-muted);">info@perpustakaan.ac.id</p>
                            </div>
                        </div>
                        <div style="display: flex; gap: 1rem; align-items: flex-start;">
                            <div style="width: 50px; height: 50px; background: rgba(34,197,94,0.1); border-radius: 15px; display: flex; align-items: center; justify-content: center; color: #22c55e;">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div>
                                <h5 style="font-weight: 800; margin-bottom: 0.2rem;">Telepon / WhatsApp</h5>
                                <p style="font-size: 0.9rem; color: var(--text-muted);">+62 815-3311-9198</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Google Maps Embed - Enlarged -->
                <div style="flex: 1; min-height: 400px; border-radius: 30px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.08); border: 1px solid #f1f5f9;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3982.0289133649605!2d98.6756286!3d3.5852504!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x303131b7a2bb0375%3A0xe5a2d67ad63865c3!2sJl.%20H.M.%20Said%20No.213!5e0!3m2!1id!2sid!4v1709192400000" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>

            <!-- Contact Form -->
            <div style="background: white; padding: 3rem; border-radius: 30px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; display: flex; flex-direction: column;">
                <h4 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 2rem; color: var(--primary);">Kirim Pesan</h4>
                
                <?php if(isset($_GET['status']) && $_GET['status'] == 'message_sent'): ?>
                    <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i class="fas fa-check-circle"></i> Pesan Anda berhasil dikirim!
                    </div>
                <?php endif; ?>

                <form action="index.php" method="POST" style="flex: 1; display: flex; flex-direction: column; gap: 1.5rem;">
                    <input type="hidden" name="send_message" value="1">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 700; color: var(--text-dark); font-size: 0.9rem;">Nama Lengkap</label>
                            <input type="text" name="name" placeholder="Masukkan nama" required style="width: 100%; padding: 1rem; border: 2px solid #f1f5f9; border-radius: 12px; background: #f8fafc;">
                        </div>
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 700; color: var(--text-dark); font-size: 0.9rem;">Alamat Email</label>
                            <input type="email" name="email" placeholder="email@contoh.com" required style="width: 100%; padding: 1rem; border: 2px solid #f1f5f9; border-radius: 12px; background: #f8fafc;">
                        </div>
                    </div>
                    <div class="form-group">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 700; color: var(--text-dark); font-size: 0.9rem;">Subjek</label>
                        <input type="text" name="subject" placeholder="Apa yang ingin ditanyakan?" required style="width: 100%; padding: 1rem; border: 2px solid #f1f5f9; border-radius: 12px; background: #f8fafc;">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 700; color: var(--text-dark); font-size: 0.9rem;">Pesan</label>
                        <textarea name="message" placeholder="Tuliskan pesan Anda di sini..." required style="width: 100%; height: calc(100% - 30px); padding: 1rem; border: 2px solid #f1f5f9; border-radius: 12px; background: #f8fafc; resize: none;"></textarea>
                    </div>
                    <button type="submit" style="width: 100%; background: var(--primary); color: white; padding: 1.2rem; border: none; border-radius: 15px; font-weight: 800; font-size: 1rem; cursor: pointer; transition: 0.4s; box-shadow: 0 10px 25px rgba(0,51,153,0.15); display: flex; align-items: center; justify-content: center; gap: 0.8rem; margin-top: auto;">
                        Kirim Pesan <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>
