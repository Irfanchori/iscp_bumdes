<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unit Usaha - BUMDes Sambimulyo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden">

    <!-- SIDEBAR UNIT USAHA -->
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between h-full">
        <div>
            <div class="p-6 border-b border-gray-100">
                <h1 class="text-xl font-bold text-green-700">BUMDes Sambimulyo</h1>
                <p class="text-xs text-gray-500 mt-1">Sistem Pencatatan Keuangan</p>
            </div>

            <nav class="p-4 space-y-1">
                <a href="/unit/dashboard" 
                   class="flex items-center space-x-3 px-4 py-2.5 rounded-md transition duration-150 {{ request()->is('unit/dashboard') ? 'bg-green-100 text-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <span>🏠</span><span>Dashboard Unit</span>
                </a>
                
                <p class="text-xs font-semibold text-gray-400 mt-6 mb-2 px-4 uppercase">Transaksi</p>
                <a href="/unit/pencatatan" 
                   class="flex items-center space-x-3 px-4 py-2.5 rounded-md transition duration-150 {{ request()->is('unit/pencatatan*') ? 'bg-green-100 text-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <span>📝</span><span>Pencatatan Keuangan</span>
                </a>

                <p class="text-xs font-semibold text-gray-400 mt-6 mb-2 px-4 uppercase">Laporan</p>
                <a href="#" 
                   class="flex items-center space-x-3 px-4 py-2.5 rounded-md transition duration-150 {{ request()->is('unit/laporan*') ? 'bg-green-100 text-green-700 font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-green-700' }}">
                    <span>📄</span><span>Laporan Saya</span>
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
        
        <!-- HEADER UNIT USAHA (Akan disempurnakan pada tahap Unit Usaha) -->
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex justify-between items-center">
            <div class="w-96">
                <input type="text" placeholder="Cari..." class="w-full bg-gray-100 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm">
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-gray-400">🔔</span>
                <div class="text-right">
                    <p class="text-sm font-semibold text-gray-700">{{ Auth::guard('unit')->user()->nama_unit_usaha }}</p>
                    <p class="text-xs text-gray-500">Pengelola</p>
                </div>
                <div class="w-10 h-10 bg-green-600 text-white rounded-full flex items-center justify-center font-bold">
                    {{ substr(Auth::guard('unit')->user()->nama_unit_usaha, 0, 1) }}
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