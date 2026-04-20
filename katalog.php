    <!-- Stats & Catalog Section -->
    <section class="catalog-section" style="padding-top: 2rem; padding-bottom: 1rem;">
        <div class="container">
            <!-- Glass Stats -->
            <section class="stats container" style="padding: 2rem 10%;">
                <?php $stats = getStats(); ?>
            <!-- Premium Statistics Cards -->
            <div style="margin-bottom: 3rem; display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem;">
                <!-- Card 1 -->
                <div style="background: linear-gradient(135deg, #0061FF 0%, #004ecc 100%); padding: 2rem 1.5rem; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,97,255,0.12); text-align: center; position: relative; overflow: hidden; transition: 0.3s;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="position: absolute; top: -15px; right: -15px; width: 60px; height: 60px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 2.22rem; color: white; margin-bottom: 0.5rem; font-weight: 700; position: relative; z-index: 1;"><?php echo $stats['total_books']; ?></h3>
                    <p style="color: rgba(255,255,255,0.8); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; position: relative; z-index: 1;">Total Koleksi</p>
                </div>
                
                <!-- Card 2 -->
                <div style="background: white; padding: 2rem 1.5rem; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.04); border: 1px solid #f1f5f9; text-align: center; position: relative; overflow: hidden; transition: 0.3s;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="position: absolute; top: -15px; right: -15px; width: 60px; height: 60px; background: rgba(0,97,255,0.02); border-radius: 50%;"></div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 2.2rem; color: var(--primary); margin-bottom: 0.5rem; font-weight: 700; position: relative; z-index: 1;">5K+</h3>
                    <p style="color: var(--text-muted); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; position: relative; z-index: 1;">Anggota Aktif</p>
                </div>

                <!-- Card 3 -->
                <div style="background: linear-gradient(135deg, #004ecc 0%, #003399 100%); padding: 2rem 1.5rem; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,51,153,0.12); text-align: center; position: relative; overflow: hidden; transition: 0.3s;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="position: absolute; bottom: -15px; left: -15px; width: 60px; height: 60px; background: rgba(255,255,255,0.08); border-radius: 50%;"></div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 2.2rem; color: white; margin-bottom: 0.5rem; font-weight: 700; position: relative; z-index: 1;"><?php echo $stats['total_loans']; ?></h3>
                    <p style="color: rgba(255,255,255,0.8); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; position: relative; z-index: 1;">Buku Terpinjam</p>
                </div>

                <!-- Card 4 -->
                <div style="background: white; padding: 2rem 1.5rem; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.04); border: 1px solid #f1f5f9; text-align: center; position: relative; overflow: hidden; transition: 0.3s;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                    <div style="position: absolute; bottom: -15px; left: -15px; width: 60px; height: 60px; background: rgba(34,197,94,0.02); border-radius: 50%;"></div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 2.2rem; color: #22c55e; margin-bottom: 0.5rem; font-weight: 700; position: relative; z-index: 1;">24/7</h3>
                    <p style="color: var(--text-muted); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; position: relative; z-index: 1;">Akses Digital</p>
                </div>
            </div>
            </section>
            
            <!-- Main Catalog -->
            <div id="katalog" style="padding: 2rem 10%;">
                <div style="margin-bottom: 3rem; display: flex; justify-content: space-between; align-items: flex-end;">
                    <div>
                        <h2 style="font-size: 2rem; font-weight: 800;">JENIS BUKU</h2>
                        <p style="color: var(--text-muted);">Jelajahi ribuan literatur digital siap baca.</p>
                    </div>
                    <?php if(isAdmin()): ?>
                        <a href="admin.php" style="background: var(--primary); color: white; padding: 0.8rem 1.5rem; border-radius: 12px; text-decoration: none; font-weight: 600;">
                            <i class="fas fa-plus"></i> Kelola Buku
                        </a>
                    <?php endif; ?>
                </div>

                <?php if(isset($_GET['msg']) && $_GET['msg'] == 'success'): ?>
                    <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 12px; margin-bottom: 2rem; border-left: 4px solid #22c55e;">
                        🎉 Berhasil meminjam buku! Cek di profil kamu ya.
                    </div>
                <?php endif; ?>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.5rem;">
                    <?php foreach ($books as $book): ?>
                    <div style="background: white; border-radius: 20px; padding: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #f1f5f9; transition: 0.3s; cursor: pointer;">
                        <div style="width: 100%; height: 260px; border-radius: 12px; overflow: hidden; margin-bottom: 1rem; position: relative;">
                            <img src="<?php echo $book['cover']; ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://images.unsplash.com/photo-1543004218-ee14110497f8?q=80&w=400'">
                            <span style="position: absolute; top: 0.5rem; right: 0.5rem; background: var(--secondary); color: white; padding: 0.3rem 0.8rem; border-radius: 50px; font-size: 0.6rem; font-weight: 700;"><?php echo $book['category']; ?></span>
                        </div>
                        <h3 style="font-size: 0.95rem; font-weight: 800; margin-bottom: 0.3rem; height: 2.8rem; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;"><?php echo $book['title']; ?></h3>
                        <p style="color: var(--text-muted); font-size: 0.8rem; margin-bottom: 1rem;"><?php echo $book['author']; ?></p>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="?pinjam=<?php echo $book['id']; ?>" style="flex: 1; background: var(--primary); color: white; text-align: center; padding: 0.6rem; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 0.8rem;">Pinjam</a>
                            <?php if(!empty($book['pdf_file']) && isLoggedIn() && isBorrowedByUser($book['id'], $_SESSION['user']['id'])): ?>
                                <a href="<?php echo $book['pdf_file']; ?>" target="_blank" style="background: #f1f5f9; color: var(--text-dark); padding: 0.6rem; border-radius: 8px; text-decoration: none; font-size: 0.8rem;"><i class="fas fa-file-pdf"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
