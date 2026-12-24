<div class="space-y-4 sm:space-y-5"
    x-on:kirim.window="
        if (window.showToast) {
            window.showToast($event.detail.message, $event.detail.type ?? 'success');
        }
    ">
    <x-dashboard-header
        :foto="$foto"
        :nama="$nama"
        :kelas="$sensei?->kelas?->nama_kelas"
    />

    <x-menu-bar />

    <section>
        <div class="mb-5">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-xl font-bold text-neutral-900 sm:text-2xl">Daftar Siswa</h2>
                <a href="{{ route('home') }}" wire:navigate
                    aria-label="Kembali ke dashboard guru"
                    title="Kembali ke dashboard guru"
                    class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-neutral-200 bg-white text-neutral-700 shadow-sm transition hover:border-red-200 hover:bg-red-50 hover:text-red-900 focus:outline-none focus:ring-2 focus:ring-red-300">
                    <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                        <path d="M19 12H5m0 0 6 6m-6-6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>
            <div class="mt-1 flex items-center justify-between gap-3">
                <p class="text-sm text-neutral-500">Kelas {{ $sensei?->kelas?->nama_kelas ?? '-' }}</p>
                <p class="shrink-0 text-right text-sm font-semibold text-neutral-600">Total Siswa: <span class="text-neutral-900">{{ $siswa?->kelas?->core?->count() ?? 0 }}</span></p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($siswa->kelas->core as $student)
                <article class="flex min-w-0 flex-col rounded-2xl border border-neutral-200 bg-white p-3 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-red-200 hover:shadow-md sm:p-4">
                    <div class="flex h-24 items-center justify-center overflow-hidden rounded-xl bg-neutral-50 sm:h-40">
                        <img
                            src="{{ $student->foto ? Storage::url($student->foto) : asset('img/logo.png') }}"
                            alt="Foto {{ $student->detail->nama_lengkap ?? $student->nis }}"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='{{ asset('img/logo.png') }}';"
                            class="h-full w-full object-cover"
                        >
                    </div>

                    <div class="mt-4 min-w-0 flex-1 text-center">
                        <h3 class="truncate text-sm font-bold text-neutral-900 sm:text-base" title="{{ $student->detail->nama_lengkap ?? $student->nis }}">
                            {{ $student->detail->nama_lengkap ?? $student->nis }}
                        </h3>
                        <p class="mt-1 text-xs text-neutral-500">NIS {{ $student->nis }}</p>
                    </div>

                    <div class="mt-3 flex flex-col gap-2 sm:mt-4">
                        @if (optional($student->detail)->wa)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', optional($student->detail)->wa) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-9 items-center justify-center rounded-xl bg-green-700 px-2 py-2 text-xs font-semibold text-white transition hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 sm:min-h-10 sm:px-3 sm:text-sm">
                                Hubungi Siswa
                            </a>
                        @else
                            <span class="inline-flex min-h-10 items-center justify-center rounded-xl bg-neutral-100 px-3 py-2 text-center text-xs font-semibold text-neutral-500">
                                Nomor belum tersedia
                            </span>
                        @endif

                        @if ($canPromoteStudents)
                            <button type="button"
                                wire:click="naikKelas('{{ $student->nis }}')"
                                wire:loading.attr="disabled"
                                wire:target="naikKelas('{{ $student->nis }}')"
                                class="inline-flex min-h-9 items-center justify-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-800 transition hover:bg-blue-100 disabled:cursor-not-allowed disabled:opacity-60"
                                title="Naik kelas"
                                aria-label="Naik kelas {{ $student->detail->nama_lengkap ?? $student->nis }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 19V5M12 5l-5 5M12 5l5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Naik Kelas
                            </button>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-full flex min-h-48 items-center justify-center rounded-2xl border border-dashed border-neutral-300 bg-white p-6 text-center text-sm text-neutral-500">
                    Belum ada siswa aktif yang terdaftar di kelas ini.
                </div>
            @endforelse
        </div>
    </section>
</div>
