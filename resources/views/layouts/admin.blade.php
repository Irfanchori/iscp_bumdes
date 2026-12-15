<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - BUMDes Sambimulyo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between h-full">
        <div>
            <div class="p-6 border-b border-gray-100">
                <h1 class="text-xl font-bold text-green-700">BUMDes Sambimulyo</h1>
                <p class="text-xs text-gray-500 mt-1">Sistem Pencatatan dan Verifikasi Keuangan</p>
            </div>

            <nav class="p-4 space-y-1">
                <a href="/admin/dashboard" 
                   class="flex items-center space-x-3 px-4 py-2.5 rounded-md transition duration-150 {{ request()->is('admin/dashboard') ? 'bg-green-100 text-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <span>🏠</span><span>Dashboard Admin</span>
                </a>
                
                <p class="text-xs font-semibold text-gray-400 mt-6 mb-2 px-4 uppercase">Master Data</p>
                <a href="/admin/data-admin" 
                   class="flex items-center space-x-3 px-4 py-2.5 rounded-md transition duration-150 {{ request()->is('admin/data-admin*') ? 'bg-green-100 text-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <span>👤</span><span>Data Admin</span>
                </a>
                <a href="/admin/data-unit" 
                   class="flex items-center space-x-3 px-4 py-2.5 rounded-md transition duration-150 {{ request()->is('admin/data-unit*') ? 'bg-green-100 text-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <span>🏢</span><span>Data Unit Usaha</span>
                </a>

                <p class="text-xs font-semibold text-gray-400 mt-6 mb-2 px-4 uppercase">Transaksi</p>
                <a href="/admin/pencatatan" 
                class="flex items-center space-x-3 px-4 py-2.5 rounded-md transition duration-150 {{ request()->is('admin/pencatatan*') ? 'bg-green-100 text-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <span>📝</span><span>Pencatatan Keuangan</span>
                </a>
                <a href="/admin/verifikasi" 
                   class="flex items-center space-x-3 px-4 py-2.5 rounded-md transition duration-150 {{ request()->is('admin/verifikasi*') ? 'bg-green-100 text-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <span>✅</span><span>Verifikasi Keuangan</span>
                </a>

                <p class="text-xs font-semibold text-gray-400 mt-6 mb-2 px-4 uppercase">Laporan</p>
                <a href="/admin/laporan-pencatatan" 
                   class="flex items-center space-x-3 px-4 py-2.5 rounded-md transition duration-150 {{ request()->is('admin/laporan-pencatatan*') ? 'bg-green-100 text-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <span>📄</span><span>Laporan Pencatatan</span>
                </a>
                <a href="/admin/laporan-verifikasi" 
                   class="flex items-center space-x-3 px-4 py-2.5 rounded-md transition duration-150 {{ request()->is('admin/laporan-verifikasi*') ? 'bg-green-100 text-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <span>📋</span><span>Laporan Verifikasi</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-gray-100">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center space-x-3 text-red-600 hover:bg-red-50 hover:text-red-700 px-4 py-2.5 rounded-md w-full text-left transition duration-150 cursor-pointer font-medium">
                    <span>🚪</span><span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        
        <!-- HEADER (Tanpa Search Bar Global, Lonceng Interaktif, Profil Clickable) -->
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex justify-end items-center">
            <div class="flex items-center space-x-5">
                
                <!-- NOTIFIKASI LONCENG INTERAKTIF -->
                <div class="relative">
                    <button type="button" onclick="toggleNotifDropdown()" class="relative p-2 text-gray-500 hover:text-green-700 hover:bg-green-50 rounded-full transition focus:outline-none cursor-pointer">
                        <!-- Ikon Lonceng -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if(isset($notifCount) && $notifCount > 0)
                            <span class="absolute top-1 right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white bg-red-600 rounded-full">
                                {{ $notifCount }}
                            </span>
                        @endif
                    </button>

                    <!-- Dropdown Notifikasi Admin -->
                    <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50 overflow-hidden">
                        <div class="px-4 py-3 bg-gray-50 border-b border-gray-100 flex justify-between items-center">
                            <span class="text-sm font-bold text-gray-800">Menunggu Verifikasi</span>
                            <span class="text-xs text-gray-500">{{ $notifCount ?? 0 }} ajuan</span>
                        </div>
                        <div class="max-h-64 overflow-y-auto divide-y divide-gray-100">
                            @forelse($notifItems ?? [] as $notif)
                                <a href="/admin/verifikasi/{{ $notif->id_verifikasi }}/show" class="block px-4 py-3 hover:bg-green-50 transition">
                                    <div class="flex justify-between items-start">
                                        <p class="text-sm font-semibold text-gray-800">{{ $notif->periode->unitUsaha->nama_unit_usaha }}</p>
                                        <span class="text-xs text-yellow-700 bg-yellow-100 px-2 py-0.5 rounded font-medium">Menunggu</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">Periode {{ $notif->periode->bulan }} {{ $notif->periode->tahun }} diajukan untuk verifikasi.</p>
                                </a>
                            @empty
                                <div class="px-4 py-6 text-center text-sm text-gray-500">
                                    Tidak ada ajuan yang menunggu verifikasi.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- PROFIL ADMIN (Klik menuju Edit Data Admin milik sendiri) -->
                <a href="/admin/data-admin/{{ Auth::guard('admin')->user()->id_admin }}/edit" 
                   class="flex items-center space-x-3 hover:bg-gray-50 px-2 py-1 rounded-lg transition" 
                   title="Edit Profil Admin">
                    <div class="text-right">
                        <p class="text-sm font-semibold text-gray-700">{{ Auth::guard('admin')->user()->nama_admin }}</p>
                        <p class="text-xs text-gray-500">Admin</p>
                    </div>
                    <div class="w-10 h-10 bg-green-600 text-white rounded-full flex items-center justify-center font-bold">
                        {{ substr(Auth::guard('admin')->user()->nama_admin, 0, 1) }}
                    </div>
                </a>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="flex-1 overflow-y-auto p-8">
            @yield('content')
        </main>
    </div>

    <!-- Script Dropdown Notifikasi -->
    <script>
        function toggleNotifDropdown() {
            const dropdown = document.getElementById('notifDropdown');
            dropdown.classList.toggle('hidden');
        }

        // Tutup dropdown jika klik di luar area
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('notifDropdown');
            const button = event.target.closest('button[onclick="toggleNotifDropdown()"]');
            if (dropdown && !dropdown.classList.contains('hidden') && !button && !dropdown.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>

</body>
</html>