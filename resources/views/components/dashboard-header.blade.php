@props([
    'foto' => null,
    'nama' => '-',
    'kelas' => '-',
])

<section
    class="overflow-hidden rounded-[28px] bg-gradient-to-br from-red-600 via-red-700 to-red-950 px-5 py-8 text-white shadow-lg shadow-red-950/10 sm:px-9 sm:py-12 lg:px-12 lg:py-14"
    style="background-image: linear-gradient(135deg, #dc2626 0%, #991b1b 52%, #450a0a 100%);"
>
    <div class="flex min-h-36 items-center justify-between gap-3 sm:min-h-48 sm:gap-6 lg:min-h-56">
        <div class="flex min-w-0 items-center gap-4 sm:gap-7">
            <img
                src="{{ $foto ? asset('storage/' . $foto) : asset('img/logo.jpg') }}"
                alt="{{ $nama }}"
                class="h-20 w-20 shrink-0 rounded-full border-2 border-white/70 object-cover shadow-md sm:h-32 sm:w-32 lg:h-40 lg:w-40"
            >

            <div class="min-w-0">
                <p class="text-sm font-medium tracking-wide text-red-100 sm:text-lg lg:text-2xl">ようこそ</p>
                <h1 class="mt-1 truncate text-2xl font-bold leading-tight sm:text-4xl lg:text-6xl">{{ $nama }}</h1>
                <p class="mt-2 truncate text-sm text-red-100 sm:text-xl lg:text-2xl">Kelas {{ $kelas ?: '-' }}</p>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="shrink-0">
            @csrf
            <button
                type="submit"
                aria-label="Logout"
                title="Logout"
                class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-white/30 bg-white/10 text-white transition hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/70 sm:h-14 sm:w-14"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 8.25V5.625A1.875 1.875 0 0 0 13.875 3.75h-7.5A1.875 1.875 0 0 0 4.5 5.625v12.75a1.875 1.875 0 0 0 1.875 1.875h7.5a1.875 1.875 0 0 0 1.875-1.875V15.75M10.5 12h9m0 0-3-3m3 3-3 3" />
                </svg>
            </button>
        </form>
    </div>
</section>
