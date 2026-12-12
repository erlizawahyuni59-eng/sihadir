<nav class="bg-white shadow-md border-b">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div>
                <a href="{{ route('dashboard') }}"
                   class="text-2xl font-bold text-blue-700">
                    SIHADIR
                </a>
            </div>
            <!-- Menu -->
            <div class="flex items-center gap-5">
                <a href="{{ route('dashboard') }}"
                   class="text-gray-700 hover:text-blue-600">
                    Dashboard
                </a>
                <a href="{{ route('dashboard') }}"
                   class="text-gray-700 hover:text-blue-600">
                    Data Siswa
                </a>
                <a href="{{ route('dashboard') }}"
                   class="text-gray-700 hover:text-blue-600">
                    Data Guru
                </a>
                <a href="{{ route('dashboard') }}"
                   class="text-gray-700 hover:text-blue-600">
                    Data Kelas
                </a>
                <a href="{{ route('dashboard') }}"
                   class="text-gray-700 hover:text-blue-600">
                    Absensi
                </a>
                <a href="{{ route('dashboard') }}"
                   class="text-gray-700 hover:text-blue-600">
                    Laporan
                </a>
            </div>
            <!-- Admin dan Logout -->
            <div class="flex items-center gap-4">
                <span class="text-gray-700">
                    {{ Auth::user()->name ?? 'Admin' }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>