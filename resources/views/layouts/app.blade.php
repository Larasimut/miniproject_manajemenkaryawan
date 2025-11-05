<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('app.name', 'Manajemen Karyawan') }}</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

  <!-- Vite / Tailwind -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <!-- DataTables CSS (opsional) -->
  <link href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
  <!-- Tambahan: Font Awesome (kalau nanti butuh ikon lain) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="font-sans antialiased bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen relative overflow-x-hidden">
  <!-- Background pola geometris halus -->
  <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-30"></div>
  <div class="absolute inset-0 bg-gradient-to-t from-white/20 via-transparent to-indigo-100/10"></div>

  <!-- Navbar -->
  @include('layouts.navigation')

  <!-- Main content -->
  <main class="py-8 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="mb-6">
        @yield('header', '')
      </div>
      <div class="bg-white/80 backdrop-blur-sm shadow-2xl rounded-3xl overflow-hidden border border-white/20">
        <div class="p-6 sm:p-8">
          @yield('content')
        </div>
      </div>
    </div>
  </main>

  <!-- Footer versi baru (tanpa ikon sosmed) -->
  <footer class="bg-gradient-to-r from-gray-800 via-gray-900 to-black text-white py-8 mt-12 relative z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
      <div class="flex justify-center items-center space-x-4 mb-3">
        <i class="fas fa-building text-indigo-400 text-2xl"></i>
        <h3 class="text-lg font-semibold">Manajemen Karyawan</h3>
      </div>
      <p class="text-sm text-gray-400">
        &copy; {{ date('Y') }} {{ config('app.name', 'Manajemen Karyawan') }}.
        Created by <span class="font-semibold text-indigo-400">Laras</span> untuk efisiensi bisnis.
      </p>
    </div>
  </footer>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- jQuery + DataTables -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>

  <script>
  document.addEventListener('DOMContentLoaded', function () {
      // SweetAlert konfirmasi hapus
      document.querySelectorAll('.btn-delete').forEach(function(btn){
          btn.addEventListener('click', function(e){
              e.preventDefault();
              const form = btn.closest('form');
              Swal.fire({
                  title: 'Yakin ingin dihapus?',
                  text: "Data akan dihapus permanen!",
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#ef4444',
                  cancelButtonColor: '#6b7280',
                  confirmButtonText: 'Ya, hapus!',
                  cancelButtonText: 'Batal',
                  background: '#f9fafb',
                  customClass: {
                      popup: 'rounded-3xl shadow-2xl backdrop-blur-sm bg-white/90',
                      confirmButton: 'rounded-xl font-semibold shadow-lg',
                      cancelButton: 'rounded-xl font-semibold shadow-lg'
                  },
                  backdrop: 'rgba(0,0,0,0.4)'
              }).then((result) => {
                  if (result.isConfirmed) form.submit();
              });
          });
      });

      // Toast success
      @if(session('success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: '{{ addslashes(session('success')) }}',
            showConfirmButton: false,
            timer: 3000,
            background: '#10b981',
            color: '#ffffff',
            customClass: {
                popup: 'rounded-2xl shadow-2xl backdrop-blur-sm'
            }
        });
      @endif

      // Animasi saat halaman muncul
      const mainContent = document.querySelector('main');
      mainContent.classList.add('animate-fade-in');
  });
  </script>

  <!-- CSS animasi -->
  <style>
    
    .animate-fade-in {
      animation: fadeIn 0.8s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>

  @stack('scripts')
</body>
</html>
