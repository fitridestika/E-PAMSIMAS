<!-- Navbar -->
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
        <!-- User Dropdown -->
        <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user text-white position-relative">
                <div class="position-relative d-inline-block">
                    <img alt="image" src="{{ asset('assets/templates/admin/img/avatar/avatar-1.png') }}"
                        class="rounded-circle mr-1" style="border: 2px solid #fff; width:40px; height:40px;">
                    <span class="status-indicator bg-success"></span>
                </div>
                <div class="d-sm-none d-lg-inline-block">Administrator</div>
            </a>
            <div class="dropdown-menu dropdown-menu-right" style="background-color: #e6f7ff; border: 1px solid #0099cc;">
                
                {{-- ✅ MENU PROFIL ADMIN (BARU) --}}
                <a href="javascript:void(0)" onclick="showProfileModal()" class="dropdown-item has-icon text-primary">
                    <i class="fas fa-user-circle"></i> Profil Admin
                </a>
                
                <div class="dropdown-divider"></div>
                
                <!-- Menu Ganti Password -->
                <a href="javascript:void(0)" onclick="showChangePasswordModal()" class="dropdown-item has-icon text-info">
                    <i class="fas fa-key"></i> Ganti Password
                </a>
                
                {{-- ✅ MENU BACKUP --}}
                <div class="dropdown-divider"></div>
                
                <a href="javascript:void(0)" onclick="confirmBackup()" class="dropdown-item has-icon text-primary">
                    <i class="fas fa-database"></i> Backup Database
                </a>
                
                <a href="{{ route('admin.backup.download') }}" class="dropdown-item has-icon text-success">
                    <i class="fas fa-download"></i> Download Backup
                </a>
                {{-- ✅ AKHIR MENU BACKUP --}}
                
                <div class="dropdown-divider"></div>
                <a href="javascript:void(0)" onclick="confirmLogout()" class="dropdown-item has-icon text-danger">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </a>
            </div>
        </li>
    </ul>
</nav>

<!-- CSS Status Bulatan & SweetAlert2 Custom -->
<style>
.status-indicator {
    position: absolute;
    bottom: 2px;
    right: 2px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid white;
}
.bg-success {
    background-color: #28a745 !important;
}
.swal2-title-custom { 
    font-size: 19px!important; 
    font-weight: 700; 
    color: #046FD3; 
}
.swal2-popup { 
    border-radius:16px!important; 
}
.dropdown-menu {
    animation: slideDown 0.3s ease-out;
}
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<!-- Tanggal & Jam Script -->
<script>
function updateTanggalJam() {
    const hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const now = new Date();
    const tanggal = `${hari[now.getDay()]}, ${now.getDate()} ${bulan[now.getMonth()]} ${now.getFullYear()}`;
    const jam = now.toLocaleTimeString('id-ID');
    document.getElementById('tanggal').textContent = tanggal;
    document.getElementById('jam').textContent = jam;
}
setInterval(updateTanggalJam, 1000);
updateTanggalJam();
</script>

<!-- SweetAlert2 + Modal Ganti Password + Backup + Profil -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// ✅ Function PROFIL ADMIN MODAL (BARU!)
function showProfileModal() {
    Swal.fire({
        title: '<span style="color:#046FD3;font-weight:700;font-size:19px;"><i class="fas fa-user-circle" style="font-size:28px;"></i></span><br><span style="color:#046FD3; font-size:18px; font-weight:700;">Profil Administrator</span>',
        html: `
            <div style="text-align:left;max-width:280px;margin:0 auto;">
                <div style="background:#e6f7ff;padding:15px;border-radius:12px;margin-bottom:15px;border-left:4px solid #046FD3;">
                    <div style="margin-bottom:10px;">
                        <i class="fas fa-user" style="color:#046FD3;width:20px;"></i>
                        <span style="font-weight:600;color:#333;">Nama:</span>
                        <br>
                        <span style="margin-left:26px;color:#555;">{{ Auth::guard('admin')->user()->nama ?? 'Administrator' }}</span>
                    </div>
                    <div style="margin-bottom:10px;">
                        <i class="fas fa-envelope" style="color:#046FD3;width:20px;"></i>
                        <span style="font-weight:600;color:#333;">Email:</span>
                        <br>
                        <span style="margin-left:26px;color:#555;">{{ Auth::guard('admin')->user()->email ?? '-' }}</span>
                    </div>
                    <div style="margin-bottom:10px;">
                        <i class="fas fa-id-badge" style="color:#046FD3;width:20px;"></i>
                        <span style="font-weight:600;color:#333;">Username:</span>
                        <br>
                        <span style="margin-left:26px;color:#555;">{{ Auth::guard('admin')->user()->username ?? 'admin' }}</span>
                    </div>
                    <div>
                        <i class="fas fa-shield-alt" style="color:#046FD3;width:20px;"></i>
                        <span style="font-weight:600;color:#333;">Role:</span>
                        <br>
                        <span style="margin-left:26px;color:#555;">Administrator</span>
                    </div>
                </div>
                <div style="text-align:center;font-size:12px;color:#666;">
                    <i class="fas fa-clock"></i> Login terakhir: {{ now()->format('d M Y, H:i') }} WIB
                </div>
            </div>
        `,
        icon: false,
        width: 380,
        showCancelButton: false,
        confirmButtonText: '<i class="fas fa-times"></i> Tutup',
        confirmButtonColor: '#046FD3',
        customClass: {
            popup: 'animate__animated animate__fadeIn animate__fast',
            title: 'swal2-title-custom'
        }
    });
}

// Function Ganti Password
function showChangePasswordModal() {
  Swal.fire({
    title: '<span style="color:#046FD3;font-weight:700;font-size:19px;"><i class="fas fa-shield-alt" style="font-size:28px;"></i></span><br><span style="color:#046FD3; font-size:18px; font-weight:700;">Ganti Password Admin</span>',
    html: `
      <div style="max-width:230px;margin:0 auto;">
        <div style="margin-bottom:13px;">
          <input type="password" id="currentPassword" class="swal2-input" 
              style="width:210px;border-radius:10px;border:2px solid #bfdcff;box-shadow:0 2px 8px #def4ff;font-size:15px;padding:10px 12px;margin-bottom:8px;"
              placeholder="Password lama">
        </div>
        <div style="margin-bottom:13px;">
          <input type="password" id="newPassword" class="swal2-input" 
              style="width:210px;border-radius:10px;border:2px solid #b9f5d1;box-shadow:0 2px 10px #eafff2;font-size:15px;padding:10px 12px;margin-bottom:8px;"
              placeholder="Password baru">
        </div>
        <div>
          <input type="password" id="confirmPassword" class="swal2-input" 
              style="width:210px;border-radius:10px;border:2px solid #ffd9b9;box-shadow:0 2px 10px #fff6e2;font-size:15px;padding:10px 12px;"
              placeholder="Ulangi password">
        </div>
      </div>
      <div style="margin-top:16px;font-size:12px;color:#046FD3;font-weight:500;text-align:center;">
        <i class="fas fa-info-circle"></i> Password minimal 8 karakter dan rahasiakan password Anda
      </div>
    `,
    iconHtml: '<i class="fas fa-info-circle" style="color:#2396ef;font-size:38px;"></i>',
    icon: false,
    width: 360,
    showCancelButton: true,
    confirmButtonText: '<i class="fas fa-sync-alt"></i> Ganti Password',
    cancelButtonText: '<i class="fas fa-times"></i> Batal',
    confirmButtonColor: '#046FD3',
    cancelButtonColor: '#bbb',
    focusConfirm: false,
    customClass: {
      popup: 'animate__animated animate__fadeIn animate__fast',
      title: 'swal2-title-custom'
    },
    preConfirm: () => {
      const curr = document.getElementById('currentPassword').value;
      const baru = document.getElementById('newPassword').value;
      const konfirmasi = document.getElementById('confirmPassword').value;
      if (!curr || !baru || !konfirmasi) {
        Swal.showValidationMessage('Semua kolom wajib diisi');
        return false;
      }
      if (baru.length < 8) {
        Swal.showValidationMessage('Password baru minimal 8 karakter');
        return false;
      }
      if (baru !== konfirmasi) {
        Swal.showValidationMessage('Konfirmasi password tidak cocok');
        return false;
      }
      return { curr, baru, konfirmasi };
    }
  }).then((result) => {
    if (result.isConfirmed && result.value) {
      fetch('{{ route("admin.change.password") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
          current_password: result.value.curr,
          new_password: result.value.baru,
          new_password_confirmation: result.value.konfirmasi
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          Swal.fire({
            icon: 'success',
            title: '<span style="color:#046FD3;">Berhasil!</span>',
            text: data.message,
            showConfirmButton: true,
            confirmButtonColor: '#046FD3',
            width: 260,
            customClass: {title:'swal2-title-custom'}
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: data.message,
            showConfirmButton: true,
            confirmButtonColor: '#dc3545',
            width: 260,
            customClass: {title:'swal2-title-custom'}
          });
        }
      })
      .catch(() => Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'Terjadi kesalahan koneksi.',
        showConfirmButton: true,
        confirmButtonColor: '#dc3545',
        width: 260,
        customClass: {title:'swal2-title-custom'}
      }));
    }
  });
}

// Function Konfirmasi Backup
function confirmBackup() {
    Swal.fire({
        title: '<span style="color:#046FD3;font-weight:700;font-size:19px;"><i class="fas fa-database" style="font-size:28px;"></i></span><br><span style="color:#046FD3; font-size:18px; font-weight:700;">Backup Database</span>',
        html: `
            <div style="text-align:center;margin-top:15px;">
                <p style="font-size:14px;color:#555;">Apakah Anda yakin ingin membuat backup database sekarang?</p>
                <div style="background:#e6f7ff;padding:12px;border-radius:10px;margin-top:12px;border-left:4px solid #046FD3;">
                    <i class="fas fa-info-circle" style="color:#046FD3;"></i>
                    <span style="font-size:12px;color:#046FD3;font-weight:500;">
                        Proses memakan waktu beberapa detik
                    </span>
                </div>
            </div>
        `,
        icon: false,
        width: 360,
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-database"></i> Ya, Backup Sekarang',
        cancelButtonText: '<i class="fas fa-times"></i> Batal',
        confirmButtonColor: '#046FD3',
        cancelButtonColor: '#bbb',
        reverseButtons: true,
        customClass: {
            popup: 'animate__animated animate__fadeIn animate__fast',
            title: 'swal2-title-custom'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: '<span style="color:#046FD3;">Membuat Backup...</span>',
                html: '<i class="fas fa-circle-notch fa-spin" style="font-size:48px;color:#046FD3;"></i><br><p style="margin-top:15px;color:#555;">Mohon tunggu sebentar</p>',
                showConfirmButton: false,
                allowOutsideClick: false,
                allowEscapeKey: false,
                customClass: {title:'swal2-title-custom'}
            });
            window.location.href = '{{ route("admin.backup.create") }}';
        }
    });
    return false;
}

// Function Logout
function confirmLogout() {
    Swal.fire({
        title: 'Konfirmasi Keluar',
        text: 'Apakah Anda yakin ingin keluar dari sistem?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-sign-out-alt"></i> Ya, Keluar',
        cancelButtonText: '<i class="fas fa-times"></i> Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Logging out...',
                text: 'Mohon tunggu sebentar',
                icon: 'info',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            setTimeout(() => {
                window.location.href = '{{ route("admin.logout") }}';
            }, 1000);
        }
    });
}
</script>
