@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50 py-12 px-4 sm:px-6 lg:px-8">
  <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6">
      <h2 class="text-2xl font-bold text-white text-center">Edit Karyawan</h2>
      <p class="text-indigo-100 text-center mt-2">Perbarui detail karyawan</p>
    </div>
    
    <div class="p-8">
      <form action="{{ route('employees.update', $employee) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-6">
          <label class="block text-sm font-semibold text-gray-700 mb-2">Nama</label>
          <input type="text" name="name" value="{{ old('name', $employee->name) }}" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200" placeholder="Masukkan nama lengkap" />
          @error('name') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
          <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
          <input type="email" name="email" value="{{ old('email', $employee->email) }}" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200" placeholder="Masukkan email karyawan" />
          @error('email') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
          <label class="block text-sm font-semibold text-gray-700 mb-2">Jabatan</label>
          <input type="text" name="position" value="{{ old('position', $employee->position) }}" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200" placeholder="Masukkan jabatan" />
          @error('position') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
          <label class="block text-sm font-semibold text-gray-700 mb-2">Gaji</label>
          <input type="number" step="0.01" name="salary" value="{{ old('salary', $employee->salary) }}" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200" placeholder="Masukkan gaji (contoh: 5000000.00)" />
          @error('salary') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-8">
          <label class="block text-sm font-semibold text-gray-700 mb-2">Departemen</label>
          <input type="text" name="department_name" value="{{ old('department_name', $employee->department->name ?? '') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200" placeholder="Ketik nama departemen (contoh: HRD)" />
          @error('department_name') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex space-x-4">
          <button type="submit" class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold px-6 py-3 rounded-lg shadow-md hover:from-indigo-700 hover:to-purple-700 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
            Update
          </button>
          <a href="{{ route('employees.index') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 hover:border-gray-400 transition-all duration-200">
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
