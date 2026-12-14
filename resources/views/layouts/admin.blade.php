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
            <!-- Logo / Brand -->
            <div class="p-6 border-b border-gray-100">
                <h1 class="text-xl font-bold text-green-700">BUMDes Sambimulyo</h1>
                <p class="text-xs text-gray-500 mt-1">Sistem Pencatatan dan Verifikasi Keuangan</p>
            </div>

            <!-- Menu Navigasi -->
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
                <a href="#" 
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

        <!-- Logout -->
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
        
        <!-- HEADER (Akan disempurnakan pada Poin 3) -->
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex justify-between items-center">
            <div class="w-96">
                <input type="text" placeholder="Cari..." class="w-full bg-gray-100 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-gray-400">🔔</span>
                <div class="text-right">
                    <p class="text-sm font-semibold text-gray-700">{{ Auth::guard('admin')->user()->nama_admin }}</p>
                    <p class="text-xs text-gray-500">Admin</p>
                </div>
                <div class="w-10 h-10 bg-green-600 text-white rounded-full flex items-center justify-center font-bold">
                    {{ substr(Auth::guard('admin')->user()->nama_admin, 0, 1) }}
                </div>
            </div>
        </header>

        <!-- PAGE CONTENT -->
        <main class="flex-1 overflow-y-auto p-8">
            @yield('content')
        </main>
    </div>

</body>
</html>