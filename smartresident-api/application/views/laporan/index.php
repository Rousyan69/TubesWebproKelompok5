<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
    #map { height: 250px; border-radius: 12px; border: 2px solid #e8ecf1; }
    .foto-preview { max-width: 100%; max-height: 200px; border-radius: 10px; margin-top: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
</style>

<div class="row g-4">
    <!-- ========== KOLOM KIRI: FORM LAPORAN ========== -->
    <div class="col-lg-5">
        <div class="form-card">
            <h5 style="font-weight: 700; color: #1a1a2e; margin-bottom: 20px;">
                <i class="bi bi-<?php echo $edit_data ? 'pencil-square' : 'plus-circle'; ?>" style="margin-right: 8px; color: #00d4aa;"></i>
                <?php echo $edit_data ? 'Edit Laporan' : 'Tambah Laporan Baru'; ?>
            </h5>

            <?php echo form_open_multipart('laporan/simpan'); ?>
                <!-- Hidden ID (untuk update) -->
                <input type="hidden" name="id" value="<?php echo $edit_data ? $edit_data->id : ''; ?>">

                <div class="mb-3">
                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $kategori_list = array('Jalan Rusak', 'Lampu Rusak', 'Saluran Air', 'Kebersihan', 'Keamanan', 'Lainnya');
                        foreach ($kategori_list as $kat):
                            $selected = ($edit_data && $edit_data->kategori == $kat) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $kat; ?>" <?php echo $selected; ?>><?php echo $kat; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" class="form-control" rows="3" required placeholder="Jelaskan detail kerusakan..."><?php echo $edit_data ? htmlspecialchars($edit_data->deskripsi) : ''; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Bukti</label>
                    <?php if($edit_data && $edit_data->foto): ?>
                        <div class="mb-2">
                            <img src="<?php echo base_url('uploads/laporan/' . $edit_data->foto); ?>" class="foto-preview" alt="Foto saat ini">
                            <small class="d-block text-muted mt-1">Foto saat ini. Upload baru untuk mengganti.</small>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="foto" class="form-control" accept="image/jpeg,image/jpg,image/png,image/gif">
                    <small class="text-muted">Format: JPG, PNG, GIF. Maks: 2MB</small>
                </div>

                <?php if($edit_data): ?>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <?php
                        $status_list = array('Menunggu', 'Diproses', 'Selesai');
                        foreach ($status_list as $st):
                            $selected = ($edit_data->status == $st) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $st; ?>" <?php echo $selected; ?>><?php echo $st; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Lokasi (klik pada peta) <span class="text-danger">*</span></label>
                    <input type="text" name="lokasi" id="lokasi" class="form-control mb-2" readonly required
                           value="<?php echo $edit_data ? htmlspecialchars($edit_data->lokasi) : ''; ?>"
                           placeholder="Klik pada peta untuk memilih lokasi">
                    <div id="map"></div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-simpan flex-grow-1">
                        <i class="bi bi-save" style="margin-right: 6px;"></i> Simpan
                    </button>
                    <?php if($edit_data): ?>
                        <a href="<?php echo base_url('laporan'); ?>" class="btn btn-secondary" style="border-radius: 10px; padding: 12px 24px;">
                            <i class="bi bi-x-lg"></i> Batal
                        </a>
                    <?php endif; ?>
                </div>
            <?php echo form_close(); ?>
        </div>
    </div>

    <!-- ========== KOLOM KANAN: TABEL DAFTAR LAPORAN ========== -->
    <div class="col-lg-7">
        <div class="table-card">
            <div class="card-header-custom">
                <h5><i class="bi bi-list-ul" style="margin-right: 8px;"></i>Daftar Laporan</h5>
                <span class="badge bg-dark" style="font-size: 0.85rem; padding: 6px 14px; border-radius: 8px;">
                    <?php echo count($laporan); ?> data
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($laporan)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div style="color: #999;">
                                        <i class="bi bi-inbox" style="font-size: 2rem; display: block; margin-bottom: 8px;"></i>
                                        Belum ada laporan. Buat laporan pertama Anda!
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach($laporan as $row): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <?php if($row->foto): ?>
                                            <img src="<?php echo base_url('uploads/laporan/' . $row->foto); ?>"
                                                 class="img-thumbnail-custom"
                                                 alt="Foto laporan">
                                        <?php else: ?>
                                            <span style="color: #ccc; font-size: 0.8rem;"><i class="bi bi-image"></i> -</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?php echo htmlspecialchars($row->kategori); ?></strong></td>
                                    <td>
                                        <div style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($row->deskripsi); ?>">
                                            <?php echo htmlspecialchars($row->deskripsi); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                        $badge_class = 'badge-menunggu';
                                        if ($row->status == 'Diproses') $badge_class = 'badge-diproses';
                                        if ($row->status == 'Selesai') $badge_class = 'badge-selesai';
                                        ?>
                                        <span class="badge-status <?php echo $badge_class; ?>"><?php echo $row->status; ?></span>
                                    </td>
                                    <td style="font-size: 0.82rem; color: #6c757d;">
                                        <?php echo date('d/m/Y H:i', strtotime($row->tanggal)); ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="<?php echo base_url('laporan/edit/' . $row->id); ?>" class="btn-edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="<?php echo base_url('laporan/hapus/' . $row->id); ?>"
                                               class="btn-hapus"
                                               onclick="return confirm('Yakin ingin menghapus laporan ini?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Inisialisasi Peta Leaflet
    var defaultLat = -6.9147;
    var defaultLng = 107.6098;
    var defaultZoom = 13;

    <?php if($edit_data && $edit_data->lokasi): ?>
        var lokParts = "<?php echo $edit_data->lokasi; ?>".split(",");
        if (lokParts.length === 2) {
            defaultLat = parseFloat(lokParts[0]);
            defaultLng = parseFloat(lokParts[1]);
            defaultZoom = 16;
        }
    <?php endif; ?>

    var map = L.map('map').setView([defaultLat, defaultLng], defaultZoom);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var marker = null;

    <?php if($edit_data && $edit_data->lokasi): ?>
        marker = L.marker([defaultLat, defaultLng]).addTo(map);
    <?php endif; ?>

    map.on('click', function(e) {
        var lat = e.latlng.lat;
        var lng = e.latlng.lng;
        document.getElementById('lokasi').value = lat.toFixed(6) + ',' + lng.toFixed(6);

        if (marker) {
            marker.setLatLng(e.latlng);
        } else {
            marker = L.marker(e.latlng).addTo(map);
        }
    });

    // Fix map rendering in hidden/tabbed containers
    setTimeout(function() { map.invalidateSize(); }, 200);
</script>
