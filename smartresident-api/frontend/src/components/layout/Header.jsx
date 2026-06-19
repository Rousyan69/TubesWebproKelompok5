import React, { useState, useContext } from 'react';
import { Link, useNavigate, useLocation } from 'react-router-dom';
import { AuthContext } from '../../context/AuthContext';

const Header = () => {
  const { user, logout } = useContext(AuthContext);
  const navigate = useNavigate();
  const location = useLocation();

  const [isNavOpen, setIsNavOpen] = useState(false);
  const [isProfileOpen, setIsProfileOpen] = useState(false);

  const handleLogout = () => {
    logout();
    navigate('/login');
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
    <header className="header">
      <div style={{ display: 'flex', alignItems: 'center', gap: '0.75rem' }}>
        <button 
          className="hamburger-btn" 
          onClick={() => setIsNavOpen(!isNavOpen)}
          aria-label="Toggle Navigation"
        >
          ☰
        </button>
        <Link to="/dashboard" className="header-brand">
          <span className="header-logo">🏘️</span>
          <h1 className="header-title">SmartResident</h1>
        </Link>
      </div>

      <div className="nav-container">
        <nav className={`nav-links ${isNavOpen ? 'open' : ''}`}>
          <Link 
            to="/dashboard" 
            className={`nav-link-item ${location.pathname === '/dashboard' ? 'active' : ''}`}
            onClick={() => setIsNavOpen(false)}
          >
            Dashboard
          </Link>
          <Link 
            to="/laporan" 
            className={`nav-link-item ${location.pathname === '/laporan' ? 'active' : ''}`}
            onClick={() => setIsNavOpen(false)}
          >
            Laporan
          </Link>
        </nav>

        <div className="profile-container" onClick={() => setIsProfileOpen(!isProfileOpen)}>
          <div className="profile-avatar">
            {getInitials(user?.nama)}
          </div>
          
          {isProfileOpen && (
            <div className="profile-dropdown" onClick={(e) => e.stopPropagation()}>
              <div className="dropdown-header">
                <p className="dropdown-name">{user?.nama || 'Nama Pengguna'}</p>
                <p className="dropdown-email">{user?.email || 'email@smartresident.com'}</p>
                <span className="dropdown-role">
                  {user?.role === 'admin' ? 'Administrator' : user?.role === 'petugas' ? 'Petugas Lapangan' : 'Warga'}
                </span>
              </div>
              <Link to="/profile" className="dropdown-item" onClick={() => setIsProfileOpen(false)}>
                👤 Lihat Profil
              </Link>
              <div className="dropdown-divider"></div>
              <button onClick={handleLogout} className="dropdown-item" style={{ color: '#ef4444' }}>
                🚪 Keluar
              </button>
            </div>
          )}
        </div>
      </div>
    </header>
  );
};

export default Header;
