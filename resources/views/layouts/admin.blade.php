<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - BUMDes Sambimulyo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background flex flex-col h-screen overflow-hidden font-sans text-slate-800">

    <!-- TOP HEADER GLOBAL (ADMIN) -->
    <header class="w-full bg-white border-b border-outline-variant px-6 py-3 flex items-center justify-between shrink-0 z-40">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo-bumdes.png') }}"
                 alt="Logo BUMDes Sambimulyo"
                 class="h-10 w-auto object-contain">

            <div class="h-7 w-px bg-outline-variant"></div>

            <div class="flex items-center gap-2">
                <span class="text-lg font-bold text-primary tracking-tight leading-none">BUMDes Sambimulyo</span>
                <span class="text-outline-variant font-light">|</span>
                <span class="text-xs font-medium text-slate-500 hidden sm:inline">Sistem Pencatatan dan Verifikasi Keuangan</span>
            </div>
        </div>

        <div class="flex items-center space-x-3">
            <!-- Lonceng Notifikasi -->
            <div class="relative">
                <button type="button" onclick="toggleNotifDropdown()" class="relative p-2 text-outline hover:text-primary hover:bg-surface-container rounded-full transition duration-150 focus:outline-none cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    @if(isset($notifCount) && $notifCount > 0)
                        <span id="notifBadge" class="absolute top-1 right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-coral rounded-full">
                            {{ $notifCount }}
                        </span>
                    @endif
                </button>

                <!-- Dropdown Notifikasi Admin -->
                <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-card-hover border border-outline-variant z-50 overflow-hidden">
                    <div class="px-4 py-3 bg-surface-container-low border-b border-outline-variant flex justify-between items-center">
                        <span class="text-sm font-semibold text-primary">Menunggu Verifikasi</span>
                        <span id="notifUnreadLabel" class="text-xs text-outline">{{ $notifCount ?? 0 }} belum dibaca</span>
                    </div>
                    <div class="max-h-64 overflow-y-auto divide-y divide-outline-variant">
                        @forelse($notifItems ?? [] as $notif)
                            <a href="{{ $notif['url'] ?? '#' }}"
                               data-notif-id="{{ $notif['id'] ?? '' }}"
                               onclick="markNotifRead(this, '{{ $notif['id'] ?? '' }}')"
                               class="notif-item block px-4 py-3 hover:bg-secondary-container/60 transition duration-150">
                                <div class="flex justify-between items-start gap-2">
                                    <p class="text-sm font-semibold text-slate-800 flex items-center gap-1.5">
                                        <span class="notif-unread-dot inline-block w-2 h-2 rounded-full bg-secondary"></span>
                                        {{ $notif['judul'] ?? 'Notifikasi' }}
                                    </p>
                                    <span class="badge badge-warning">{{ $notif['status'] ?? 'Menunggu' }}</span>
                                </div>
                                <p class="text-xs text-slate-500 mt-1">{{ $notif['pesan'] ?? '' }}</p>
                            </a>
                        @empty
                            <div class="px-4 py-6 text-center text-sm text-outline">
                                Tidak ada ajuan yang menunggu verifikasi.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="h-7 w-px bg-outline-variant"></div>

            <!-- Profil Admin -->
            <a href="/admin/data-admin/{{ Auth::guard('admin')->user()->id_admin }}/edit"
               class="flex items-center space-x-3 hover:bg-surface-container px-2.5 py-1.5 rounded-lg transition duration-150 cursor-pointer"
               title="Edit Profil Admin">
                <div class="text-right">
                    <p class="text-sm font-semibold text-slate-800 leading-tight">{{ Auth::guard('admin')->user()->nama_admin }}</p>
                    <p class="text-[11px] text-outline font-medium">Admin</p>
                </div>
                <div class="w-9 h-9 bg-primary text-white rounded-full flex items-center justify-center font-semibold text-sm">
                    {{ substr(Auth::guard('admin')->user()->nama_admin, 0, 1) }}
                </div>
            </a>
        </div>
    </header>

    <!-- BODY WRAPPER -->
    <div class="flex flex-1 overflow-hidden">

        <!-- SIDEBAR ADMIN -->
        <aside class="w-64 bg-white border-r border-outline-variant flex flex-col justify-between h-full shrink-0">
            <div>
                <div class="px-5 pt-4 pb-2 text-[11px] font-semibold text-outline uppercase tracking-[0.4px]">
                    Navigasi Dashboard
                </div>

                <nav class="px-3 pb-4 space-y-1">
                    <a href="/admin/dashboard"
                       class="flex items-center space-x-3 px-4 py-2.5 rounded-lg transition duration-150 {{ request()->is('admin/dashboard') ? 'bg-secondary-container text-secondary font-semibold' : 'text-slate-600 hover:bg-surface-container hover:text-secondary' }}">
                        <span>🏠</span><span>Dashboard Admin</span>
                    </a>

                    <p class="text-[11px] font-semibold text-outline mt-5 mb-2 px-4 uppercase tracking-[0.4px]">Master Data</p>
                    <a href="/admin/data-admin"
                       class="flex items-center space-x-3 px-4 py-2.5 rounded-lg transition duration-150 {{ request()->is('admin/data-admin*') ? 'bg-secondary-container text-secondary font-semibold' : 'text-slate-600 hover:bg-surface-container hover:text-secondary' }}">
                        <span>👤</span><span>Data Admin</span>
                    </a>
                    <a href="/admin/data-unit"
                       class="flex items-center space-x-3 px-4 py-2.5 rounded-lg transition duration-150 {{ request()->is('admin/data-unit*') ? 'bg-secondary-container text-secondary font-semibold' : 'text-slate-600 hover:bg-surface-container hover:text-secondary' }}">
                        <span>🏢</span><span>Data Unit Usaha</span>
                    </a>

                    <p class="text-[11px] font-semibold text-outline mt-5 mb-2 px-4 uppercase tracking-[0.4px]">Transaksi</p>
                    <a href="/admin/pencatatan"
                       class="flex items-center space-x-3 px-4 py-2.5 rounded-lg transition duration-150 {{ request()->is('admin/pencatatan*') ? 'bg-secondary-container text-secondary font-semibold' : 'text-slate-600 hover:bg-surface-container hover:text-secondary' }}">
                        <span>📝</span><span>Pencatatan Keuangan</span>
                    </a>
                    <a href="/admin/verifikasi"
                       class="flex items-center space-x-3 px-4 py-2.5 rounded-lg transition duration-150 {{ request()->is('admin/verifikasi*') ? 'bg-secondary-container text-secondary font-semibold' : 'text-slate-600 hover:bg-surface-container hover:text-secondary' }}">
                        <span>✅</span><span>Verifikasi Keuangan</span>
                    </a>

                    <p class="text-[11px] font-semibold text-outline mt-5 mb-2 px-4 uppercase tracking-[0.4px]">Laporan</p>
                    <a href="/admin/laporan-pencatatan"
                       class="flex items-center space-x-3 px-4 py-2.5 rounded-lg transition duration-150 {{ request()->is('admin/laporan-pencatatan*') ? 'bg-secondary-container text-secondary font-semibold' : 'text-slate-600 hover:bg-surface-container hover:text-secondary' }}">
                        <span>📄</span><span>Laporan Pencatatan</span>
                    </a>
                    <a href="/admin/laporan-verifikasi"
                       class="flex items-center space-x-3 px-4 py-2.5 rounded-lg transition duration-150 {{ request()->is('admin/laporan-verifikasi*') ? 'bg-secondary-container text-secondary font-semibold' : 'text-slate-600 hover:bg-surface-container hover:text-secondary' }}">
                        <span>📋</span><span>Laporan Verifikasi</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-outline-variant">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center space-x-3 text-coral hover:bg-coral-container hover:text-coral-text px-4 py-2.5 rounded-lg w-full text-left transition duration-150 cursor-pointer font-semibold">
                        <span>🚪</span><span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 flex flex-col h-full overflow-hidden">
            <main class="flex-1 overflow-y-auto p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Script Dropdown + Notifikasi Read State -->
    <script>
        function toggleNotifDropdown() {
            const dropdown = document.getElementById('notifDropdown');
            dropdown.classList.toggle('hidden');
        }

        (function () {
            const STORAGE_KEY = 'read_notif_ids';
            const items = Array.from(document.querySelectorAll('.notif-item'));
            const badge = document.getElementById('notifBadge');
            const unreadLabel = document.getElementById('notifUnreadLabel');

            function getReadIds() {
                try { return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]'); }
                catch (e) { return []; }
            }

            function saveReadIds(ids) {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(ids));
            }

            function isRead(id) {
                return getReadIds().includes(id);
            }

            function applyState() {
                let unread = 0;

                items.forEach(item => {
                    const id = item.dataset.notifId;
                    if (!id) return;

                    const read = isRead(id);
                    const dot = item.querySelector('.notif-unread-dot');

                    if (read) {
                        // Item sudah dibaca: redup + dot disembunyikan via inline style
                        item.classList.add('opacity-60', 'bg-surface-container-low');
                        if (dot) dot.style.display = 'none';
                    } else {
                        // Item belum dibaca: terang + dot tampil
                        unread++;
                        item.classList.remove('opacity-60', 'bg-surface-container-low');
                        if (dot) dot.style.display = 'inline-block';
                    }
                });

                // Badge lonceng: tampilkan hanya jumlah belum dibaca
                if (badge) {
                    if (unread > 0) {
                        badge.textContent = unread;
                        badge.style.display = 'inline-flex';
                    } else {
                        badge.style.display = 'none';
                    }
                }

                // Label jumlah belum dibaca
                if (unreadLabel) {
                    unreadLabel.textContent = unread > 0
                        ? `${unread} belum dibaca`
                        : 'Semua sudah dibaca';
                }
            }

            window.markNotifRead = function (el, id) {
                if (!id) return;
                const ids = getReadIds();
                if (!ids.includes(id)) {
                    ids.push(id);
                    saveReadIds(ids);
                }
                applyState();
            };

            document.addEventListener('click', function (event) {
                const dropdown = document.getElementById('notifDropdown');
                const button = event.target.closest('button[onclick="toggleNotifDropdown()"]');
                if (dropdown && !dropdown.classList.contains('hidden') && !button && !dropdown.contains(event.target)) {
                    dropdown.classList.add('hidden');
                }
            });

            applyState();
        })();
    </script>

</body>
</html>