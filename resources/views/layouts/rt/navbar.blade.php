<div class="navbar-bg" style="background-color: #046FD3FF;"></div>
<nav class="navbar navbar-expand-lg main-navbar" style="background-color: #046FD3FF;">
    <form class="form-inline mr-auto">
        <ul class="navbar-nav mr-3">
            <li>
                <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg text-white">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>
    </form>

    <ul class="navbar-nav ml-auto align-items-center">
        <!-- Tanggal & Jam -->
        <li class="nav-item mr-3 text-white">
            <i class="fas fa-calendar-alt"></i>
            <span id="tanggal"></span>
            <i class="fas fa-clock ml-2"></i>
            <span id="jam"></span>
        </li>

        <!-- User -->
        <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user text-white position-relative">
                <!-- Foto Profil + Status -->
                <div class="position-relative d-inline-block">
                    <img alt="image" src="{{ asset('assets/templates/admin/img/avatar/avatar-1.png') }}" 
                        class="rounded-circle mr-1" style="border: 2px solid #fff; width:40px; height:40px;">
                    <!-- Bulatan Status -->
                    <span class="status-indicator bg-success"></span>
                </div>
                <div class="d-sm-none d-lg-inline-block">Hi, Admin</div>
            </a>
            <div class="dropdown-menu dropdown-menu-right" style="background-color: #e6f7ff; border: 1px solid #0099cc;">
                <a href="{{ route('admin.logout') }}" class="dropdown-item has-icon text-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </li>
    </ul>
</nav>

<!-- CSS Status Bulatan -->
<style>
.status-indicator {
    position: absolute;
    bottom: 2px;
    right: 2px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid white; /* biar bulatannya ada border putih */
}
.bg-success {
    background-color: #28a745 !important; /* hijau */
}
</style>

<!-- Script Tanggal & Jam -->
<script>
    function updateTanggalJam() {
        const hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli',
                       'Agustus','September','Oktober','November','Desember'];

        const now = new Date();
        const tanggal = `${hari[now.getDay()]}, ${now.getDate()} ${bulan[now.getMonth()]} ${now.getFullYear()}`;
        const jam = now.toLocaleTimeString('id-ID');

        document.getElementById('tanggal').textContent = tanggal;
        document.getElementById('jam').textContent = jam;
    }

    // Update setiap 1 detik
    setInterval(updateTanggalJam, 1000);
    updateTanggalJam();
</script>
