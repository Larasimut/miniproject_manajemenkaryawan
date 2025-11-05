@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50 py-12 px-4 sm:px-6 lg:px-8">
  <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
    
    <!-- Header Judul -->
    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6">
      <h2 class="text-2xl font-bold text-white text-center">Data Karyawan</h2>
      <p class="text-indigo-100 text-center mt-2">Kelola dan pantau informasi karyawan</p>
    </div>

    <div class="p-8">
      <!-- Header Tombol Aksi + Pencarian -->
      <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
        
        <!-- Tombol kiri -->
        <div class="flex flex-wrap gap-3">
          <a href="{{ route('employees.create') }}"
             class="bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold px-4 py-2 rounded-lg shadow-md hover:from-blue-700 hover:to-blue-800 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
            + Tambah Karyawan
          </a>

          <button onclick="window.print()"
                  class="bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold px-4 py-2 rounded-lg shadow-md hover:from-green-600 hover:to-green-700 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
            Cetak
          </button>
        </div>

        <!-- Kolom pencarian kanan -->
        <div class="flex items-center gap-2">
          <label for="search" class="text-gray-700 font-medium">Cari karyawan:</label>
          <input type="text" id="search"
                 class="border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-indigo-400 focus:outline-none"
                 placeholder="Ketik nama...">
        </div>
      </div>

      <!-- Tabel Data -->
      <div class="overflow-x-auto">
        <table id="employeeTable" class="min-w-full bg-white border border-gray-200 rounded-lg shadow-sm">
          <thead class="bg-gradient-to-r from-gray-100 to-gray-200">
            <tr>
              <th class="px-4 py-3 border-b text-left text-sm font-semibold text-gray-700">No</th>
              <th class="px-4 py-3 border-b text-left text-sm font-semibold text-gray-700">Nama</th>
              <th class="px-4 py-3 border-b text-left text-sm font-semibold text-gray-700">Email</th>
              <th class="px-4 py-3 border-b text-left text-sm font-semibold text-gray-700">Jabatan</th>
              <th class="px-4 py-3 border-b text-left text-sm font-semibold text-gray-700">Departemen</th>
              <th class="px-4 py-3 border-b text-left text-sm font-semibold text-gray-700">Gaji</th>
              <th class="px-4 py-3 border-b text-center text-sm font-semibold text-gray-700">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($employees as $i => $e)
            <tr class="hover:bg-gray-50 transition-colors duration-200">
              <td class="px-4 py-3 border-b text-sm text-gray-800 text-center">
                {{ $i + 1 + ($employees->currentPage()-1)*$employees->perPage() }}
              </td>
              <td class="px-4 py-3 border-b text-sm text-gray-800">{{ $e->name }}</td>
              <td class="px-4 py-3 border-b text-sm text-gray-800">{{ $e->email }}</td>
              <td class="px-4 py-3 border-b text-sm text-gray-800">{{ $e->position }}</td>
              <td class="px-4 py-3 border-b text-sm text-gray-800">{{ $e->department->name ?? '-' }}</td>
              <td class="px-4 py-3 border-b text-sm text-gray-800">Rp{{ number_format($e->salary ?? 0, 0, ',', '.') }}</td>
              <td class="px-4 py-3 border-b text-center space-x-2">
                <a href="{{ route('employees.edit', $e) }}"
                   class="inline-block bg-gradient-to-r from-yellow-400 to-yellow-500 text-white font-medium px-3 py-1 rounded-lg shadow-sm hover:from-yellow-500 hover:to-yellow-600 hover:shadow-md transition-all duration-200 transform hover:scale-105">
                  Edit
                </a>
                <form action="{{ route('employees.destroy', $e) }}" method="POST" class="inline">
                  @csrf @method('DELETE')
                  <button type="submit"
                          class="btn-delete inline-block bg-gradient-to-r from-red-500 to-red-600 text-white font-medium px-3 py-1 rounded-lg shadow-sm hover:from-red-600 hover:to-red-700 hover:shadow-md transition-all duration-200 transform hover:scale-105">
                    Hapus
                  </button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="mt-8 flex justify-center">
        {{ $employees->links() }}
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
$(document).ready(function(){
    // Inisialisasi DataTables
    const table = $('#employeeTable').DataTable({
        paging: false,   // karena sudah pakai pagination Laravel
        ordering: true,
        info: false,
        searching: true,
        responsive: true,
        language: {
            search: "",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            paginate: { next: "Selanjutnya", previous: "Sebelumnya" }
        },
        columnDefs: [
            { orderable: false, targets: [0, 6] } // kolom No & Aksi tidak bisa di-sort
        ]
    });

    // Hubungkan input custom ke pencarian DataTables
    $('#search').on('keyup', function () {
        table.search(this.value).draw();
    });
});
</script>
<style>
  /* Hilangkan kolom pencarian bawaan DataTables */
  div.dataTables_filter {
    display: none !important;
  }
</style>

@endpush
@endsection
