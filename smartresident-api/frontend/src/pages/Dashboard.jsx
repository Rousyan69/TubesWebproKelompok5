import React, { useEffect, useState, useContext } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import Layout from '../components/layout/Layout';
import { AuthContext } from '../context/AuthContext';
import { fetchFasilitasAPI } from '../services/api';

const Dashboard = () => {
  const { user } = useContext(AuthContext);
  const navigate = useNavigate();

  const [reports, setReports] = useState([]);
  const [facilities, setFacilities] = useState([]);
  const [loading, setLoading] = useState(true);

  // Statistics
  const [stats, setStats] = useState({
    totalReports: 0,
    processingReports: 0,
    completedReports: 0,
    totalFacilities: 0
  });

  const loadDashboardData = async () => {
    setLoading(true);
    try {
      // 1. Fetch Laporan
      const apiHost = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1' ? 'http://localhost:8000' : '';
      const laporanResponse = await fetch(`${apiHost}/api/laporan`, {
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${localStorage.getItem('token')}`
        }
      });
      const laporanData = await laporanResponse.json();
      let reportsList = [];
      if (laporanData.status === true || laporanData.status === 'success') {
        reportsList = laporanData.data;
        setReports(reportsList);
      }

      // 2. Fetch Fasilitas
      let facilitiesList = [];
      try {
        const fasilitasData = await fetchFasilitasAPI();
        if (fasilitasData.status === true) {
          facilitiesList = fasilitasData.data;
          setFacilities(facilitiesList);
        }
      } catch (err) {
        console.error("Failed to load facilities", err);
      }

      // 3. Compute stats
      const total = reportsList.length;
      const processing = reportsList.filter(r => (r.status || '').toLowerCase() === 'diproses').length;
      const completed = reportsList.filter(r => (r.status || '').toLowerCase() === 'selesai').length;
      const totalFac = facilitiesList.length;

      setStats({
        totalReports: total,
        processingReports: processing,
        completedReports: completed,
        totalFacilities: totalFac > 0 ? totalFac : 3 // fallback to mock if DB is empty
      });

    } catch (error) {
      console.error("Error loading dashboard data", error);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    loadDashboardData();
  }, []);

  const getGreeting = () => {
    const hour = new Date().getHours();
    if (hour < 11) return 'Selamat Pagi';
    if (hour < 15) return 'Selamat Siang';
    if (hour < 19) return 'Selamat Sore';
    return 'Selamat Malam';
  };

  const getFormattedDate = () => {
    return new Date().toLocaleDateString('id-ID', {
      weekday: 'long',
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    });
  };

  return (
    <Layout>
      {/* 1. Welcome Banner */}
      <div className="welcome-banner">
        <h2 style={{ margin: 0, color: 'white', fontSize: '1.8rem', fontWeight: 800 }}>
          {getGreeting()}, {user?.nama || 'Pengguna'}! 👋
        </h2>
        <p style={{ margin: '8px 0 0 0', color: '#d1fae5', fontSize: '0.95rem' }}>
          Portal Pelayanan Warga Digital SmartResident. Hari ini adalah <strong>{getFormattedDate()}</strong>.
        </p>
      </div>

      {/* 2. Stats Grid */}
      <div className="stats-grid">
        <div className="stat-card" style={{ borderLeft: '4px solid #6366f1' }}>
          <div>
            <p className="stat-card-title">Total Aduan</p>
            <h3 className="stat-card-value">{loading ? '...' : stats.totalReports}</h3>
          </div>
          <span className="stat-card-icon">📂</span>
        </div>

        <div className="stat-card" style={{ borderLeft: '4px solid #3b82f6' }}>
          <div>
            <p className="stat-card-title">Sedang Diproses</p>
            <h3 className="stat-card-value">{loading ? '...' : stats.processingReports}</h3>
          </div>
          <span className="stat-card-icon">⚙️</span>
        </div>

        <div className="stat-card" style={{ borderLeft: '4px solid #10b981' }}>
          <div>
            <p className="stat-card-title">Selesai Ditangani</p>
            <h3 className="stat-card-value">{loading ? '...' : stats.completedReports}</h3>
          </div>
          <span className="stat-card-icon">✅</span>
        </div>

        <div className="stat-card" style={{ borderLeft: '4px solid #059669' }}>
          <div>
            <p className="stat-card-title">Fasilitas Perumahan</p>
            <h3 className="stat-card-value">{loading ? '...' : stats.totalFacilities}</h3>
          </div>
          <span className="stat-card-icon">🏢</span>
        </div>
      </div>

      {/* 3. Main Split Layout */}
      <div className="dashboard-layout">
        {/* Left Column: Reports and Facilities */}
        <div style={{ display: 'flex', flexDirection: 'column', gap: '2rem' }}>
          
          {/* Recent Reports */}
          <div className="card" style={{ margin: 0 }}>
            <h3 className="dashboard-section-title">
              <span>🔔</span> Aduan Terbaru Warga
            </h3>
            {loading ? (
              <p style={{ fontSize: '0.9rem', color: '#64748b' }}>Memuat laporan terbaru...</p>
            ) : reports.length > 0 ? (
              <div className="table-responsive">
                <table className="table-wrapper">
                  <thead>
                    <tr>
                      <th>Kategori</th>
                      <th>Lokasi</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    {reports.slice(0, 3).map((report) => (
                      <tr key={report.id}>
                        <td style={{ fontWeight: '600' }}>{report.kategori}</td>
                        <td style={{ fontSize: '0.85rem', color: '#4b5563', maxWidth: '200px', overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap' }}>
                          📍 {report.lokasi || '-'}
                        </td>
                        <td>
                          <span className={`status-badge status-${(report.status || 'Menunggu').toLowerCase()}`}>
                            {report.status || 'Menunggu'}
                          </span>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
                <div style={{ marginTop: '1rem', textAlign: 'right' }}>
                  <Link to="/laporan" style={{ fontSize: '0.85rem', color: '#10b981', fontWeight: 'bold', textDecoration: 'none' }}>
                    Lihat Semua Aduan →
                  </Link>
                </div>
              </div>
            ) : (
              <p style={{ fontSize: '0.9rem', color: '#64748b', textAlign: 'center', padding: '1rem' }}>Belum ada laporan pengaduan masuk.</p>
            )}
          </div>

          {/* Facilities List */}
          <div className="card" style={{ margin: 0 }}>
            <h3 className="dashboard-section-title">
              <span>🛹</span> Status Fasilitas RT
            </h3>
            {loading ? (
              <p style={{ fontSize: '0.9rem', color: '#64748b' }}>Memuat status fasilitas...</p>
            ) : facilities.length > 0 ? (
              <div className="table-responsive">
                <table className="table-wrapper">
                  <thead>
                    <tr>
                      <th>Nama Fasilitas</th>
                      <th>Kategori</th>
                      <th>Kondisi</th>
                    </tr>
                  </thead>
                  <tbody>
                    {facilities.slice(0, 3).map((fac) => (
                      <tr key={fac.id}>
                        <td style={{ fontWeight: '600' }}>{fac.nama}</td>
                        <td style={{ fontSize: '0.85rem', color: '#4b5563' }}>{fac.kategori}</td>
                        <td>
                          <span className={`facility-badge facility-${(fac.kondisi || 'Baik').toLowerCase().replace(' ', '-')}`}>
                            {fac.kondisi || 'Baik'}
                          </span>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            ) : (
              // Fallback default facilities if DB is not seeded or returns empty
              <div className="table-responsive">
                <table className="table-wrapper">
                  <thead>
                    <tr>
                      <th>Nama Fasilitas</th>
                      <th>Kategori</th>
                      <th>Kondisi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td style={{ fontWeight: '600' }}>Taman Bermain Anak</td>
                      <td style={{ fontSize: '0.85rem' }}>Sosial</td>
                      <td><span className="facility-badge facility-baik">Baik</span></td>
                    </tr>
                    <tr>
                      <td style={{ fontWeight: '600' }}>Lapangan Bulu Tangkis</td>
                      <td style={{ fontSize: '0.85rem' }}>Olahraga</td>
                      <td><span className="facility-badge facility-rusak-ringan">Rusak Ringan</span></td>
                    </tr>
                    <tr>
                      <td style={{ fontWeight: '600' }}>Pos Satpam Utama</td>
                      <td style={{ fontSize: '0.85rem' }}>Keamanan</td>
                      <td><span className="facility-badge facility-baik">Baik</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            )}
          </div>
        </div>

        {/* Right Column: Quick Actions & Announcements */}
        <div style={{ display: 'flex', flexDirection: 'column', gap: '2rem' }}>
          
          {/* Quick Actions */}
          <div className="card" style={{ margin: 0 }}>
            <h3 className="dashboard-section-title">
              <span>⚡</span> Aksi Cepat
            </h3>
            <div className="action-grid">
              <button className="action-button" onClick={() => navigate('/laporan?new=true')}>
                <span>➕</span> Buat Aduan Laporan Baru
              </button>
              <button className="action-button" onClick={() => navigate('/profile')}>
                <span>👤</span> Edit Profil Saya
              </button>
              <button className="action-button" onClick={() => {
                alert('Panggilan Darurat Pos Keamanan: (022) 123-4567\nNomor Ambulans: 118\nDamkar: 113');
              }}>
                <span>📞</span> Hubungi Kontak Darurat
              </button>
            </div>
          </div>

          {/* Announcements */}
          <div className="card" style={{ margin: 0 }}>
            <h3 className="dashboard-section-title">
              <span>📣</span> Pengumuman RT/RW
            </h3>
            <div className="announcement-list">
              <div className="announcement-item">
                <div className="announcement-meta">
                  <span>Oleh: Ketua RT 04</span>
                  <span>16 Juni 2026</span>
                </div>
                <h4 className="announcement-title">Kerja Bakti Taman RT</h4>
                <p className="announcement-body">
                  Dihimbau kepada warga RT 04 untuk berpartisipasi dalam kerja bakti membersihkan taman bermain anak hari Minggu besok pukul 07:00 WIB.
                </p>
              </div>

              <div className="announcement-item">
                <div className="announcement-meta">
                  <span>Oleh: Humas Perumahan</span>
                  <span>14 Juni 2026</span>
                </div>
                <h4 className="announcement-title">Jadwal Fogging Nyamuk DBD</h4>
                <p className="announcement-body">
                  Penyemprotan fogging keliling komplek perumahan akan diadakan hari Rabu, 18 Juni mulai pukul 08:30 pagi. Mohon menutup makanan dan ventilasi udara.
                </p>
              </div>

              <div className="announcement-item">
                <div className="announcement-meta">
                  <span>Oleh: Bendahara Komplek</span>
                  <span>10 Juni 2026</span>
                </div>
                <h4 className="announcement-title">Pembayaran Iuran Bulanan</h4>
                <p className="announcement-body">
                  Mengingatkan pembayaran iuran keamanan dan kebersihan bulanan paling lambat tanggal 20 setiap bulannya melalui pos satpam atau transfer bank.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </Layout>
  );
};

export default Dashboard;
