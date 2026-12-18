import { useEffect, useState } from 'react'
import './AdminDashboard.css'

function AdminDashboard() {
  const [rooms, setRooms] = useState([])
  const [rentals, setRentals] = useState([])
  const [payments, setPayments] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')
  const [showRoomForm, setShowRoomForm] = useState(false)
  const [editingRoom, setEditingRoom] = useState(null)
  const user = JSON.parse(localStorage.getItem('user'))

  useEffect(() => {
    const fetchDashboardData = async () => {
      try {
        const token = localStorage.getItem('token')

        const headers = {
          Authorization: `Bearer ${token}`,
        }

        const [roomResponse, rentalResponse, paymentResponse] =
          await Promise.all([
            fetch('http://localhost:8000/api/rooms', { headers }),
            fetch('http://localhost:8000/api/rentals', { headers }),
            fetch('http://localhost:8000/api/payments', { headers }),
          ])

        if (!roomResponse.ok || !rentalResponse.ok || !paymentResponse.ok) {
          throw new Error('Gagal mengambil data dashboard')
        }

        const roomData = await roomResponse.json()
        const rentalData = await rentalResponse.json()
        const paymentData = await paymentResponse.json()

        setRooms(roomData.data || [])
        setRentals(rentalData.data || [])
        setPayments(paymentData.data || [])

      } catch (err) {
        setError(err.message)
      } finally {
        setLoading(false)
      }
    }

    fetchDashboardData()
  }, [])

  const handleEditRoom = (room) => {
    setEditingRoom(room)
    setShowRoomForm(true)
}

  const handleAddRoom = async (e) => {
  e.preventDefault()

  const form = e.target

  const newRoom = {
    nomor_kamar: form.nomor_kamar.value,
    nama_kamar: form.nama_kamar.value,
    harga_sewa: Number(form.harga_sewa.value),
    fasilitas: form.fasilitas.value,
    status: form.status.value,
  }

  try {
    const token = localStorage.getItem('token')

    const response = await fetch('http://localhost:8000/api/rooms', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Authorization: `Bearer ${token}`,
      },
      body: JSON.stringify(newRoom),
    })

    const result = await response.json()

    if (!response.ok) {
      throw new Error(result.message || 'Gagal menambahkan kamar')
    }

    setShowRoomForm(false)
    alert('Kamar berhasil ditambahkan!')

    window.location.reload()
    } catch (err) {
        alert(err.message)
    }
    }
  const handleLogout = () => {
    localStorage.removeItem('token')
    localStorage.removeItem('user')
    window.location.reload()
  }

  const formatRupiah = (amount) => {
    return new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      maximumFractionDigits: 0,
    }).format(amount)
  }

  if (loading) {
    return <div className="dashboard-loading">Memuat dashboard...</div>
  }

  if (error) {
    return <div className="dashboard-error">{error}</div>
  }

  return (
    <div className="admin-dashboard">

      <aside className="sidebar">
        <div className="sidebar-brand">
          <div className="brand-logo">K</div>
          <h2>KostMate</h2>
        </div>

        <p className="sidebar-label">MENU UTAMA</p>

        <nav className="sidebar-menu">
          <a href="#overview" className="active">Overview</a>
          <a href="#rooms">Manajemen Kamar</a>
          <a href="#rentals">Penyewaan</a>
          <a href="#payments">Pembayaran</a>
          <a href="#complaints">Pengaduan</a>
        </nav>

        <button className="logout-button" onClick={handleLogout}>
          Logout
        </button>
      </aside>

      <main className="dashboard-main">

        <header className="dashboard-header">
          <div>
            <h1>Dashboard</h1>
            <p>Selamat datang kembali, {user?.nama || 'Admin'}!</p>
          </div>

          <div className="admin-profile">
            <div className="profile-avatar">A</div>
            <div>
              <strong>{user?.nama || 'Administrator'}</strong>
              <span>Administrator</span>
            </div>
          </div>
        </header>

        <section id="overview" className="dashboard-content">

          <div className="section-heading">
            <h2>Overview</h2>
            <p>Ringkasan informasi KostMate</p>
          </div>

          <div className="stats-grid">

            <div className="stat-card">
              <span>Total Kamar</span>
              <h2>{rooms.length}</h2>
              <p>Seluruh kamar</p>
            </div>

            <div className="stat-card">
              <span>Kamar Tersedia</span>
              <h2>{rooms.filter(room => room.status === 'tersedia').length}</h2>
              <p>Siap disewakan</p>
            </div>

            <div className="stat-card">
              <span>Kamar Terisi</span>
              <h2>{rooms.filter(room => room.status === 'terisi').length}</h2>
              <p>Sedang ditempati</p>
            </div>

            <div className="stat-card">
              <span>Total Penyewaan</span>
              <h2>{rentals.length}</h2>
              <p>Data penyewaan</p>
            </div>

          </div>

          <section id="rooms" className="data-section">
            <div className="room-section-header">
                <div className="section-heading">
                <h2>Daftar Kamar</h2>
                <p>Informasi kamar KostMate</p>
                </div>

                <button
                    className="add-room-button"
                    onClick={() => {
                        setEditingRoom(null)
                        setShowRoomForm(true)
                    }}
                    >
                    + Tambah Kamar
                </button>
            </div>

            {showRoomForm && (
                <div className="room-form-container">
                    <h3>{editingRoom ? 'Edit Data Kamar' : 'Tambah Kamar Baru'}</h3>

                    <form onSubmit={handleAddRoom}>
                    <div className="form-group">
                        <label>Nomor Kamar</label>
                       <input
                            type="text"
                            name="nomor_kamar"
                            defaultValue={editingRoom?.nomor_kamar || ''}
                            placeholder="Contoh: 101"
                            required
                            />
                    </div>

                    <div className="form-group">
                        <label>Nama Kamar</label>
                        <input
                            type="text"
                            name="nama_kamar"
                            defaultValue={editingRoom?.nama_kamar || ''}
                            placeholder="Contoh: Kamar Deluxe"
                            required
                            />
                    </div>

                    <div className="form-group">
                        <label>Harga Sewa</label>
                        <input
                            type="number"
                            name="harga_sewa"
                            defaultValue={editingRoom?.harga_sewa || ''}
                            placeholder="Contoh: 1500000"
                            required
                            />
                    </div>

                    <div className="form-group">
                        <label>Fasilitas</label>
                        <textarea
                            name="fasilitas"
                            defaultValue={editingRoom?.fasilitas || ''}
                            placeholder="Contoh: AC, WiFi, kamar mandi dalam"
                            required
                            />
                    </div>

                    <div className="form-group">
                        <label>Status Kamar</label>
                        <select
                            name="status"
                            defaultValue={editingRoom?.status || 'tersedia'}
                            required
                        >
                            <option value="tersedia">Tersedia</option>
                            <option value="terisi">Terisi</option>
                            <option value="perbaikan">Perbaikan</option>
                        </select>
                    </div>

                    <div className="form-actions">
                        <button type="submit">Simpan Kamar</button>

                        <button
                            type="button"
                            onClick={() => {
                                setShowRoomForm(false)
                                setEditingRoom(null)
                            }}
                            >
                            Batal
                        </button>
                    </div>
                    </form>
                </div>
                )
            }

            <div className="table-container">
              <table>
                <thead>
                  <tr>
                    <th>No.</th>
                    <th>Nomor Kamar</th>
                    <th>Nama Kamar</th>
                    <th>Harga Sewa</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                </thead>

                <tbody>
                  {rooms.length > 0 ? (
                    rooms.map((room, index) => (
                      <tr key={room.id}>
                        <td>{index + 1}</td>
                        <td>{room.nomor_kamar}</td>
                        <td>{room.nama_kamar}</td>
                        <td>{formatRupiah(room.harga_sewa)}</td>
                        <td>{room.fasilitas}</td>
                        <td>
                          <span className={`room-status ${room.status}`}>
                            {room.status}
                          </span>
                        </td>
                        <td>
                            <button
                                className="edit-button"
                                onClick={() => handleEditRoom(room)}
                                >
                                Edit
                            </button>

                            <button className="delete-button">
                                Hapus
                            </button>
                            </td>
                      </tr>
                    ))
                  ) : (
                    <tr>
                      <td colSpan="7">Belum ada data kamar.</td>
                    </tr>
                  )}
                </tbody>
              </table>
            </div>
          </section>

          <div className="stats-grid secondary-stats" id="payments">
            <div className="stat-card">
              <span>Total Transaksi</span>
              <h2>{payments.length}</h2>
              <p>Seluruh pembayaran</p>
            </div>

            <div className="stat-card">
              <span>Total Nilai Pembayaran</span>
              <h2>
                {formatRupiah(
                  payments.reduce(
                    (total, payment) => total + Number(payment.jumlah || 0),
                    0
                  )
                )}
              </h2>
              <p>Akumulasi nominal pembayaran</p>
            </div>
          </div>

        </section>
      </main>
    </div>
  )
}

export default AdminDashboard