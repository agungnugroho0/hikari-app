<nav aria-label="Navigasi dashboard" class="grid grid-cols-2 gap-3 sm:grid-cols-4">
    <a href="{{ route('siswa') }}" wire:navigate
        @class([
            'min-h-12 rounded-2xl border px-4 py-3 text-center text-xs font-bold uppercase tracking-wider shadow-sm transition focus:outline-none focus:ring-2 focus:ring-red-300 sm:text-sm',
            'border-red-800 bg-red-900 text-white shadow-red-900/15' => request()->routeIs('siswa'),
            'border-neutral-200 bg-white text-neutral-700 hover:border-red-300 hover:bg-red-50 hover:text-red-900' => !request()->routeIs('siswa'),
        ])>
        Siswa
    </a>
    <a href="{{ route('presensi') }}" wire:navigate
        @class([
            'min-h-12 rounded-2xl border px-4 py-3 text-center text-xs font-bold uppercase tracking-wider shadow-sm transition focus:outline-none focus:ring-2 focus:ring-red-300 sm:text-sm',
            'border-red-800 bg-red-900 text-white shadow-red-900/15' => request()->routeIs('presensi'),
            'border-neutral-200 bg-white text-neutral-700 hover:border-red-300 hover:bg-red-50 hover:text-red-900' => !request()->routeIs('presensi'),
        ])>
        Presensi
    </a>
    <a href="{{ route('sensei.laporan') }}" wire:navigate
        @class([
            'min-h-12 rounded-2xl border px-4 py-3 text-center text-xs font-bold uppercase tracking-wider shadow-sm transition focus:outline-none focus:ring-2 focus:ring-red-300 sm:text-sm',
            'border-red-800 bg-red-900 text-white shadow-red-900/15' => request()->routeIs('sensei.laporan'),
            'border-neutral-200 bg-white text-neutral-700 hover:border-red-300 hover:bg-red-50 hover:text-red-900' => !request()->routeIs('sensei.laporan'),
        ])>
        Laporan
    </a>
    <a href="{{ route('sensei.profil') }}" wire:navigate
        @class([
            'min-h-12 rounded-2xl border px-4 py-3 text-center text-xs font-bold uppercase tracking-wider shadow-sm transition focus:outline-none focus:ring-2 focus:ring-red-300 sm:text-sm',
            'border-red-800 bg-red-900 text-white shadow-red-900/15' => request()->routeIs('sensei.profil'),
            'border-neutral-200 bg-white text-neutral-700 hover:border-red-300 hover:bg-red-50 hover:text-red-900' => !request()->routeIs('sensei.profil'),
        ])>
        Profil
    </a>
</nav>
