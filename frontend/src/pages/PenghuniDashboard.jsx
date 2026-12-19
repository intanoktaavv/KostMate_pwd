import { useEffect, useState } from 'react';
import './PenghuniDashboard.css';

function PenghuniDashboard() {
  const user = JSON.parse(localStorage.getItem('user'));
  const token = localStorage.getItem('token');

  const [rentals, setRentals] = useState([]);
  const [payments, setPayments] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    const fetchDashboardData = async () => {
      try {
        const headers = {
          Authorization: `Bearer ${token}`,
          'Content-Type': 'application/json',
        };

        const [rentalResponse, paymentResponse] = await Promise.all([
          fetch('http://localhost:8000/api/my-rentals', { headers }),
          fetch('http://localhost:8000/api/my-payments', { headers }),
        ]);

        const rentalResult = await rentalResponse.json();
        const paymentResult = await paymentResponse.json();

        if (!rentalResponse.ok || !paymentResponse.ok) {
          throw new Error('Gagal mengambil data dashboard.');
        }

        setRentals(rentalResult.data || []);
        setPayments(paymentResult.data || []);
      } catch (err) {
        setError(err.message);
      } finally {
        setLoading(false);
      }
    };

    fetchDashboardData();
  }, [token]);

  const handleLogout = () => {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    window.location.reload();
  };

  if (loading) {
    return <div className="penghuni-loading">Memuat dashboard...</div>;
  }

  return (
    <div className="penghuni-dashboard">

      {/* SIDEBAR */}
      <aside className="penghuni-sidebar">
        <div className="penghuni-brand">
          <div className="penghuni-logo">K</div>
          <h2>KostMate</h2>
        </div>

        <p className="penghuni-sidebar-label">MENU PENGHUNI</p>

        <nav className="penghuni-menu">
          <a href="#beranda" className="active">Dashboard</a>
          <a href="#sewa">Data Sewa Saya</a>
          <a href="#pembayaran">Riwayat Pembayaran</a>
          <a href="#pengaduan">Pengaduan</a>
        </nav>

        <button className="penghuni-logout" onClick={handleLogout}>
          Logout
        </button>
      </aside>

      {/* MAIN CONTENT */}
      <main className="penghuni-main">

        {/* HEADER */}
        <header className="penghuni-header" id="beranda">
          <div>
            <h1>Dashboard Penghuni</h1>
            <p>Selamat datang kembali di KostMate.</p>
          </div>

          <div className="penghuni-profile">
            <div className="penghuni-avatar">
              {user?.nama?.charAt(0).toUpperCase()}
            </div>

            <div>
              <strong>{user?.nama}</strong>
              <span>Penghuni Kost</span>
            </div>
          </div>
        </header>

        <div className="penghuni-content">

          {error && <p className="penghuni-error">{error}</p>}

          {/* RINGKASAN */}
          <section className="penghuni-section">
            <h2>Ringkasan</h2>

            <div className="penghuni-stats">
              <div className="penghuni-stat-card">
                <span>Total Kamar Disewa</span>
                <h2>{rentals.length}</h2>
              </div>

              <div className="penghuni-stat-card">
                <span>Status Sewa</span>
                <h2>
                  {rentals.some((rental) => rental.status === 'aktif')
                    ? 'Aktif'
                    : 'Tidak Aktif'}
                </h2>
              </div>

              <div className="penghuni-stat-card">
                <span>Total Riwayat Pembayaran</span>
                <h2>{payments.length}</h2>
              </div>
            </div>
          </section>

          {/* DATA SEWA */}
          <section className="penghuni-section" id="sewa">
            <h2>Data Sewa Saya</h2>

            {rentals.length === 0 ? (
              <div className="penghuni-empty">
                Belum ada data penyewaan.
              </div>
            ) : (
              <div className="penghuni-table-container">
                <table className="penghuni-table">
                  <thead>
                    <tr>
                      <th>No.</th>
                      <th>Nomor Kamar</th>
                      <th>Nama Kamar</th>
                      <th>Harga Sewa</th>
                      <th>Tanggal Mulai</th>
                      <th>Tanggal Selesai</th>
                      <th>Status</th>
                    </tr>
                  </thead>

                  <tbody>
                    {rentals.map((rental, index) => (
                      <tr key={rental.id}>
                        <td>{index + 1}</td>
                        <td>{rental.nomor_kamar}</td>
                        <td>{rental.nama_kamar}</td>
                        <td>
                          Rp {Number(rental.harga_sewa).toLocaleString('id-ID')}
                        </td>
                        <td>{rental.tanggal_mulai}</td>
                        <td>{rental.tanggal_selesai}</td>
                        <td>
                          <span className="penghuni-status">
                            {rental.status}
                          </span>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            )}
          </section>

          {/* RIWAYAT PEMBAYARAN */}
          <section className="penghuni-section" id="pembayaran">
            <h2>Riwayat Pembayaran</h2>

            {payments.length === 0 ? (
              <div className="penghuni-empty">
                Belum ada riwayat pembayaran.
              </div>
            ) : (
              <div className="penghuni-table-container">
                <table className="penghuni-table">
                  <thead>
                    <tr>
                      <th>No.</th>
                      <th>Tanggal Pembayaran</th>
                      <th>Jumlah</th>
                      <th>Metode Pembayaran</th>
                      <th>Status</th>
                    </tr>
                  </thead>

                  <tbody>
                    {payments.map((payment, index) => (
                      <tr key={payment.id}>
                        <td>{index + 1}</td>
                        <td>{payment.tanggal_pembayaran}</td>
                        <td>
                          Rp {Number(payment.jumlah).toLocaleString('id-ID')}
                        </td>
                        <td>{payment.metode_pembayaran}</td>
                        <td>{payment.status}</td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            )}
          </section>

          {/* PENGADUAN */}
          <section className="penghuni-section" id="pengaduan">
            <h2>Pengaduan</h2>
            <div className="penghuni-empty">
              Fitur pengaduan akan segera tersedia.
            </div>
          </section>

        </div>
      </main>
    </div>
  );
}

export default PenghuniDashboard;