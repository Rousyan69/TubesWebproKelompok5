import React, { useEffect, useState, useContext } from 'react';
import Layout from '../components/layout/Layout';
import { AuthContext } from '../context/AuthContext';

const Laporan = () => {
  const { user } = useContext(AuthContext);
  const [laporan, setLaporan] = useState([]);
  const [loading, setLoading] = useState(true);

  // Modal State
  const [showCreateModal, setShowCreateModal] = useState(false);
  const [createKategori, setCreateKategori] = useState('Kebersihan');
  const [createDeskripsi, setCreateDeskripsi] = useState('');
  const [createLokasi, setCreateLokasi] = useState('');
  const [submitting, setSubmitting] = useState(false);

  // Fetch Laporan
  const fetchLaporan = async () => {
    setLoading(true);
    try {
      const apiHost = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1' ? 'http://localhost:8000' : '';
      const response = await fetch(`${apiHost}/api/laporan`, {
        method: 'GET',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${localStorage.getItem('token')}`
        }
      });
      const resData = await response.json();
      if (resData.status === true || resData.status === 'success') {
        setLaporan(resData.data);
      }
    } catch (err) {
      console.error("Error loading laporan", err);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchLaporan();
    const params = new URLSearchParams(window.location.search);
    if (params.get('new') === 'true') {
      setShowCreateModal(true);
      window.history.replaceState({}, document.title, window.location.pathname);
    }
  }, []);

  // Leaflet Map Initialization inside Modal
  useEffect(() => {
    if (showCreateModal) {
      const timer = setTimeout(() => {
        const mapElement = document.getElementById('report-map');
        if (mapElement && window.L) {
          // Default coordinates: Bandung area (-6.9744, 107.6303)
          const defaultLat = -6.9744;
          const defaultLng = 107.6303;

          const map = window.L.map('report-map').setView([defaultLat, defaultLng], 15);
          
          window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
          }).addTo(map);

          let marker = window.L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

          // Helper to reverse geocode coordinate to text address
          const reverseGeocode = async (lat, lng) => {
            try {
              const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`);
              const data = await res.json();
              if (data && data.display_name) {
                // Shorten address for readability
                const addressParts = data.display_name.split(',');
                const shortAddress = addressParts.slice(0, 4).join(',').trim();
                setCreateLokasi(shortAddress);
              } else {
                setCreateLokasi(`Koordinat: ${lat.toFixed(5)}, ${lng.toFixed(5)}`);
              }
            } catch (err) {
              setCreateLokasi(`Koordinat: ${lat.toFixed(5)}, ${lng.toFixed(5)}`);
            }
          };

          // Resolve default address
          reverseGeocode(defaultLat, defaultLng);

          // Click map to reposition marker and update address
          map.on('click', (e) => {
            const { lat, lng } = e.latlng;
            marker.setLatLng(e.latlng);
            reverseGeocode(lat, lng);
          });

          // Drag marker to update address
          marker.on('dragend', (e) => {
            const { lat, lng } = e.target.getLatLng();
            reverseGeocode(lat, lng);
          });
        }
      }, 200);

      return () => clearTimeout(timer);
    }
  }, [showCreateModal]);

  // Handle Form Submission
  const handleCreateSubmit = async (e) => {
    e.preventDefault();
    if (!createDeskripsi.trim() || !createLokasi.trim()) {
      alert('Lokasi (peta) dan deskripsi wajib diisi.');
      return;
    }
    setSubmitting(true);
    try {
      const apiHost = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1' ? 'http://localhost:8000' : '';
      const response = await fetch(`${apiHost}/api/laporan`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${localStorage.getItem('token')}`
        },
        body: JSON.stringify({
          kategori: createKategori,
          deskripsi: createDeskripsi,
          lokasi: createLokasi,
          status: 'Dikirim'
        })
      });
      
      const resData = await response.json();
      if (resData.status === true || resData.status === 'success') {
        alert('Laporan berhasil dikirim!');
        setShowCreateModal(false);
        setCreateDeskripsi('');
        setCreateLokasi('');
        fetchLaporan();
      } else {
        alert('Gagal mengirim laporan: ' + resData.message);
      }
    } catch (err) {
      console.error(err);
      alert('Terjadi kesalahan saat mengirim laporan.');
    } finally {
      setSubmitting(false);
    }
  };

  // Handle Status Update (For Admin & Petugas)
  const handleStatusChange = async (reportId, newStatus) => {
    try {
      const apiHost = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1' ? 'http://localhost:8000' : '';
      const response = await fetch(`${apiHost}/api/laporan/${reportId}`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${localStorage.getItem('token')}`
        },
        body: JSON.stringify({ status: newStatus })
      });
      const data = await response.json();
      if (data.status === true || data.status === 'success') {
        alert('Status aduan berhasil diperbarui!');
        fetchLaporan();
      } else {
        alert('Gagal memperbarui status: ' + data.message);
      }
    } catch (err) {
      console.error("Error updating status", err);
      alert('Terjadi kesalahan saat memperbarui status.');
    }
  };

  return (
    <Layout>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '1.5rem' }}>
        <h2 style={{ fontSize: '2rem', fontWeight: 600, margin: 0 }}>Daftar Laporan</h2>
        <button 
          className="btn-primary" 
          style={{ width: 'auto', padding: '0.6rem 1.5rem' }}
          onClick={() => setShowCreateModal(true)}
        >
          ➕ Buat Laporan Baru
        </button>
      </div>

      <div className="card">
        {loading ? (
          <p>Memuat data...</p>
        ) : (
          <div className="table-responsive">
            <table className="table-wrapper">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Kategori</th>
                  <th>Deskripsi</th>
                  <th>Lokasi</th>
                  <th>Status</th>
                  <th>Tanggal</th>
                </tr>
              </thead>
              <tbody>
                {laporan.length > 0 ? (
                  laporan.map((item) => (
                    <tr key={item.id}>
                      <td style={{ fontWeight: 'bold' }}>#{item.id}</td>
                      <td>{item.kategori}</td>
                      <td>{item.deskripsi}</td>
                      <td style={{ fontSize: '0.9rem', color: '#4b5563' }}>📍 {item.lokasi || '-'}</td>
                      <td>
                        {user?.role === 'admin' || user?.role === 'petugas' ? (
                          <select 
                            value={item.status || 'Dikirim'} 
                            onChange={(e) => handleStatusChange(item.id, e.target.value)}
                            style={{
                              padding: '4px 8px',
                              borderRadius: '6px',
                              border: '1px solid #d1d5db',
                              fontSize: '0.85rem',
                              fontWeight: '600',
                              backgroundColor: '#f9fafb',
                              cursor: 'pointer',
                              outline: 'none',
                              width: 'auto'
                            }}
                          >
                            <option value="Dikirim">Dikirim</option>
                            <option value="Diproses">Diproses</option>
                            <option value="Selesai">Selesai</option>
                          </select>
                        ) : (
                          <span className={`status-badge status-${(item.status || 'Menunggu').toLowerCase()}`}>
                            {item.status || 'Menunggu'}
                          </span>
                        )}
                      </td>
                      <td>{new Date(item.tanggal || item.created_at).toLocaleDateString('id-ID')}</td>
                    </tr>
                  ))
                ) : (
                  <tr>
                    <td colSpan="6" style={{ textAlign: 'center', padding: '2rem' }}>Tidak ada laporan.</td>
                  </tr>
                )}
              </tbody>
            </table>
          </div>
        )}
      </div>

      {/* Modal: Create Report with Map */}
      {showCreateModal && (
        <div className="modal-overlay">
          <div className="modal-content">
            <div className="modal-header">
              <h3 style={{ fontSize: '1.25rem', fontWeight: 700, margin: 0 }}>Buat Aduan Baru</h3>
              <button className="modal-close-btn" onClick={() => setShowCreateModal(false)}>×</button>
            </div>
            
            <form onSubmit={handleCreateSubmit}>
              <div className="form-group">
                <label className="form-label">Kategori</label>
                <select className="select-field" value={createKategori} onChange={(e) => setCreateKategori(e.target.value)}>
                  <option value="Kebersihan">Kebersihan</option>
                  <option value="Keamanan">Keamanan</option>
                  <option value="Infrastruktur">Infrastruktur</option>
                  <option value="Lainnya">Lainnya</option>
                </select>
              </div>

              <div className="form-group">
                <label className="form-label">Pilih Titik Lokasi Kejadian</label>
                <div id="report-map" style={{ height: '220px', borderRadius: '10px', marginBottom: '0.75rem', border: '1px solid #ddd', zIndex: 1 }}></div>
                <p style={{ fontSize: '0.75rem', color: '#64748b', margin: 0 }}>*Geser pin atau klik pada peta untuk menentukan lokasi tepatnya.</p>
              </div>

              <div className="form-group">
                <label className="form-label">Alamat Terdeteksi</label>
                <input 
                  type="text" 
                  className="input-field" 
                  value={createLokasi}
                  onChange={(e) => setCreateLokasi(e.target.value)}
                  placeholder="Mendeteksi alamat..."
                  required
                />
              </div>

              <div className="form-group">
                <label className="form-label">Deskripsi Laporan</label>
                <textarea 
                  className="textarea-field" 
                  placeholder="Detail temuan masalah..."
                  value={createDeskripsi}
                  onChange={(e) => setCreateDeskripsi(e.target.value)}
                  required
                />
              </div>

              <div style={{ display: 'flex', gap: '0.75rem', justifyContent: 'flex-end', marginTop: '1.5rem' }}>
                <button type="button" className="btn-secondary" onClick={() => setShowCreateModal(false)}>Batal</button>
                <button type="submit" className="btn-primary" style={{ width: 'auto', padding: '0.6rem 1.5rem' }} disabled={submitting}>
                  {submitting ? 'Mengirim...' : 'Kirim Aduan'}
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </Layout>
  );
};

export default Laporan;
