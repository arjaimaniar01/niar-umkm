@extends('layouts.app')

@section('content')
    <section class="w-full bg-surface-container-low/60 py-8 lg:py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                <div class="lg:col-span-8 space-y-3">
                    <h1 class="font-headline-xl text-headline-xl text-on-surface font-extrabold tracking-tight">
                        Pilih Kelas
                    </h1>
                    <p class="font-body-reading text-body-reading text-on-surface-variant max-w-3xl leading-relaxed">
                        Eksplorasi materi kurikulum merdeka terstruktur, modul ajar interaktif, dan bank soal terpadu yang
                        dirancang khusus sesuai tahapan capaian pembelajaran siswa SD, SMP, dan SMA/MA.
                    </p>
                </div>
                <div class="lg:col-span-4 flex flex-col gap-2.5">
                    <div class="flex items-center justify-between p-3.5 bg-surface-container-lowest rounded-xl shadow-sm">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-[22px]">auto_stories</span>
                            </div>
                            <div>
                                <div class="font-headline-sm text-headline-sm text-on-surface leading-tight font-bold">
                                    {{ $totalTags }} Mapel
                                </div>
                                <div class="font-label-caps text-label-caps text-on-surface-variant">Katalog Silabus Terbuka
                                </div>
                            </div>
                        </div>
                        <span
                            class="font-badge-tag text-badge-tag px-2.5 py-1 bg-secondary-container/30 text-on-secondary-container rounded-md">
                            Aktif
                        </span>
                    </div>
                    <div class="flex items-center justify-between p-3.5 bg-surface-container-lowest rounded-xl shadow-sm">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center text-secondary">
                                <span class="material-symbols-outlined text-[22px]">verified</span>
                            </div>
                            <div>
                                <div class="font-headline-sm text-headline-sm text-on-surface leading-tight font-bold">
                                    Kemendikbudristek</div>
                                <div class="font-label-caps text-label-caps text-on-surface-variant">Kurikulum Merdeka 2024
                                </div>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="max-w-7xl mx-auto px-6 w-full -mt-4 mb-8">
        <div class="bg-surface-container-lowest p-2 rounded-2xl shadow-sm flex flex-col sm:flex-row items-stretch gap-2">
            <button
                class="flex-1 py-4 px-6 rounded-xl flex items-center justify-center sm:justify-between text-left transition-all hover:bg-surface-container-low text-on-surface-variant group"
                type="button">
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-lg bg-surface-container-high text-on-surface flex items-center justify-center font-bold">
                        SD</div>
                    <div>
                        <div class="font-label-ui text-label-ui text-on-surface">Sekolah Dasar </div>
                    </div>
                </div>
                <span
                    class="hidden xl:inline-block font-badge-tag text-badge-tag px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant">14
                    Mapel</span>
            </button>
            <button
                class="flex-1 py-4 px-6 rounded-xl flex items-center justify-center sm:justify-between text-left transition-all bg-primary-container text-on-primary shadow-md"
                type="button">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-on-primary text-primary flex items-center justify-center font-bold">
                        SMP
                    </div>
                    <div>
                        <div class="font-label-ui text-label-ui text-on-primary">Sekolah Menengah Pertama </div>
                    </div>
                </div>
            </button>
            <button
                class="flex-1 py-4 px-6 rounded-xl flex items-center justify-center sm:justify-between text-left transition-all hover:bg-surface-container-low text-on-surface-variant group"
                type="button">
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-lg bg-surface-container-high text-on-surface flex items-center justify-center font-bold">
                        SMA</div>
                    <div>
                        <div class="font-label-ui text-label-ui text-on-surface">Sekolah Menengah Atas</div>
                        <div class="font-label-caps text-label-caps text-on-surface-variant">Persiapan UTBK-SNBT</div>
                    </div>
                </div>
                <span
                    class="hidden xl:inline-block font-badge-tag text-badge-tag px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant">18
                    Mapel</span>
            </button>
        </div>
    </section>


    <section class="w-full py-8 lg:py-12">
        <div class="grid grid-cols-2 gap-2.5">
            @foreach ($categories as $category)
                <x-kategorismallcard :name="$category->name" :slug="$category->slug" />
            @endforeach
        </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 w-full mb-16">
        <div
            class="bg-primary-container text-on-primary rounded-3xl p-8 lg:p-12 shadow-lg relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-80 h-80 bg-on-primary/10 rounded-full blur-3xl pointer-events-none">
            </div>
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-3">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 bg-on-primary/15 text-on-primary font-badge-tag text-badge-tag rounded-full">
                        <span class="material-symbols-outlined text-[16px]">psychology</span>
                        Panduan Jalur Belajar Personal
                    </div>
                    <h3 class="font-headline-lg text-headline-lg text-on-primary font-bold">
                        Bingung Menentukan Pilihan Modul Belajar?
                    </h3>
                    <p class="font-body-md text-body-md text-on-primary/90 max-w-2xl leading-relaxed">
                        Gunakan fitur Asesmen Diagnostik Kognitif Mandiri untuk memetakan kekuatan akademikmu, atau buat
                        janji
                        konsultasi daring bersama Guru BK dan Wali Kelas digitalmu.
                    </p>
                    <div class="pt-2 flex flex-wrap items-center gap-4 text-on-primary/90 font-label-caps text-label-caps">
                        <span class="flex items-center gap-1.5"><span
                                class="material-symbols-outlined text-[18px]">timer</span>
                            Tes Cepat 15 Menit</span>
                        <span class="flex items-center gap-1.5"><span
                                class="material-symbols-outlined text-[18px]">recommend</span> Rekomendasi Fase F
                            Akurat</span>
                        <span class="flex items-center gap-1.5"><span
                                class="material-symbols-outlined text-[18px]">card_membership</span> Sertifikat Hasil
                            Minat</span>
                    </div>
                </div>
                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3 justify-center">
                    <button
                        class="px-6 py-3.5 bg-surface-container-lowest hover:bg-surface-container-low text-primary font-label-ui text-label-ui rounded-xl shadow-sm transition-all text-center flex items-center justify-center gap-2"
                        type="button">
                        <span>Mulai Asesmen Diagnostik</span>
                        <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                    </button>
                    <button
                        class="px-6 py-3.5 bg-on-primary/10 hover:bg-on-primary/20 text-on-primary font-label-ui text-label-ui rounded-xl transition-all text-center flex items-center justify-center gap-2"
                        type="button">
                        <span class="material-symbols-outlined text-[20px]">support_agent</span>
                        <span>Konsultasi Akademik Guru</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 w-full mb-12">
        <div
            class="p-6 bg-surface-container-low/80 rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-full bg-surface-container-highest flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[22px]">info</span>
                </div>
                <div>
                    <div class="font-label-ui text-label-ui text-on-surface">Pembaruan Silabus Berkala</div>
                    <div class="font-body-sm text-body-sm text-on-surface-variant">Modul pembelajaran disinkronkan secara
                        langsung dengan Buku Teks Utama BSKAP Kemendikbud.</div>
                </div>
            </div>
            <a class="font-label-ui text-label-ui text-primary hover:underline flex items-center gap-1 whitespace-nowrap"
                href="#">
                <span>Pelajari Capaian Pembelajaran Fase E &amp; F</span>
                <span class="material-symbols-outlined text-[18px]">open_in_new</span>
            </a>
        </div>
    </section>
@endsection
