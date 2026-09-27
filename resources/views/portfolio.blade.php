@extends('layouts.app')

@section('content')
    <div class="flex flex-col w-full">
        <!-- SECTION 1: PORTFOLIO HERO -->
        <section class="w-full py-space-3xl bg-surface-container-lowest">
            <div class="max-w-[1200px] mx-auto px-6 text-center flex flex-col items-center">
                <div
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm tracking-wider uppercase mb-space-md">
                    Our Work
                </div>
                <h1 class="font-display text-display max-w-3xl text-on-surface tracking-tight mb-space-md">
                    Solusi Digital yang Kami Bangun
                </h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mb-space-xl">
                    Lihat bagaimana kami membantu bisnis melalui website, toko online, custom system, automation, dan AI.
                    Dirancang untuk hasil operasional dan komersial yang nyata.
                </p>
                <div class="flex flex-wrap items-center justify-center gap-space-md mb-space-2xl">
                    <a class="inline-flex items-center gap-2 bg-primary-container text-on-primary font-label-md text-label-md px-6 py-3.5 rounded-lg shadow-sm hover:bg-secondary-container transition-all"
                        href="https://wa.me/628123456789">
                        <span class="material-symbols-outlined text-[20px]">chat</span>
                        Diskusikan Project Anda
                    </a>
                    <a class="inline-flex items-center gap-2 bg-surface-container-low text-on-surface font-label-md text-label-md px-6 py-3.5 rounded-lg hover:bg-surface-container transition-colors"
                        href="#projects-grid">
                        Lihat Semua Portofolio
                        <span class="material-symbols-outlined text-[18px]">arrow_downward</span>
                    </a>
                </div>
            </div>
        </section>
        <!-- SECTION 3: PORTFOLIO FILTER & 4: PROJECT GRID (Unified Container) -->
        <section class="w-full py-space-3xl bg-surface-container-lowest" id="projects-grid">
            <div class="max-w-[1200px] mx-auto px-6">
                <!-- Section Title Header -->
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-space-xl gap-4">
                    <div>
                        <span id="studikasus"
                            class="text-primary font-label-sm text-label-sm font-bold uppercase tracking-wider block mb-1">Daftar
                            Studi Kasus</span>
                        <h2 class="font-headline-lg text-headline-lg text-on-surface">Semua Project Terpilih</h2>
                    </div>
                </div>
                <!-- Filter Pills -->
                <div class="flex flex-wrap gap-2.5 mb-space-xl" id="filter-container">
                    @foreach ($categoryprojects as $categoryproject)
                        <x-tombolfilterportfolio :categoryproject="$categoryproject" />
                    @endforeach
                </div>
                <hr class="border-2 border-secondary my-4">
                <!-- 2-COLUMN PROJECT GRID -->
                <div class="" id="projects-wrapper">
                    <div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-lg" id="article-grid">
                            <!-- CARDS -->
                            @foreach ($projects as $project)
                                <x-portfoliocard :project="$project" />
                            @endforeach
                        </div>
                    </div>
                </div>

        </section>
        <!-- SECTION 5: RESULTS / OUR APPROACH (Dark Corporate Section) -->
        <section class="w-full py-space-3xl bg-inverse-surface text-inverse-on-surface my-space-md">
            <div class="max-w-[1200px] mx-auto px-6">
                <div class="flex flex-col gap-space-2xl">
                    <div class="max-w-2xl">
                        <span
                            class="px-3 py-1 rounded-full bg-primary-container text-on-primary font-label-sm text-label-sm uppercase font-bold tracking-wider inline-block mb-space-sm">
                            Our Approach
                        </span>
                        <h2 class="font-headline-xl text-headline-xl text-white tracking-tight">
                            Bukan Hanya Membuat. Kami Menyelesaikan Masalah.
                        </h2>
                        <p class="font-body-md text-body-md text-neutral-300 mt-2">
                            Setiap project dimulai dari memahami proses bisnis, hambatan operasional, dan alur konversi
                            Anda—bukan
                            sekadar memilih tumpukan teknologi populer.
                        </p>
                    </div>
                    <!-- 4 Pillars Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="p-6 rounded-xl bg-neutral-900 flex flex-col gap-3">
                            <div
                                class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-primary-fixed">
                                <span class="material-symbols-outlined text-[24px]">web</span>
                            </div>
                            <h3 class="font-title-md text-title-md font-bold text-white">Website</h3>
                            <p class="font-body-sm text-body-sm text-neutral-400">
                                Bangun kredibilitas bisnis dan hadir secara profesional di hadapan calon mitra dan klien
                                korporasi
                                dengan kecepatan loading tinggi.
                            </p>
                        </div>
                        <div class="p-6 rounded-xl bg-neutral-900 flex flex-col gap-3">
                            <div
                                class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-primary-fixed">
                                <span class="material-symbols-outlined text-[24px]">storefront</span>
                            </div>
                            <h3 class="font-title-md text-title-md font-bold text-white">E-Commerce</h3>
                            <p class="font-body-sm text-body-sm text-neutral-400">
                                Bantu bisnis menjual online 24/7 tanpa potongan komisi platform pihak ketiga, dengan kontrol
                                100% atas
                                data pembeli.
                            </p>
                        </div>
                        <div class="p-6 rounded-xl bg-neutral-900 flex flex-col gap-3">
                            <div
                                class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-primary-fixed">
                                <span class="material-symbols-outlined text-[24px]">dashboard</span>
                            </div>
                            <h3 class="font-title-md text-title-md font-bold text-white">System &amp; POS</h3>
                            <p class="font-body-sm text-body-sm text-neutral-400">
                                Digitalisasi operasional kasir, stok gudang, dan pembukuan dalam satu kontrol cloud yang
                                bisa dipantau
                                langsung dari smartphone.
                            </p>
                        </div>
                        <div class="p-6 rounded-xl bg-neutral-900 flex flex-col gap-3">
                            <div
                                class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center text-primary-fixed">
                                <span class="material-symbols-outlined text-[24px]">smart_toy</span>
                            </div>
                            <h3 class="font-title-md text-title-md font-bold text-white">Automation &amp; AI</h3>
                            <p class="font-body-sm text-body-sm text-neutral-400">
                                Kurangi pekerjaan manual berulang hingga 70% dan layani respon pertanyaan pelanggan secara
                                instan
                                siang maupun malam.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- SECTION 6: HOW WE BUILD (From Idea to Solution) -->
        <section class="w-full py-space-3xl bg-surface-container-lowest">
            <div class="max-w-[1200px] mx-auto px-6">
                <div class="text-center max-w-2xl mx-auto mb-space-2xl">
                    <span
                        class="px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm uppercase font-bold tracking-wider inline-block mb-space-sm">
                        From Idea To Solution
                    </span>
                    <h2 class="font-headline-xl text-headline-xl text-on-surface">Bagaimana Kami Mengerjakan Project</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-2">
                        Tahapan terstruktur yang memastikan setiap fitur dibangun tepat sasaran sesuai anggaran dan
                        kebutuhan riil
                        operasional Anda.
                    </p>
                </div>
                <!-- 4 Clear Step Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-3">
                        <div class="font-display text-headline-xl text-primary font-extrabold">01</div>
                        <h3 class="font-title-md text-title-md font-bold text-on-surface">Problem Discovery</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Memahami masalah, beban kerja manual tim, dan kebutuhan bisnis Anda secara mendalam melalui sesi
                            audit
                            awal.
                        </p>
                    </div>
                    <div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-3">
                        <div class="font-display text-headline-xl text-primary font-extrabold">02</div>
                        <h3 class="font-title-md text-title-md font-bold text-on-surface">Solution Design</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Menentukan arsitektur website, sistem, skema automation, atau model AI yang paling tepat,
                            efektif, dan
                            hemat biaya.
                        </p>
                    </div>
                    <div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-3">
                        <div class="font-display text-headline-xl text-primary font-extrabold">03</div>
                        <h3 class="font-title-md text-title-md font-bold text-on-surface">Build &amp; Integrate</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Merancang UI/UX intuitif, menulis kode bersih, dan mengintegrasikan antar layanan (API, Payment,
                            WhatsApp) berstandar tinggi.
                        </p>
                    </div>
                    <div class="p-6 rounded-xl bg-surface-container-low flex flex-col gap-3">
                        <div class="font-display text-headline-xl text-primary font-extrabold">04</div>
                        <h3 class="font-title-md text-title-md font-bold text-on-surface">Launch &amp; Improve</h3>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Melakukan quality control ketat, melatih tim Anda menggunakan sistem, dan menyediakan
                            pendampingan
                            teknis jangka panjang.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- SECTION 7: LARGE ORANGE CTA SECTION -->
        <section class="w-full py-space-3xl bg-surface">
            <div class="max-w-[1200px] mx-auto px-6">
                <div
                    class="w-full bg-primary-container text-on-primary rounded-3xl p-8 lg:p-16 text-center shadow-lg flex flex-col items-center">
                    <span
                        class="px-3 py-1 rounded-full bg-white/20 text-white font-label-sm text-label-sm uppercase font-bold tracking-wider mb-space-md">
                        Have A Project?
                    </span>
                    <h2
                        class="font-display text-headline-xl lg:text-display text-white tracking-tight max-w-3xl mb-space-md">
                        Punya Project yang Ingin Dibangun?
                    </h2>
                    <p class="font-body-lg text-body-lg text-white/90 max-w-2xl mb-space-xl">
                        Ceritakan kebutuhan bisnis Anda. Kami bantu memetakan solusi praktis mulai dari website, toko
                        online,
                        custom web app, POS, otomatisasi alur kerja, hingga asisten AI.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-space-md w-full max-w-md">
                        <a class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#111111] text-white hover:bg-black font-label-md text-label-md px-8 py-4 rounded-xl shadow-md transition-all"
                            href="https://wa.me/628123456789">
                            <span class="material-symbols-outlined text-[20px]">chat</span>
                            Diskusikan via WhatsApp
                        </a>
                        <a class="w-full sm:w-auto inline-flex items-center justify-center bg-white text-on-surface hover:bg-surface-container-low font-label-md text-label-md px-8 py-4 rounded-xl shadow-md transition-all font-bold"
                            data-path="layanan" href="#">
                            Lihat Layanan Lengkap
                        </a>
                    </div>
                </div>
            </div>
        </section>
        
    </div>
@endsection
