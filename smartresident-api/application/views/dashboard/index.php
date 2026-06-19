<!-- ========== STATISTIK CARDS ========== -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card stat-total">
            <div class="stat-icon">
                <i class="bi bi-clipboard-data"></i>
            </div>
            <div class="stat-number"><?php echo $total_laporan; ?></div>
            <div class="stat-label">Total Laporan</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-menunggu">
            <div class="stat-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div class="stat-number"><?php echo $laporan_menunggu; ?></div>
            <div class="stat-label">Menunggu</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-diproses">
            <div class="stat-icon">
                <i class="bi bi-gear-wide-connected"></i>
            </div>
            <div class="stat-number"><?php echo $laporan_diproses; ?></div>
            <div class="stat-label">Diproses</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-selesai">
            <div class="stat-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stat-number"><?php echo $laporan_selesai; ?></div>
            <div class="stat-label">Selesai</div>
        </div>
    </div>
</div>

<!-- ========== TABEL LAPORAN TERBARU ========== -->
<div class="table-card">
    <div class="card-header-custom">
        <h5><i class="bi bi-clock-history" style="margin-right: 8px;"></i>Selamat Datang, <?php echo htmlspecialchars($user_nama); ?>!</h5>
        <a href="<?php echo base_url('laporan'); ?>" class="btn btn-simpan btn-sm" style="padding: 8px 20px; font-size: 0.85rem;">
            <i class="bi bi-plus-circle"></i> Kelola Laporan
        </a>
    </div>
    <div class="p-4">
        <div class="row g-4">
            <div class="col-md-6">
                <div style="background: linear-gradient(135deg, #f0f9ff, #e0f2fe); border-radius: 14px; padding: 24px; border: 1px solid #bae6fd;">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                        <div style="width: 44px; height: 44px; background: linear-gradient(135deg, #3b82f6, #2563eb); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.2rem;">
                            <i class="bi bi-info-circle"></i>
                        </div>
                        <h6 style="margin: 0; font-weight: 700; color: #1e3a5f;">Tentang Sistem</h6>
                    </div>
                    <p style="color: #475569; font-size: 0.88rem; line-height: 1.7; margin: 0;">
                        SmartResident adalah sistem manajemen laporan kerusakan perumahan. Anda bisa membuat laporan baru, mengedit, menghapus, serta memantau status laporan dari dashboard ini.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div style="background: linear-gradient(135deg, #f0fdf4, #dcfce7); border-radius: 14px; padding: 24px; border: 1px solid #bbf7d0;">
                    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                        <div style="width: 44px; height: 44px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.2rem;">
                            <i class="bi bi-lightning"></i>
                        </div>
                        <h6 style="margin: 0; font-weight: 700; color: #14532d;">Fitur Utama</h6>
                    </div>
                    <ul style="color: #475569; font-size: 0.88rem; line-height: 1.9; margin: 0; padding-left: 18px;">
                        <li>CRUD Laporan + Upload Foto</li>
                        <li>Peta Lokasi (Leaflet Map)</li>
                        <li>Statistik Grafik (Chart.js)</li>
                        <li>Satu tombol "Simpan" untuk semua</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
