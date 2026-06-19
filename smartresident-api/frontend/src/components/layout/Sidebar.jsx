import React from 'react';
import { Link, useLocation } from 'react-router-dom';

const Sidebar = () => {
  const location = useLocation();

  return (
    <aside className="sidebar">
      <div className="sidebar-title">Menu</div>
      <ul className="nav-menu">
        <li>
          <Link to="/dashboard" className={`nav-item ${location.pathname === '/dashboard' ? 'active' : ''}`}>Dashboard</Link>
        </li>
        <li>
          <Link to="/laporan" className={`nav-item ${location.pathname === '/laporan' ? 'active' : ''}`}>Laporan</Link>
        </li>
        <li>
          <Link to="#" className="nav-item">Pengguna</Link>
        </li>
        <li>
          <Link to="#" className="nav-item">Pengaturan</Link>
        </li>
      </ul>
    </aside>
  );
};

export default Sidebar;
