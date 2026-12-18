function AdminDashboard() {
  const user = JSON.parse(localStorage.getItem('user'));

  const handleLogout = () => {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    window.location.reload();
  };

  return (
    <div>
      <h1>Dashboard Admin</h1>
      <h2>Selamat datang, {user?.nama}!</h2>
      <p>Anda login sebagai Admin KostMate.</p>

      <button onClick={handleLogout}>
        Logout
      </button>
    </div>
  );
}

export default AdminDashboard;