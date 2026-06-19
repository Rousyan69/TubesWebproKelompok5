import React, { useState, useContext } from 'react';
import { useNavigate } from 'react-router-dom';
import { loginAPI, registerAPI } from '../services/api';
import { AuthContext } from '../context/AuthContext';

const Login = () => {
  const [isRegister, setIsRegister] = useState(false);

  // Login Form States
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');

  // Register Form States
  const [nama, setNama] = useState('');
  const [regEmail, setRegEmail] = useState('');
  const [regPassword, setRegPassword] = useState('');
  const [phone, setPhone] = useState('');

  const [loading, setLoading] = useState(false);

  const { login } = useContext(AuthContext);
  const navigate = useNavigate();

  const handleLogin = async (e) => {
    e.preventDefault();
    setLoading(true);
    try {
      const response = await loginAPI(email, password);
      // Support both boolean true and legacy 'success' status
      if (response.status === true || response.status === 'success') {
        login(response.data.user, response.data.token);
        navigate('/dashboard');
      } else {
        alert('Login Gagal: ' + response.message);
      }
    } catch (error) {
      console.error(error);
      alert('Terjadi kesalahan koneksi ke server.');
    } finally {
      setLoading(false);
    }
  };

  const handleRegister = async (e) => {
    e.preventDefault();
    if (!nama.trim() || !regEmail.trim() || !regPassword.trim()) {
      alert('Nama, email, dan password wajib diisi.');
      return;
    }
    setLoading(true);
    try {
      const response = await registerAPI(nama, regEmail, regPassword, phone);
      if (response.status === true || response.status === 'success') {
        alert('Registrasi berhasil! Silakan masuk dengan akun Anda.');
        setIsRegister(false);
        setEmail(regEmail);
        setPassword('');
      } else {
        alert('Registrasi Gagal: ' + response.message);
      }
    } catch (error) {
      console.error(error);
      alert('Terjadi kesalahan saat registrasi.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="auth-container">
      <div className="auth-card">
        <h2 className="auth-title">SmartResident</h2>
        <p className="auth-subtitle">Sistem Pelaporan & Fasilitas Lingkungan</p>

        {!isRegister ? (
          <form onSubmit={handleLogin}>
            <div className="form-group">
              <label className="form-label">Email</label>
              <input 
                type="email" 
                className="input-field" 
                placeholder="admin@smartresident.com" 
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                required
              />
            </div>
            <div className="form-group">
              <label className="form-label">Password</label>
              <input 
                type="password" 
                className="input-field" 
                placeholder="********" 
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                required
              />
            </div>
            <button type="submit" className="btn-primary" disabled={loading}>
              {loading ? 'Menghubungkan...' : 'Masuk'}
            </button>
            
            <div style={{ textAlign: 'center', marginTop: '1.5rem', fontSize: '0.85rem' }}>
              <span style={{ color: '#64748b' }}>Belum punya akun? </span>
              <button 
                type="button" 
                onClick={() => setIsRegister(true)}
                style={{ background: 'none', border: 'none', color: '#10b981', fontWeight: 700, cursor: 'pointer', textDecoration: 'underline' }}>
                Daftar Warga Baru
              </button>
            </div>
          </form>
        ) : (
          <form onSubmit={handleRegister}>
            <div className="form-group">
              <label className="form-label">Nama Lengkap</label>
              <input 
                type="text" 
                className="input-field" 
                placeholder="Contoh: Ahmad Warga" 
                value={nama}
                onChange={(e) => setNama(e.target.value)}
                required
              />
            </div>
            <div className="form-group">
              <label className="form-label">Email</label>
              <input 
                type="email" 
                className="input-field" 
                placeholder="warga@smartresident.com" 
                value={regEmail}
                onChange={(e) => setRegEmail(e.target.value)}
                required
              />
            </div>
            <div className="form-group">
              <label className="form-label">Nomor Telepon</label>
              <input 
                type="text" 
                className="input-field" 
                placeholder="081234567890" 
                value={phone}
                onChange={(e) => setPhone(e.target.value)}
              />
            </div>
            <div className="form-group">
              <label className="form-label">Password</label>
              <input 
                type="password" 
                className="input-field" 
                placeholder="Minimal 6 karakter" 
                value={regPassword}
                onChange={(e) => setRegPassword(e.target.value)}
                required
              />
            </div>
            <button type="submit" className="btn-primary" disabled={loading}>
              {loading ? 'Memproses...' : 'Daftar Sekarang'}
            </button>
            
            <div style={{ textAlign: 'center', marginTop: '1.5rem', fontSize: '0.85rem' }}>
              <span style={{ color: '#64748b' }}>Sudah punya akun? </span>
              <button 
                type="button" 
                onClick={() => setIsRegister(false)}
                style={{ background: 'none', border: 'none', color: '#10b981', fontWeight: 700, cursor: 'pointer', textDecoration: 'underline' }}>
                Kembali Login
              </button>
            </div>
          </form>
        )}
      </div>
    </div>
  );
};

export default Login;
