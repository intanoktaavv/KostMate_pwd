function PenghuniDashboard() {
  const user = JSON.parse(localStorage.getItem('user'));

  const handleLogout = () => {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    window.location.reload();
  };

  return (
    <div>
      <h1>Dashboard Penghuni</h1>
      <h2>Selamat datang, {user?.nama}!</h2>
      <p>Anda login sebagai Penghuni KostMate.</p>

      <button onClick={handleLogout}>
        Logout
      </button>
    </div>
  );
}

export default PenghuniDashboard;