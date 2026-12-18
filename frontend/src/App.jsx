import { useState } from 'react'
import './App.css'

import AdminDashboard from './pages/AdminDashboard'
import PenghuniDashboard from './pages/PenghuniDashboard'


function App() {
  const [showPassword, setShowPassword] = useState(false)
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState('')
  const [user, setUser] = useState(() => {
    const savedUser = localStorage.getItem('user')
    return savedUser ? JSON.parse(savedUser) : null
  })
  const handleLogin = async (e) => {
    e.preventDefault()

    setLoading(true)
    setError('')

    try {
      const response = await fetch('http://localhost:8000/api/login', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          email: email,
          password: password,
        }),
      })

      const result = await response.json()

      if (!response.ok) {
        throw new Error(result.message || 'Login gagal')
      }

      localStorage.setItem('token', result.token)
      localStorage.setItem('user', JSON.stringify(result.user))

      setUser(result.user)

    } catch (err) {
      setError(err.message)
    } finally {
      setLoading(false)
    }
  }
  if (user) {
    if (user.role === 'admin') {
      return <AdminDashboard />
    }

    if (user.role === 'penghuni') {
      return <PenghuniDashboard />
    }

  return <div>Role pengguna tidak dikenali.</div>
}
  return (
    <main className="login-page">
      <section className="visual-section">
        <nav className="brand">
          <div className="brand-logo">K</div>
          <span>KostMate</span>
        </nav>

        <div className="visual-content">
          <div className="visual-heading">
            <span className="eyebrow">SMART PROPERTY MANAGEMENT</span>
            <h1>Manage your property, effortlessly.</h1>
            <p>
              Kelola hunian, penyewaan, dan pembayaran
              dengan lebih mudah dalam satu platform.
            </p>
          </div>

          <div className="preview-card">
            <div className="preview-header">
              <div>
                <span className="preview-label">PROPERTY OVERVIEW</span>
                <h3>My Properties</h3>
              </div>
              <span className="status-badge">Active</span>
            </div>

            <div className="property-image">
              <div className="room-illustration">
                <div className="room-wall">
                  <div className="room-window"></div>
                  <div className="room-bed">
                    <div className="bed-pillow"></div>
                  </div>
                  <div className="room-table"></div>
                </div>
              </div>
            </div>

            <div className="property-info">
              <div>
                <h3>KostMate Residence</h3>
                <p>Modern Living Space</p>
              </div>
              <span className="property-icon">⌂</span>
            </div>

            <div className="preview-stats">
              <div>
                <span>Total Rooms</span>
                <strong>24</strong>
              </div>
              <div>
                <span>Occupied</span>
                <strong>18</strong>
              </div>
              <div>
                <span>Available</span>
                <strong>06</strong>
              </div>
            </div>
          </div>
        </div>

        <div className="visual-footer">
          Your Home, Managed Better.
        </div>
      </section>

      <section className="form-section">
        <div className="login-box">
          <div className="mobile-brand">
            <div className="brand-logo">K</div>
            <span>KostMate</span>
          </div>

          <div className="form-heading">
            <span className="welcome-badge">WELCOME BACK</span>
            <h2>Welcome back!</h2>
            <p>Silakan masuk untuk melanjutkan ke akun KostMate Anda.</p>
          </div>

          <form onSubmit={handleLogin}>
            <div className="input-group">
              <label>Email atau Username</label>
              <input
                type="text"
                placeholder="Masukkan email atau username"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                required
              />
            </div>

            <div className="input-group">
              <label>Password</label>
              <div className="password-wrapper">
                <input
                  type={showPassword ? 'text' : 'password'}
                  placeholder="Masukkan password"
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  required
                />
                <button
                  type="button"
                  className="toggle-password"
                  onClick={() => setShowPassword(!showPassword)}
                >
                  {showPassword ? 'Sembunyikan' : 'Lihat'}
                </button>
              </div>
            </div>

            <div className="form-options">
              <label className="remember-me">
                <input type="checkbox" />
                <span>Ingat saya</span>
              </label>
              <a href="#" onClick={(e) => e.preventDefault()}>
                Lupa password?
              </a>
            </div>

            <button
              type="submit"
              className="login-button"
              disabled={loading}
            >
              {loading ? 'Memproses...' : 'Sign In →'}
            </button>

            {error && <p className="login-error">{error}</p>}
          </form>

          <div className="form-bottom">
            <div className="divider"><span>AMAN & TERPERCAYA</span></div>
            <p>Belum memiliki akun? Hubungi administrator.</p>
          </div>
        </div>

        <div className="copyright">
          © 2026 KostMate. All rights reserved.
        </div>
      </section>
    </main>
  )
}

export default App