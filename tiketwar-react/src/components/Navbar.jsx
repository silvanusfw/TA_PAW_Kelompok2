import { Link, NavLink } from 'react-router';

export default function Navbar() {
    return (
        <header className="navbar">
            <Link to="/" className="merek">
                TiketWar
            </Link>

            <nav className="nav-menu">
                <NavLink to="/" end>
                    Daftar Konser
                </NavLink>

                <NavLink to="/riwayat-pesanan">
                    Riwayat Pesanan
                </NavLink>
            </nav>
        </header>
    );
}