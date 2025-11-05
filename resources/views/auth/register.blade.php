@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-white to-indigo-50 py-12 px-4 sm:px-6 lg:px-8">
  <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6">
      <h2 class="text-2xl font-bold text-white text-center">Daftar Akun</h2>
      <p class="text-indigo-100 text-center mt-2">Bergabunglah dengan kami!</p>
    </div>
    
    <div class="p-8">
      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-6">
          <label class="block text-sm font-semibold text-gray-700 mb-2">Nama</label>
          <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200" placeholder="Masukkan nama lengkap Anda" />
          @error('name') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
          <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
          <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200" placeholder="Masukkan email Anda" />
          @error('email') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
          <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
          <input type="password" name="password" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200" placeholder="Masukkan password Anda" />
          @error('password') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
          <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
          <input type="password" name="password_confirmation" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200" placeholder="Konfirmasi password Anda" />
          @error('password_confirmation') <p class="text-sm text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-8">
          <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold px-4 py-3 rounded-lg shadow-md hover:from-indigo-700 hover:to-purple-700 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
            Daftar
          </button>
        </div>
      </form>

      <p class="mt-6 text-sm text-center text-gray-600">
        Sudah punya akun? 
        <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800 hover:underline font-medium transition-colors duration-200">Masuk di sini</a>
      </p>
    </div>
  </div>
</div>
@endsection
