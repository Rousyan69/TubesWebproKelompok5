import React, { useState, useEffect, useContext } from 'react';
import Layout from '../components/layout/Layout';
import { AuthContext } from '../context/AuthContext';
import { fetchProfileAPI, updateProfileAPI } from '../services/api';

const Profile = () => {
  const { user, updateUser } = useContext(AuthContext);
  const [nama, setNama] = useState('');
  const [email, setEmail] = useState('');
  const [phone, setPhone] = useState('');
  const [role, setRole] = useState('');
  const [loading, setLoading] = useState(true);
  const [submitting, setSubmitting] = useState(false);

  useEffect(() => {
    const loadProfile = async () => {
      if (!user?.id) return;
      try {
        const response = await fetchProfileAPI(user.id);
        if (response.status === true || response.status === 'success') {
          const profile = response.data;
          setNama(profile.nama || '');
          setEmail(profile.email || '');
          setPhone(profile.phone || '');
          setRole(profile.role || '');
        }
      } catch (error) {
        console.error("Error loading profile", error);
      } finally {
        setLoading(false);
      }
    };
    loadProfile();
  }, [user]);

  const handleSubmit = async (e) => {
    e.preventDefault();
    if (!nama.trim()) {
      alert('Nama lengkap wajib diisi.');
      return;
    }
    setSubmitting(true);
    try {
      const response = await updateProfileAPI(user.id, nama, phone);
      if (response.status === true || response.status === 'success') {
        alert('Profil berhasil diperbarui!');
        updateUser({ nama, phone });
      } else {
        alert('Gagal memperbarui profil: ' + response.message);
      }
    } catch (error) {
      console.error(error);
      alert('Terjadi kesalahan saat memperbarui profil.');
    } finally {
      setSubmitting(false);
    }
  };

  const getInitials = (name) => {
    if (!name) return 'SR';
    const parts = name.trim().split(' ');
    if (parts.length >= 2) {
      return (parts[0][0] + parts[1][0]).toUpperCase();
    }
    return name[0].toUpperCase();
  };

  return (
    <Layout>
      <h2 style={{ fontSize: '2rem', marginBottom: '1.5rem', fontWeight: 600 }}>Profil Saya</h2>
      
      <div className="card" style={{ maxWidth: '600px', margin: '0 auto' }}>
        {loading ? (
          <p>Memuat profil...</p>
        ) : (
          <form onSubmit={handleSubmit}>
            <div style={{ display: 'flex', flexDirection: 'column', alignItems: 'center', marginBottom: '2rem' }}>
              <div className="profile-avatar" style={{ width: '80px', height: '80px', fontSize: '2rem', marginBottom: '1rem' }}>
                {getInitials(nama)}
              </div>
              <h3 style={{ margin: 0, fontWeight: 700 }}>{nama}</h3>
              <p style={{ margin: '4px 0 0 0', fontSize: '0.85rem', color: '#64748b', textTransform: 'capitalize' }}>
                Peran: <strong>{role === 'admin' ? 'Administrator' : role === 'petugas' ? 'Petugas' : 'Warga'}</strong>
              </p>
            </div>

            <div className="form-group">
              <label className="form-label">Nama Lengkap</label>
              <input 
                type="text" 
                className="input-field" 
                value={nama} 
                onChange={(e) => setNama(e.target.value)} 
                required
              />
            </div>

            <div className="form-group">
              <label className="form-label">Email (Tidak dapat diubah)</label>
              <input 
                type="email" 
                className="input-field" 
                value={email} 
                disabled 
                style={{ backgroundColor: '#f3f4f6', cursor: 'not-allowed', color: '#64748b' }}
              />
            </div>

            <div className="form-group">
              <label className="form-label">Nomor Telepon</label>
              <input 
                type="text" 
                className="input-field" 
                value={phone} 
                onChange={(e) => setPhone(e.target.value)} 
                placeholder="Contoh: 08123456789"
              />
            </div>

            <div style={{ marginTop: '2rem' }}>
              <button type="submit" className="btn-primary" disabled={submitting}>
                {submitting ? 'Menyimpan...' : 'Simpan Perubahan'}
              </button>
            </div>
          </form>
        )}
      </div>
    </Layout>
  );
};

export default Profile;
