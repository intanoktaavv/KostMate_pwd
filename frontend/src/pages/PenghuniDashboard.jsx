import { useEffect, useState } from 'react';
import './PenghuniDashboard.css';

function PenghuniDashboard() {
  const [pengaduan, setPengaduan] = useState("");
const [pesanPengaduan, setPesanPengaduan] = useState("");

const handleSubmitPengaduan = async (e) => {
    e.preventDefault();

    if (!pengaduan.trim()) return;

    if (!token) {
      alert('Silakan login kembali sebagai penghuni.');
      return;
    }

    if (rentals.length === 0) {
      alert('Anda belum memiliki data penyewaan.');
      return;
    }

    try {
      const response = await fetch('http://localhost:8000/api/complaints', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify({
          rental_id: rentals[0].id,
          judul_keluhan: 'Pengaduan Penghuni',
          deskripsi: pengaduan,
        }),
      });

      const result = await response.json();

      if (!response.ok) {
        throw new Error(result.message || 'Gagal mengirim pengaduan');
      }

      setPesanPengaduan('Pengaduan berhasil dikirim!');
      setPengaduan('');

      setTimeout(() => {
        setPesanPengaduan('');
      }, 3000);

    } catch (err) {
      alert(err.message);
    }
  };

  const user = JSON.parse(localStorage.getItem('user'));
  const token = localStorage.getItem('token');

  const [rooms, setRooms] = useState([]);
  const [rentals, setRentals] = useState([]);
  const [payments, setPayments] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [activePage, setActivePage] = useState('kamar');
  const [selectedRoom, setSelectedRoom] = useState(null);

  useEffect(() => {
    const fetchDashboardData = async () => {
      try {
        const headers = {
          Authorization: `Bearer ${token}`,
          'Content-Type': 'application/json',
        };

        const [roomResponse, rentalResponse, paymentResponse] = await Promise.all([
          fetch('http://localhost:8000/api/rooms'),
          fetch('http://localhost:8000/api/my-rentals', { headers }),
          fetch('http://localhost:8000/api/my-payments', { headers }),
        ]);

        const roomResult = await roomResponse.json();
        const rentalResult = await rentalResponse.json();
        const paymentResult = await paymentResponse.json();

      console.log('Rooms:', roomResponse.status);
      console.log('My Rentals:', rentalResponse.status);
      console.log('My Payments:', paymentResponse.status);

      if (!roomResponse.ok || !rentalResponse.ok || !paymentResponse.ok) {
        throw new Error(
          `Gagal mengambil data. Rooms: ${roomResponse.status}, Rentals: ${rentalResponse.status}, Payments: ${paymentResponse.status}`
        );
      }

        setRooms(roomResult.data || []);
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
          <a
            href="#kamar"
            className={activePage === 'kamar' ? 'active' : ''}
            onClick={() => {
              setActivePage('kamar');
              setSelectedRoom(null);
            }}
          >
            Cari Kamar
          </a>

          <a
            href="#sewa"
            className={activePage === 'sewa' ? 'active' : ''}
            onClick={() => setActivePage('sewa')}
          >
            Data Sewa Saya
          </a>

          <a
            href="#pembayaran"
            className={activePage === 'pembayaran' ? 'active' : ''}
            onClick={() => setActivePage('pembayaran')}
          >
            Riwayat Pembayaran
          </a>

          <a
            href="#pengaduan"
            className={activePage === 'pengaduan' ? 'active' : ''}
            onClick={() => setActivePage('pengaduan')}
          >
            Pengaduan
          </a>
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
          {activePage === 'kamar' && (
            <section className="penghuni-section" id="kamar">
              <div className="penghuni-catalog-header">
                <h2>Temukan Kamar Impianmu</h2>
                <p>
                  Pilih kamar yang sesuai dengan kebutuhan dan kenyamananmu.
                </p>
              </div>

              <div className="penghuni-room-grid">
                {rooms.filter((room) => room.status === 'tersedia').length === 0 ? (
                  <div className="penghuni-empty">
                    Belum ada kamar yang tersedia.
                  </div>
                ) : (
                  rooms
                    .filter((room) => room.status === 'tersedia')
                    .map((room) => (
                      <div className="penghuni-room-card" key={room.id}>
                        <img
                          src={`http://localhost:8000/uploads/rooms/room_${room.id}.jpg`}
                          alt={room.nama_kamar}
                          onError={(e) => {
                            e.target.src = 'https://placehold.co/400x250?text=Foto+Kamar';
                          }}
                        />

                        <div className="penghuni-room-info">
                          <span className="penghuni-room-status">
                            Tersedia
                          </span>

                          <h3>{room.nama_kamar}</h3>

                          <p className="penghuni-room-number">
                            Nomor Kamar: {room.nomor_kamar}
                          </p>

                          <h4>
                            Rp {Number(room.harga_sewa).toLocaleString('id-ID')}
                            <small> / bulan</small>
                          </h4>

                          <p className="penghuni-room-facility">
                            {room.fasilitas}
                          </p>

                          <button
                            onClick={() => {
                              setSelectedRoom(room);
                              setActivePage('detail');
                            }}
                          >
                            Lihat Detail
                          </button>
                        </div>
                      </div>
                    ))
                )}
              </div>
            </section>
          )}

          {activePage === 'detail' && selectedRoom && (
            <section className="penghuni-section">
              <button
                className="penghuni-back-button"
                onClick={() => {
                  setActivePage('kamar');
                  setSelectedRoom(null);
                }}
              >
                ← Kembali ke Cari Kamar
              </button>

              <div className="penghuni-detail-card">
                <img
                  src={`http://localhost:8000/uploads/rooms/room_${selectedRoom.id}.jpg`}
                  alt={selectedRoom.nama_kamar}
                  onError={(e) => {
                    e.target.src = 'https://placehold.co/700x450?text=Foto+Kamar';
                  }}
                />

                <div className="penghuni-detail-info">
                  <span className="penghuni-room-status">Tersedia</span>

                  <h2>{selectedRoom.nama_kamar}</h2>

                  <p>Nomor Kamar: {selectedRoom.nomor_kamar}</p>

                  <h3>
                    Rp {Number(selectedRoom.harga_sewa).toLocaleString('id-ID')}
                    <small> / bulan</small>
                  </h3>

                  <h4>Fasilitas Kamar</h4>
                  <p>{selectedRoom.fasilitas}</p>

                  <div className="penghuni-contact-info">
                    <h4>Tertarik dengan kamar ini?</h4>
                    <p>
                      Hubungi admin KostMate untuk informasi lebih lanjut
                      dan proses penyewaan kamar.
                    </p>

                    <a
                      href="https://wa.me/6281234567890"
                      target="_blank"
                      rel="noopener noreferrer"
                    >
                      Hubungi Admin via WhatsApp
                    </a>
                  </div>
                </div>
              </div>
            </section>
          )}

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
  <div className="penghuni-pengaduan-card">
    <form onSubmit={handleSubmitPengaduan} className="pengaduan-form">
      <label htmlFor="isi-pengaduan">
        Tulis keluhan atau pengaduan Anda terkait kamar atau fasilitas kost:
      </label>
      <textarea
        id="isi-pengaduan"
        rows="4"
        placeholder="Contoh: AC di kamar kurang dingin atau lampu kamar mandi mati..."
        value={pengaduan}
        onChange={(e) => setPengaduan(e.target.value)}
        required
      />
      <div className="pengaduan-actions">
        <button type="submit" className="pengaduan-submit-btn">
          Kirim Pengaduan
        </button>
        {pesanPengaduan && (
          <span className="pengaduan-success">{pesanPengaduan}</span>
        )}
      </div>
    </form>
  </div>
</section>

        </div>
      </main>
    </div>
  );
}

export default PenghuniDashboard;