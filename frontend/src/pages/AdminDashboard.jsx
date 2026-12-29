import { useEffect, useState } from 'react'
import './AdminDashboard.css'

function AdminDashboard() {
  const [rooms, setRooms] = useState([])
  const [rentals, setRentals] = useState([])
  const [payments, setPayments] = useState([])
  const [complaints, setComplaints] = useState([])
  const [showPaymentForm, setShowPaymentForm] = useState(false)
  const [editingPayment, setEditingPayment] = useState(null)
  const [penghuni, setPenghuni] = useState([])
  const [kamarTersedia, setKamarTersedia] = useState([])
  const [showRentalForm, setShowRentalForm] = useState(false)
  const [editingRental, setEditingRental] = useState(null)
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

        const [
        roomResponse,
        rentalResponse,
        paymentResponse,
        penghuniResponse,
        kamarTersediaResponse,
        complaintResponse,
      ] = await Promise.all([
        fetch('http://localhost:8000/api/rooms', { headers }),
        fetch('http://localhost:8000/api/rentals', { headers }),
        fetch('http://localhost:8000/api/payments', { headers }),
        fetch('http://localhost:8000/api/penghuni', { headers }),
        fetch('http://localhost:8000/api/kamar-tersedia', { headers }),
        fetch('http://localhost:8000/api/complaints', { headers }),
      ])

        if (
          !roomResponse.ok ||
          !rentalResponse.ok ||
          !paymentResponse.ok ||
          !penghuniResponse.ok ||
          !kamarTersediaResponse.ok ||
          !complaintResponse.ok
        ) {
          throw new Error('Gagal mengambil data dashboard')
        }

        const roomData = await roomResponse.json()
        const rentalData = await rentalResponse.json()
        const paymentData = await paymentResponse.json()
        const penghuniData = await penghuniResponse.json()
        const kamarTersediaData = await kamarTersediaResponse.json()
        const complaintData = await complaintResponse.json()

        setRooms(roomData.data || [])
        setRentals(rentalData.data || [])
        setPayments(paymentData.data || [])
        setPenghuni(penghuniData.data || [])
        setKamarTersedia(kamarTersediaData.data || [])
        setComplaints(complaintData.data || [])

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

  const handleUploadRoomPhoto = async (roomId, photo) => {
    if (!photo) return

    const token = localStorage.getItem('token')

    const formData = new FormData()
    formData.append('foto', photo)

    const response = await fetch(
      `http://localhost:8000/api/rooms/${roomId}/photo`,
      {
        method: 'POST',
        headers: {
          Authorization: `Bearer ${token}`,
        },
        body: formData,
      }
    )

    const result = await response.json()

    if (!response.ok) {
      throw new Error(result.message || 'Gagal mengunggah foto kamar')
    }
  }

  const handleAddRoom = async (e) => {
    e.preventDefault()

    const form = e.target

    const photo = form.foto.files[0]

    const roomData = {
      nomor_kamar: form.nomor_kamar.value,
      nama_kamar: form.nama_kamar.value,
      harga_sewa: Number(form.harga_sewa.value),
      fasilitas: form.fasilitas.value,
      status: form.status.value,
    }

    try {
      const token = localStorage.getItem('token')

      const isEditing = editingRoom !== null

      const response = await fetch(
        isEditing
          ? `http://localhost:8000/api/rooms/${editingRoom.id}`
          : 'http://localhost:8000/api/rooms',
        {
          method: isEditing ? 'PUT' : 'POST',
          headers: {
            'Content-Type': 'application/json',
            Authorization: `Bearer ${token}`,
          },
          body: JSON.stringify(roomData),
        }
      )

      const responseText = await response.text()

      let result

      try {
        result = JSON.parse(responseText)
      } catch {
        throw new Error('Terjadi kesalahan pada respons backend PHP.')
      }

      if (!response.ok) {
        throw new Error(result.message || 'Gagal menyimpan data kamar')
      }

      // Upload foto kamar jika admin memilih foto
      if (photo) {
        const roomId = isEditing
          ? editingRoom.id
          : result.data.id

        await handleUploadRoomPhoto(roomId, photo)
      }

      if (photo) {
        const roomId = isEditing
          ? editingRoom.id
          : result.data?.id

        if (!roomId) {
          throw new Error('ID kamar tidak ditemukan untuk upload foto')
        }

        await handleUploadRoomPhoto(roomId, photo)
      }

      alert(
        isEditing
          ? 'Data kamar berhasil diperbarui!'
          : 'Kamar berhasil ditambahkan!'
      )

      setShowRoomForm(false)
      setEditingRoom(null)

      window.location.reload()

    } catch (err) {
      alert(err.message)
    }
  }

  const handleDeleteRoom = async (id) => {
    const confirmDelete = window.confirm(
      'Apakah kamu yakin ingin menghapus kamar ini?'
    )

    if (!confirmDelete) return

    try {
      const token = localStorage.getItem('token')

      const response = await fetch(
        `http://localhost:8000/api/rooms/${id}`,
        {
          method: 'DELETE',
          headers: {
            Authorization: `Bearer ${token}`,
          },
        }
      )

      const result = await response.json()

      if (!response.ok) {
        throw new Error(result.message || 'Gagal menghapus kamar')
      }

      alert('Kamar berhasil dihapus!')

      window.location.reload()

    } catch (err) {
      alert(err.message)
    }
  }

  const handleEditRental = (rental) => {
    setEditingRental(rental)
    setShowRentalForm(true)
  }

  const handleSaveRental = async (e) => {
    e.preventDefault()

    const form = e.target

    const rentalData = {
      user_id: Number(form.user_id.value),
      room_id: Number(form.room_id.value),
      tanggal_mulai: form.tanggal_mulai.value,
      tanggal_selesai: form.tanggal_selesai.value || null,
      status: form.status.value,
    }

    try {
      const token = localStorage.getItem('token')
      const isEditing = editingRental !== null

      const response = await fetch(
        isEditing
          ? `http://localhost:8000/api/rentals/${editingRental.id}`
          : 'http://localhost:8000/api/rentals',
        {
          method: isEditing ? 'PUT' : 'POST',
          headers: {
            'Content-Type': 'application/json',
            Authorization: `Bearer ${token}`,
          },
          body: JSON.stringify(rentalData),
        }
      )

      const result = await response.json()

      if (!response.ok) {
        throw new Error(result.message || 'Gagal menyimpan penyewaan')
      }

      alert(
        isEditing
          ? 'Data penyewaan berhasil diperbarui!'
          : 'Penyewaan berhasil ditambahkan!'
      )

      setShowRentalForm(false)
      setEditingRental(null)

      window.location.reload()

    } catch (err) {
      alert(err.message)
    }
  }

  const handleDeleteRental = async (id) => {
    const confirmDelete = window.confirm(
      'Apakah kamu yakin ingin menghapus data penyewaan ini?'
    )

    if (!confirmDelete) return

    try {
      const token = localStorage.getItem('token')

      const response = await fetch(
        `http://localhost:8000/api/rentals/${id}`,
        {
          method: 'DELETE',
          headers: {
            Authorization: `Bearer ${token}`,
          },
        }
      )

      const result = await response.json()

      if (!response.ok) {
        throw new Error(result.message || 'Gagal menghapus penyewaan')
      }

      alert('Data penyewaan berhasil dihapus!')

      window.location.reload()

    } catch (err) {
      alert(err.message)
    }
  }

  const handleSavePayment = async (e) => {
    e.preventDefault()

    const form = e.target

    const paymentData = {
      rental_id: Number(form.rental_id.value),
      tanggal_pembayaran: form.tanggal_pembayaran.value,
      jumlah: Number(form.jumlah.value),
      metode_pembayaran: form.metode_pembayaran.value,
      bukti_pembayaran: form.bukti_pembayaran.value || null,
      status: form.status.value,
    }

    try {
      const token = localStorage.getItem('token')
      const isEditing = editingPayment !== null

      const response = await fetch(
        isEditing
          ? `http://localhost:8000/api/payments/${editingPayment.id}`
          : 'http://localhost:8000/api/payments',
        {
          method: isEditing ? 'PUT' : 'POST',
          headers: {
            'Content-Type': 'application/json',
            Authorization: `Bearer ${token}`,
          },
          body: JSON.stringify(paymentData),
        }
      )

      const result = await response.json()

      if (!response.ok) {
        throw new Error(result.message || 'Gagal menyimpan pembayaran')
      }

      alert(
        isEditing
          ? 'Pembayaran berhasil diperbarui!'
          : 'Pembayaran berhasil ditambahkan!'
      )

      setShowPaymentForm(false)
      setEditingPayment(null)

      window.location.reload()
    } catch (err) {
      alert(err.message)
    }
  }

const handleEditPayment = (payment) => {
  setEditingPayment(payment)
  setShowPaymentForm(true)
}

const handleDeletePayment = async (id) => {
  const confirmDelete = window.confirm(
    'Apakah kamu yakin ingin menghapus pembayaran ini?'
  )

  if (!confirmDelete) return

  try {
    const token = localStorage.getItem('token')

    const response = await fetch(
      `http://localhost:8000/api/payments/${id}`,
      {
        method: 'DELETE',
        headers: {
          Authorization: `Bearer ${token}`,
        },
      }
    )

    const result = await response.json()

    if (!response.ok) {
      throw new Error(result.message || 'Gagal menghapus pembayaran')
    }

    alert('Pembayaran berhasil dihapus!')

    window.location.reload()
  } catch (err) {
    alert(err.message)
  }
}
  const handleUpdateComplaintStatus = async (complaint, newStatus) => {
    try {
      const token = localStorage.getItem('token')

      const response = await fetch(
        `http://localhost:8000/api/complaints/${complaint.id}`,
        {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            Authorization: `Bearer ${token}`,
          },
          body: JSON.stringify({
            judul_keluhan: complaint.judul_keluhan,
            deskripsi: complaint.deskripsi,
            status: newStatus,
          }),
        }
      )

      const result = await response.json()

      if (!response.ok) {
        throw new Error(result.message || 'Gagal memperbarui status pengaduan')
      }

      alert('Status pengaduan berhasil diperbarui!')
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
                      <label>Foto Kamar (JPG/JPEG, maksimal 5 MB)</label>
                      <input
                        type="file"
                        name="foto"
                        accept=".jpg,.jpeg,image/jpeg"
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
                    <th>Foto Kamar</th>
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

                        <td>
                          <img
                            src={`http://localhost:8000/uploads/rooms/room_${room.id}.jpg`}
                            alt={room.nama_kamar}
                            className="room-thumbnail"
                            onError={(e) => {
                              e.target.src = 'https://placehold.co/100x75?text=No+Image'
                            }}
                          />
                        </td>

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

                            <button
                              className="delete-button"
                              onClick={() => handleDeleteRoom(room.id)}
                            >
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

          <section id="rentals" className="data-section">

            <div className="room-section-header">
              <div className="section-heading">
                <h2>Manajemen Penyewaan</h2>
                <p>Kelola data penyewaan kamar KostMate</p>
              </div>

              <button
                className="add-room-button"
                onClick={() => {
                  setEditingRental(null)
                  setShowRentalForm(true)
                }}
              >
                + Tambah Penyewaan
              </button>
            </div>

            {showRentalForm && (
              <div className="room-form-container">
                <h3>
                  {editingRental ? 'Edit Data Penyewaan' : 'Tambah Penyewaan Baru'}
                </h3>

                <form onSubmit={handleSaveRental}>

                  <div className="form-group">
                    <label>Nama Penghuni</label>
                    <select
                      name="user_id"
                      defaultValue={editingRental?.user_id || ''}
                      required
                    >
                      <option value="">Pilih Penghuni</option>
                      {penghuni.map((item) => (
                        <option key={item.id} value={item.id}>
                          {item.nama}
                        </option>
                      ))}
                    </select>
                  </div>

                  <div className="form-group">
                    <label>Nomor Kamar</label>
                    <select
                      name="room_id"
                      defaultValue={editingRental?.room_id || ''}
                      required
                    >
                      <option value="">Pilih Kamar</option>
                      {[
                        ...kamarTersedia,
                        ...(editingRental &&
                        !kamarTersedia.some(
                          (room) => Number(room.id) === Number(editingRental.room_id)
                        )
                          ? [{
                              id: editingRental.room_id,
                              nomor_kamar: editingRental.nomor_kamar,
                              nama_kamar: editingRental.nama_kamar,
                            }]
                          : []),
                      ]
                        .map((room) => (
                          <option key={room.id} value={room.id}>
                            {room.nomor_kamar} - {room.nama_kamar}
                          </option>
                        ))}
                    </select>
                  </div>

                  <div className="form-group">
                    <label>Tanggal Mulai</label>
                    <input
                      type="date"
                      name="tanggal_mulai"
                      defaultValue={editingRental?.tanggal_mulai || ''}
                      required
                    />
                  </div>

                  <div className="form-group">
                    <label>Tanggal Selesai</label>
                    <input
                      type="date"
                      name="tanggal_selesai"
                      defaultValue={editingRental?.tanggal_selesai || ''}
                    />
                  </div>

                  <div className="form-group">
                    <label>Status Penyewaan</label>
                    <select
                      name="status"
                      defaultValue={editingRental?.status || 'menunggu'}
                      required
                    >
                      <option value="menunggu">Menunggu</option>
                      <option value="aktif">Aktif</option>
                      <option value="selesai">Selesai</option>
                      <option value="ditolak">Ditolak</option>
                    </select>
                  </div>

                  <div className="form-actions">
                    <button type="submit">
                      {editingRental ? 'Simpan Perubahan' : 'Simpan Penyewaan'}
                    </button>

                    <button
                      type="button"
                      onClick={() => {
                        setShowRentalForm(false)
                        setEditingRental(null)
                      }}
                    >
                      Batal
                    </button>
                  </div>

                </form>
              </div>
            )}
        
            <div className="table-container">
              <table>
                <thead>
                  <tr>
                    <th>No.</th>
                    <th>Nama Penghuni</th>
                    <th>Nomor Kamar</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                </thead>

                <tbody>
                  {rentals.length > 0 ? (
                    rentals.map((rental, index) => (
                      <tr key={rental.id}>
                        <td>{index + 1}</td>
                        <td>{rental.nama_penghuni}</td>
                        <td>{rental.nomor_kamar}</td>
                        <td>{rental.tanggal_mulai}</td>
                        <td>{rental.tanggal_selesai || '-'}</td>

                        <td>
                          <span className={`room-status ${rental.status}`}>
                            {rental.status}
                          </span>
                        </td>

                        <td>
                          <button
                            className="edit-button"
                            onClick={() => handleEditRental(rental)}
                          >
                            Edit
                          </button>

                          <button
                            className="delete-button"
                            onClick={() => handleDeleteRental(rental.id)}
                          >
                            Hapus
                          </button>
                        </td>
                      </tr>
                    ))
                  ) : (
                    <tr>
                      <td colSpan="7">Belum ada data penyewaan.</td>
                    </tr>
                  )}
                </tbody>
              </table>
</div>
          </section>

          <section id="payments" className="data-section">

            <div className="room-section-header">
              <div className="section-heading">
                <h2>Manajemen Pembayaran</h2>
                <p>Kelola transaksi pembayaran penghuni KostMate</p>
              </div>

              <button
                className="add-room-button"
                onClick={() => {
                  setEditingPayment(null)
                  setShowPaymentForm(true)
                }}
              >
                + Tambah Pembayaran
              </button>
            </div>

            {showPaymentForm && (
              <div className="room-form-container">
                <h3>
                  {editingPayment ? 'Edit Pembayaran' : 'Tambah Pembayaran Baru'}
                </h3>

                <form onSubmit={handleSavePayment}>

                  <div className="form-group">
                    <label>ID Penyewaan</label>
                    <select
                      name="rental_id"
                      defaultValue={editingPayment?.rental_id || ''}
                      required
                    >
                      <option value="">Pilih Penyewaan</option>
                      {rentals.map((rental) => (
                        <option key={rental.id} value={rental.id}>
                          ID {rental.id} - {rental.nama_penghuni} ({rental.nomor_kamar})
                        </option>
                      ))}
                    </select>
                  </div>

                  <div className="form-group">
                    <label>Tanggal Pembayaran</label>
                    <input
                      type="date"
                      name="tanggal_pembayaran"
                      defaultValue={editingPayment?.tanggal_pembayaran || ''}
                      required
                    />
                  </div>

                  <div className="form-group">
                    <label>Jumlah Pembayaran</label>
                    <input
                      type="number"
                      name="jumlah"
                      defaultValue={editingPayment?.jumlah || ''}
                      placeholder="Contoh: 500000"
                      min="1"
                      required
                    />
                  </div>

                  <div className="form-group">
                    <label>Metode Pembayaran</label>
                    <select
                      name="metode_pembayaran"
                      defaultValue={editingPayment?.metode_pembayaran || ''}
                      required
                    >
                      <option value="">Pilih Metode</option>
                      <option value="transfer">Transfer</option>
                      <option value="tunai">Tunai</option>
                      <option value="e-wallet">E-Wallet</option>
                    </select>
                  </div>

                  <div className="form-group">
                    <label>Bukti Pembayaran</label>
                    <input
                      type="text"
                      name="bukti_pembayaran"
                      defaultValue={editingPayment?.bukti_pembayaran || ''}
                      placeholder="Masukkan nama atau URL bukti pembayaran"
                    />
                  </div>

                  <div className="form-group">
                    <label>Status Pembayaran</label>
                    <select
                      name="status"
                      defaultValue={editingPayment?.status || 'menunggu'}
                      required
                    >
                      <option value="menunggu">Menunggu</option>
                      <option value="berhasil">Berhasil</option>
                      <option value="ditolak">Ditolak</option>
                    </select>
                  </div>

                  <div className="form-actions">
                    <button type="submit">
                      {editingPayment ? 'Simpan Perubahan' : 'Simpan Pembayaran'}
                    </button>

                    <button
                      type="button"
                      onClick={() => {
                        setShowPaymentForm(false)
                        setEditingPayment(null)
                      }}
                    >
                      Batal
                    </button>
                  </div>

                </form>
              </div>
            )}

            <div className="table-container">
              <table>
                <thead>
                  <tr>
                    <th>No.</th>
                    <th>ID Penyewaan</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                  </tr>
                </thead>

                <tbody>
                  {payments.length > 0 ? (
                    payments.map((payment, index) => (
                      <tr key={payment.id}>
                        <td>{index + 1}</td>
                        <td>{payment.rental_id}</td>
                        <td>{payment.tanggal_pembayaran}</td>
                        <td>{formatRupiah(payment.jumlah)}</td>
                        <td>{payment.metode_pembayaran}</td>

                        <td>
                          <span className={`room-status ${payment.status}`}>
                            {payment.status}
                          </span>
                        </td>

                        <td>
                          <button
                            className="edit-button"
                            onClick={() => handleEditPayment(payment)}
                          >
                            Edit
                          </button>

                          <button
                            className="delete-button"
                            onClick={() => handleDeletePayment(payment.id)}
                          >
                            Hapus
                          </button>
                        </td>
                      </tr>
                    ))
                  ) : (
                    <tr>
                      <td colSpan="7">Belum ada data pembayaran.</td>
                    </tr>
                  )}
                </tbody>
              </table>
            </div>
          
          </section>
          <section id="complaints" className="data-section">
            <div className="room-section-header">
              <div className="section-heading">
                <h2>Manajemen Pengaduan</h2>
                <p>Daftar pengaduan yang disampaikan oleh penghuni</p>
              </div>
            </div>

            <div className="table-container">
              <table>
                <thead>
                  <tr>
                    <th>No.</th>
                    <th>ID Penghuni</th>
                    <th>ID Penyewaan</th>
                    <th>Judul Pengaduan</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Tanggal Pengaduan</th>
                  </tr>
                </thead>

                <tbody>
                  {complaints.length > 0 ? (
                    complaints.map((complaint, index) => (
                      <tr key={complaint.id}>
                        <td>{index + 1}</td>
                        <td>{complaint.user_id}</td>
                        <td>{complaint.rental_id}</td>
                        <td>{complaint.judul_keluhan}</td>
                        <td>{complaint.deskripsi}</td>
                        <td>
                          <select
                            value={complaint.status}
                            onChange={(e) =>
                              handleUpdateComplaintStatus(complaint, e.target.value)
                            }
                          >
                            <option value="baru">Baru</option>
                            <option value="diproses">Diproses</option>
                            <option value="selesai">Selesai</option>
                          </select>
                        </td>
                        <td>{complaint.created_at}</td>
                      </tr>
                    ))
                  ) : (
                    <tr>
                      <td colSpan="7">Belum ada pengaduan dari penghuni.</td>
                    </tr>
                  )}
                </tbody>
              </table>
            </div>

          </section>
        </section>
      </main>
    </div>
  )
}

export default AdminDashboard