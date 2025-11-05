<nav class="bg-white border-b border-gray-200 shadow-lg rounded-b-2xl">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">
      <div class="flex items-center">
        <a href="{{ route('employees.index') }}" class="text-xl font-bold text-indigo-600 hover:text-indigo-800 transition-colors duration-200">
          Manajemen Karyawan
        </a>
      </div>

      <div class="flex items-center space-x-6">
        @auth
          <a href="{{ route('employees.index') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600 hover:underline transition-all duration-200">Karyawan</a>
          <a href="{{ route('departments.index') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600 hover:underline transition-all duration-200">Departemen</a>

          <div class="ml-4">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="text-sm bg-gradient-to-r from-red-500 to-red-600 text-white px-4 py-2 rounded-lg shadow-md hover:from-red-600 hover:to-red-700 hover:shadow-lg transition-all duration-200 transform hover:scale-105">
                Logout
              </button>
            </form>
          </div>
        @else
          <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600 hover:underline transition-all duration-200">Login</a>
          <a href="{{ route('register') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600 hover:underline transition-all duration-200">Register</a>
        @endauth
      </div>
    </div>
  </div>
</nav>
