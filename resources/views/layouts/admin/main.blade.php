<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    
    <!-- CSRF Token untuk AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/templates/admin/modules/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/templates/admin/modules/fontawesome/css/all.min.css') }}">

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- ✅ TAMBAHAN: Animate.css untuk animasi SweetAlert -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <!-- CSS Libraries -->
    @stack('styles')

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/templates/admin/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/templates/admin/css/components.css') }}">
    
    <!-- Start GA -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-94034622-3"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'UA-94034622-3');
    </script>

    <title>@yield('title') - {{ config('app.name', 'PAMSIMAS') }}</title>
</head>
<body>
    @include('sweetalert::alert')

    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            @include('layouts.admin.navbar')
            @include('layouts.admin.sidebar')

            {{-- ✅ NOTIFIKASI SESSION (DIPERBAIKI & DITAMBAH) --}}
            @if(session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: '<span style="color:#046FD3;">Berhasil!</span>',
                        html: '{{ session("success") }}',
                        showConfirmButton: true,
                        confirmButtonColor: '#046FD3',
                        timer: 5000,
                        timerProgressBar: true,
                        customClass: {
                            title: 'swal2-title-custom',
                            popup: 'animate__animated animate__fadeIn animate__fast'
                        }
                    });
                });
            </script>
            @endif

            @if(session('error'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: '<span style="color:#dc3545;">Gagal!</span>',
                        html: '{{ session("error") }}',
                        showConfirmButton: true,
                        confirmButtonColor: '#dc3545',
                        timer: 5000,
                        timerProgressBar: true,
                        customClass: {
                            popup: 'animate__animated animate__shakeX animate__fast'
                        }
                    });
                });
            </script>
            @endif

            {{-- ✅ TAMBAHAN: Notifikasi Warning --}}
            @if(session('warning'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'warning',
                        title: '<span style="color:#ff9800;">Perhatian!</span>',
                        html: '{{ session("warning") }}',
                        showConfirmButton: true,
                        confirmButtonColor: '#ff9800',
                        timer: 5000,
                        timerProgressBar: true,
                        customClass: {
                            popup: 'animate__animated animate__fadeIn animate__fast'
                        }
                    });
                });
            </script>
            @endif

            {{-- ✅ TAMBAHAN: Notifikasi Info --}}
            @if(session('info'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'info',
                        title: '<span style="color:#046FD3;">Informasi</span>',
                        html: '{{ session("info") }}',
                        showConfirmButton: true,
                        confirmButtonColor: '#046FD3',
                        timer: 5000,
                        timerProgressBar: true,
                        customClass: {
                            popup: 'animate__animated animate__fadeIn animate__fast'
                        }
                    });
                });
            </script>
            @endif
            {{-- ✅ AKHIR NOTIFIKASI --}}

            @yield('content')

            @include('layouts.admin.footer')
        </div>
    </div>

    <!-- General JS Scripts - jQuery HARUS PERTAMA -->
    @include('layouts.admin.script')
    
    <!-- SweetAlert2 JS - Setelah jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Global AJAX Setup -->
    <script>
        // Setup AJAX dengan CSRF token otomatis
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        {{-- Global AJAX Error Handler --}}
        $(document).ajaxError(function(event, jqxhr, settings, thrownError) {
            if (jqxhr.status === 419) {
                Swal.fire({
                    icon: 'error',
                    title: 'Session Expired',
                    text: 'Sesi Anda telah berakhir. Silakan refresh halaman.',
                    confirmButtonColor: '#dc3545',
                    allowOutsideClick: false
                }).then(() => {
                    location.reload();
                });
            }
        });

        // Debug mode - hapus di production
        console.log('jQuery version:', $.fn.jquery);
        console.log('Bootstrap version:', $.fn.tooltip.Constructor.VERSION);
        console.log('SweetAlert2 loaded');
    </script>
    
    <!-- Stack Scripts - untuk script khusus halaman -->
    @stack('scripts')
</body>
</html>
