@extends('layouts.app')

@section('content')
    <div class="flex flex-col w-full">
        <!-- SECTION 1: PORTFOLIO HERO -->
        <section class="w-full py-space-3xl bg-surface-container-lowest">
            <div class="max-w-[1200px] mx-auto px-6 text-center flex flex-col items-center">
                <div
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm tracking-wider uppercase mb-space-md">
                    <span class="w-2 h-2 rounded-full bg-primary-container"></span>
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
                        <span
                            class="text-primary font-label-sm text-label-sm font-bold uppercase tracking-wider block mb-1">Daftar
                            Studi Kasus</span>
                        <h2 class="font-headline-lg text-headline-lg text-on-surface">Semua Project Terpilih</h2>
                    </div>
                    <p class="font-body-sm text-body-sm text-on-surface-variant max-w-md">
                        Filter berdasarkan kategori untuk meninjau kecocokan arsitektur teknologi dengan model operasional
                        bisnis
                        Anda.
                    </p>
                </div>
                <!-- Filter Pills -->
                <div class="flex flex-wrap gap-2.5 mb-space-2xl" id="filter-container">
                    <button
                        class="filter-btn px-5 py-2.5 rounded-full font-label-md text-label-md bg-primary-container text-on-primary font-semibold shadow-sm transition-all"
                        onclick="filterProjects('all', this)">
                        Semua
                    </button>
                    <button
                        class="filter-btn px-5 py-2.5 rounded-full font-label-md text-label-md bg-surface-container text-on-surface hover:bg-surface-container-high transition-all"
                        onclick="filterProjects('website', this)">
                        Website
                    </button>
                    <button
                        class="filter-btn px-5 py-2.5 rounded-full font-label-md text-label-md bg-surface-container text-on-surface hover:bg-surface-container-high transition-all"
                        onclick="filterProjects('ecommerce', this)">
                        E-commerce
                    </button>
                    <button
                        class="filter-btn px-5 py-2.5 rounded-full font-label-md text-label-md bg-surface-container text-on-surface hover:bg-surface-container-high transition-all"
                        onclick="filterProjects('webapp', this)">
                        Web App
                    </button>
                    <button
                        class="filter-btn px-5 py-2.5 rounded-full font-label-md text-label-md bg-surface-container text-on-surface hover:bg-surface-container-high transition-all"
                        onclick="filterProjects('pos', this)">
                        POS
                    </button>
                    <button
                        class="filter-btn px-5 py-2.5 rounded-full font-label-md text-label-md bg-surface-container text-on-surface hover:bg-surface-container-high transition-all"
                        onclick="filterProjects('automation', this)">
                        Automation
                    </button>
                    <button
                        class="filter-btn px-5 py-2.5 rounded-full font-label-md text-label-md bg-surface-container text-on-surface hover:bg-surface-container-high transition-all"
                        onclick="filterProjects('aichatbot', this)">
                        AI Chatbot
                    </button>
                </div>
                <!-- 2-COLUMN PROJECT GRID -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8" id="projects-wrapper">
                    <!-- PROJECT 01: E-COMMERCE -->
                    <article
                        class="project-card flex flex-col rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden hover:shadow-md transition-shadow"
                        data-category="ecommerce">
                        <!-- Visual Mockup Container -->
                        <div class="w-full bg-surface-container-low p-6 flex flex-col justify-between">
                            <div class="w-full bg-surface-container-lowest rounded-xl shadow-sm p-4">
                                <div class="flex items-center justify-between pb-3">
                                    <span class="font-title-md text-sm font-bold text-on-surface">Puncak Jaya Gear</span>
                                    <span class="flex items-center gap-1 text-xs text-primary font-bold">
                                        <span class="material-symbols-outlined text-[16px]">shopping_cart</span> (3)
                                    </span>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="bg-surface-container p-2.5 rounded-lg flex flex-col gap-1">
                                        <div
                                            class="h-20 bg-surface-container-high rounded flex items-center justify-center text-on-surface-variant">
                                            <span
                                                class="material-symbols-outlined text-[32px] text-tertiary">backpack</span>
                                        </div>
                                        <span class="font-label-sm text-[12px] font-bold text-on-surface truncate">Carrier
                                            Ultra
                                            60L</span>
                                        <span class="font-label-sm text-[12px] text-primary-container font-extrabold">Rp
                                            899.000</span>
                                    </div>
                                    <div class="bg-surface-container p-2.5 rounded-lg flex flex-col gap-1">
                                        <div
                                            class="h-20 bg-surface-container-high rounded flex items-center justify-center text-on-surface-variant">
                                            <span class="material-symbols-outlined text-[32px] text-tertiary">camping</span>
                                        </div>
                                        <span class="font-label-sm text-[12px] font-bold text-on-surface truncate">Tenda
                                            Dome Pro
                                            4P</span>
                                        <span class="font-label-sm text-[12px] text-primary-container font-extrabold">Rp
                                            1.250.000</span>
                                    </div>
                                </div>
                                <!-- Payment Gateway Badges -->
                                <div
                                    class="mt-3 pt-2 flex items-center justify-between text-[11px] text-on-surface-variant">
                                    <span>Metode Pembayaran:</span>
                                    <span class="font-semibold text-on-surface">QRIS Instant • VA Bank • PayLater</span>
                                </div>
                            </div>
                        </div>
                        <!-- Content Body -->
                        <div class="p-6 md:p-8 flex flex-col flex-grow justify-between gap-5">
                            <div class="flex flex-col gap-2.5">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-primary font-label-sm text-[11px] uppercase font-bold">E-Commerce</span>
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Outdoor Adventure
                                    Online Store
                                </h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Toko online berkecepatan tinggi untuk brand perlengkapan outdoor dengan katalog dinamis,
                                    multi-varian, integrasi payment gateway otomatis, serta manajemen order langsung ke
                                    logistik.
                                </p>
                                <!-- Features -->
                                <div class="flex flex-wrap gap-1.5 pt-2">
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">WooCommerce</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Product
                                        Catalog</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Payment
                                        Gateway (QRIS)</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Order
                                        Management</span>
                                </div>
                            </div>
                            <div class="pt-4 flex items-center justify-between">
                                <div class="text-xs text-on-surface-variant font-label-sm">
                                    Tech: WordPress • WooCommerce • Midtrans
                                </div>
                                <a class="inline-flex items-center gap-1 font-label-md text-label-md font-bold text-primary hover:text-secondary-container transition-colors"
                                    href="https://wa.me/628123456789">
                                    View Project <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                    <!-- PROJECT 02: COMPANY PROFILE -->
                    <article
                        class="project-card flex flex-col rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden hover:shadow-md transition-shadow"
                        data-category="website">
                        <!-- Visual Mockup Container -->
                        <div class="w-full bg-surface-container-low p-6 flex flex-col justify-between">
                            <div class="w-full bg-surface-container-lowest rounded-xl shadow-sm p-4">
                                <div
                                    class="w-full bg-surface-container-high px-3 py-1.5 rounded flex items-center gap-1.5 mb-3">
                                    <div class="w-2 h-2 rounded-full bg-error"></div>
                                    <div class="w-2 h-2 rounded-full bg-[#fbbc04]"></div>
                                    <div class="w-2 h-2 rounded-full bg-[#34a853]"></div>
                                    <span
                                        class="text-[10px] text-on-surface-variant ml-2">indocitra-engineering.co.id</span>
                                </div>
                                <div
                                    class="h-24 rounded-lg bg-inverse-surface text-inverse-on-surface p-4 flex flex-col justify-center gap-1">
                                    <span class="text-[10px] uppercase font-bold text-primary-fixed">General Contractor
                                        &amp;
                                        Engineering</span>
                                    <div class="font-headline-sm text-sm font-bold text-white">Membangun Fondasi Masa Depan
                                        Industri
                                    </div>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-[10px] bg-white/20 px-2 py-0.5 rounded">ISO 9001:2015</span>
                                        <span class="text-[10px] bg-white/20 px-2 py-0.5 rounded">B2B Verified</span>
                                    </div>
                                </div>
                                <div class="grid grid-cols-3 gap-2 mt-3 text-center">
                                    <div class="p-2 rounded bg-surface-container">
                                        <div class="font-bold text-xs text-on-surface">15+ Thn</div>
                                        <div class="text-[10px] text-on-surface-variant">Pengalaman</div>
                                    </div>
                                    <div class="p-2 rounded bg-surface-container">
                                        <div class="font-bold text-xs text-on-surface">240+</div>
                                        <div class="text-[10px] text-on-surface-variant">Proyek Sipil</div>
                                    </div>
                                    <div class="p-2 rounded bg-surface-container">
                                        <div class="font-bold text-xs text-on-surface">99.8%</div>
                                        <div class="text-[10px] text-on-surface-variant">On-Time SLA</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Content Body -->
                        <div class="p-6 md:p-8 flex flex-col flex-grow justify-between gap-5">
                            <div class="flex flex-col gap-2.5">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-sm text-[11px] uppercase font-bold">Company
                                        Profile</span>
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Professional
                                    Company Website
                                </h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Website company profile enterprise untuk meningkatkan kredibilitas tender, presentasi
                                    portfolio
                                    proyek skala besar, serta direct capture form terhubung ke tim sales via WhatsApp.
                                </p>
                                <!-- Features -->
                                <div class="flex flex-wrap gap-1.5 pt-2">
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Company
                                        Profile</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Services
                                        Directory</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Project
                                        Showcase</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">WhatsApp
                                        Direct Lead</span>
                                </div>
                            </div>
                            <div class="pt-4 flex items-center justify-between">
                                <div class="text-xs text-on-surface-variant font-label-sm">
                                    Tech: WordPress • Bricks Builder • SEO Ready
                                </div>
                                <a class="inline-flex items-center gap-1 font-label-md text-label-md font-bold text-primary hover:text-secondary-container transition-colors"
                                    href="https://wa.me/628123456789">
                                    View Project <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                    <!-- PROJECT 03: POS / WEB APPLICATION -->
                    <article
                        class="project-card flex flex-col rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden hover:shadow-md transition-shadow"
                        data-category="pos webapp">
                        <!-- Visual Mockup Container -->
                        <div class="w-full bg-surface-container-low p-6 flex flex-col justify-between">
                            <div class="w-full bg-surface-container-lowest rounded-xl shadow-sm p-4">
                                <!-- KPI Row -->
                                <div class="grid grid-cols-4 gap-2 mb-3">
                                    <div class="p-2 bg-primary-fixed/40 rounded">
                                        <div class="text-[9px] font-bold text-primary-container">SALES HARI INI</div>
                                        <div class="font-title-md text-xs font-bold text-on-surface">Rp 8.450.000</div>
                                    </div>
                                    <div class="p-2 bg-surface-container rounded">
                                        <div class="text-[9px] font-bold text-on-surface-variant">TRANSAKSI</div>
                                        <div class="font-title-md text-xs font-bold text-on-surface">124 Struk</div>
                                    </div>
                                    <div class="p-2 bg-surface-container rounded">
                                        <div class="text-[9px] font-bold text-on-surface-variant">TOTAL ITEM</div>
                                        <div class="font-title-md text-xs font-bold text-on-surface">486 SKU</div>
                                    </div>
                                    <div class="p-2 bg-error-container rounded">
                                        <div class="text-[9px] font-bold text-error">STOK KRITIS</div>
                                        <div class="font-title-md text-xs font-bold text-error">14 Item</div>
                                    </div>
                                </div>
                                <!-- Mini Visual Bar Chart -->
                                <div class="p-3 bg-surface-container rounded-lg">
                                    <div class="text-[10px] font-bold text-on-surface-variant mb-2">Tren Penjualan Kasir (7
                                        Jam
                                        Terakhir)</div>
                                    <div class="flex items-end justify-between h-14 gap-2 pt-2">
                                        <div class="w-full bg-primary-fixed-dim rounded-t h-[40%]"></div>
                                        <div class="w-full bg-primary-fixed-dim rounded-t h-[65%]"></div>
                                        <div class="w-full bg-primary-fixed-dim rounded-t h-[50%]"></div>
                                        <div class="w-full bg-primary-fixed-dim rounded-t h-[80%]"></div>
                                        <div class="w-full bg-primary-container rounded-t h-[95%]"></div>
                                        <div class="w-full bg-primary-fixed-dim rounded-t h-[70%]"></div>
                                        <div class="w-full bg-primary-fixed-dim rounded-t h-[60%]"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Content Body -->
                        <div class="p-6 md:p-8 flex flex-col flex-grow justify-between gap-5">
                            <div class="flex flex-col gap-2.5">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-[11px] uppercase font-bold">POS
                                        / Web Application</span>
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">POS &amp; Inventory
                                    Management
                                </h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Sistem web-app multi-cabang untuk mencatat transaksi kasir secara instan, pemotongan
                                    stok otomatis
                                    real-time, pencatatan piutang pelanggan, dan analitik laporan laba-rugi harian.
                                </p>
                                <!-- Features -->
                                <div class="flex flex-wrap gap-1.5 pt-2">
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Point
                                        of
                                        Sale</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Inventory
                                        Multi-Outlet</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Customer
                                        CRM</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Sales
                                        Report Dashboard</span>
                                </div>
                            </div>
                            <div class="pt-4 flex items-center justify-between">
                                <div class="text-xs text-on-surface-variant font-label-sm">
                                    Tech: Web Application • Database • REST API
                                </div>
                                <a class="inline-flex items-center gap-1 font-label-md text-label-md font-bold text-primary hover:text-secondary-container transition-colors"
                                    href="https://wa.me/628123456789">
                                    View Case Study <span
                                        class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                    <!-- PROJECT 04: CLINIC WEBSITE -->
                    <article
                        class="project-card flex flex-col rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden hover:shadow-md transition-shadow"
                        data-category="website webapp">
                        <!-- Visual Mockup Container -->
                        <div class="w-full bg-surface-container-low p-6 flex flex-col justify-between">
                            <div class="w-full bg-surface-container-lowest rounded-xl shadow-sm p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="w-6 h-6 rounded-full bg-primary-container text-white flex items-center justify-center text-xs font-bold">
                                            K</div>
                                        <span class="font-title-md text-xs font-bold text-on-surface">Klinik Gigi Sehat
                                            Harmoni</span>
                                    </div>
                                    <span class="text-[11px] text-primary font-bold">Live Cal</span>
                                </div>
                                <div class="rounded-lg bg-surface-container p-3 flex flex-col gap-2">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-bold text-on-surface">Pilih Spesialis:</span>
                                        <span class="text-primary-container font-semibold">drg. Amanda (Konservasi
                                            Gigi)</span>
                                    </div>
                                    <div class="grid grid-cols-4 gap-1.5 text-center text-[10px]">
                                        <div class="p-1.5 rounded bg-surface-container-low text-neutral-400">10:00 (Booked)
                                        </div>
                                        <div class="p-1.5 rounded bg-surface-container-lowest text-on-surface">11:30</div>
                                        <div class="p-1.5 rounded bg-primary-container text-on-primary font-bold">14:00
                                        </div>
                                        <div class="p-1.5 rounded bg-surface-container-lowest text-on-surface">16:30</div>
                                    </div>
                                </div>
                                <div
                                    class="mt-2.5 p-2 rounded bg-surface-container-high text-[11px] text-on-surface-variant flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px] text-primary">calendar_month</span>
                                    <span>Terkoneksi langsung ke Google Calendar Resepsionis</span>
                                </div>
                            </div>
                        </div>
                        <!-- Content Body -->
                        <div class="p-6 md:p-8 flex flex-col flex-grow justify-between gap-5">
                            <div class="flex flex-col gap-2.5">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-sm text-[11px] uppercase font-bold">Clinic
                                        Website</span>
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Clinic Website
                                    &amp; Booking
                                </h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Platform digital klinik kesehatan yang memudahkan calon pasien melihat profil dokter,
                                    tarif layanan,
                                    memilih jadwal kunjungan tanpa antrean, dan menerima konfirmasi via WhatsApp.
                                </p>
                                <!-- Features -->
                                <div class="flex flex-wrap gap-1.5 pt-2">
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Doctor
                                        Profile</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Service
                                        Directory</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Interactive
                                        Slot Booking</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Google
                                        Calendar API</span>
                                </div>
                            </div>
                            <div class="pt-4 flex items-center justify-between">
                                <div class="text-xs text-on-surface-variant font-label-sm">
                                    Tech: WordPress • Custom Booking Engine • Calendar API
                                </div>
                                <a class="inline-flex items-center gap-1 font-label-md text-label-md font-bold text-primary hover:text-secondary-container transition-colors"
                                    href="https://wa.me/628123456789">
                                    View Project <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                    <!-- PROJECT 05: BUSINESS AUTOMATION -->
                    <article
                        class="project-card flex flex-col rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden hover:shadow-md transition-shadow"
                        data-category="automation">
                        <!-- Visual Mockup Container -->
                        <div class="w-full bg-surface-container-low p-6 flex flex-col justify-between">
                            <div class="w-full bg-surface-container-lowest rounded-xl shadow-sm p-4">
                                <!-- Visual Node Workflow -->
                                <div class="text-[10px] font-bold text-on-surface-variant mb-2">WORKFLOW EXECUTION: 23:59
                                    WIB DAILY
                                </div>
                                <div class="flex items-center justify-between gap-1 text-[10px] font-label-sm text-center">
                                    <div class="p-2 rounded bg-surface-container flex flex-col items-center">
                                        <span class="material-symbols-outlined text-[18px] text-on-surface">database</span>
                                        <span>Data POS</span>
                                    </div>
                                    <span class="text-primary-container font-bold">→</span>
                                    <div
                                        class="p-2 rounded bg-primary-fixed text-primary flex flex-col items-center font-bold">
                                        <span class="material-symbols-outlined text-[18px]">account_tree</span>
                                        <span>n8n Engine</span>
                                    </div>
                                    <span class="text-primary-container font-bold">→</span>
                                    <div class="p-2 rounded bg-surface-container flex flex-col items-center">
                                        <span
                                            class="material-symbols-outlined text-[18px] text-error">picture_as_pdf</span>
                                        <span>PDF Rekap</span>
                                    </div>
                                    <span class="text-primary-container font-bold">→</span>
                                    <div
                                        class="p-2 rounded bg-[#EAF7EE] text-[#1E7E34] flex flex-col items-center font-bold">
                                        <span class="material-symbols-outlined text-[18px]">send</span>
                                        <span>Email Owner</span>
                                    </div>
                                </div>
                                <!-- Mini Output Preview -->
                                <div
                                    class="mt-3 p-2.5 rounded bg-surface-container flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[20px] text-error">description</span>
                                        <span class="font-medium text-on-surface">Laporan_Harian_24Okt.pdf</span>
                                    </div>
                                    <span class="text-[11px] text-primary-container font-bold">Auto Sent (0.4s)</span>
                                </div>
                            </div>
                        </div>
                        <!-- Content Body -->
                        <div class="p-6 md:p-8 flex flex-col flex-grow justify-between gap-5">
                            <div class="flex flex-col gap-2.5">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-primary font-label-sm text-[11px] uppercase font-bold">Business
                                        Automation</span>
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Automatic Daily
                                    Business
                                    Report</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Workflow otomatis yang mengumpulkan transaksi seluruh cabang setiap tengah malam,
                                    mengolahnya
                                    menjadi laporan performa ringkas berformat PDF, dan menyimpannya di Google Drive serta
                                    email owner.
                                </p>
                                <!-- Features -->
                                <div class="flex flex-wrap gap-1.5 pt-2">
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Automatic
                                        Report</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">PDF
                                        Generation</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Google
                                        Drive Archive</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Email
                                        Executive Brief</span>
                                </div>
                            </div>
                            <div class="pt-4 flex items-center justify-between">
                                <div class="text-xs text-on-surface-variant font-label-sm">
                                    Tech: n8n • Google Sheets • Google Drive • Email API
                                </div>
                                <a class="inline-flex items-center gap-1 font-label-md text-label-md font-bold text-primary hover:text-secondary-container transition-colors"
                                    href="https://wa.me/628123456789">
                                    View Workflow <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                    <!-- PROJECT 06: AI CHATBOT -->
                    <article
                        class="project-card flex flex-col rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden hover:shadow-md transition-shadow"
                        data-category="aichatbot automation">
                        <!-- Visual Mockup Container -->
                        <div class="w-full bg-surface-container-low p-6 flex flex-col justify-between">
                            <div class="w-full bg-surface-container-lowest rounded-xl shadow-sm p-4">
                                <!-- Chat Mockup -->
                                <div class="w-full bg-[#075E54] text-white p-2.5 rounded-t-lg flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-xs">
                                        <span class="material-symbols-outlined text-[16px]">smart_toy</span>
                                    </div>
                                    <div class="text-xs font-bold">AI Assistant Reservasi</div>
                                </div>
                                <div class="p-3 bg-[#E5DDD5] flex flex-col gap-2 rounded-b-lg text-xs">
                                    <!-- User Msg -->
                                    <div
                                        class="self-end bg-[#DCF8C6] p-2 rounded-lg max-w-[85%] text-on-surface shadow-sm">
                                        Saya ingin booking dokter umum besok sore apakah masih ada slot?
                                    </div>
                                    <!-- AI Status -->
                                    <div class="self-start text-[10px] text-neutral-500 flex items-center gap-1">
                                        <span class="w-2 h-2 rounded-full bg-primary-container animate-pulse"></span>
                                        Checking Google Calendar real-time...
                                    </div>
                                    <!-- AI Bot Msg -->
                                    <div class="self-start bg-white p-2 rounded-lg max-w-[85%] text-on-surface shadow-sm">
                                        Besok dokter umum siap melayani. Tersedia jam <strong>16:00 WIB</strong> dan
                                        <strong>18:30
                                            WIB</strong>. Boleh minta nama lengkap untuk kami reserve sekarang?
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Content Body -->
                        <div class="p-6 md:p-8 flex flex-col flex-grow justify-between gap-5">
                            <div class="flex flex-col gap-2.5">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-primary font-label-sm text-[11px] uppercase font-bold">AI
                                        Chatbot</span>
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">AI Booking
                                    Assistant</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Agen kecerdasan buatan berbasis LLM terintegrasi WhatsApp untuk menjawab FAQ pelanggan,
                                    memeriksa
                                    ketersediaan slot jadwal secara mandiri, dan mencatat reservasi ke database tanpa admin
                                    manual.
                                </p>
                                <!-- Features -->
                                <div class="flex flex-wrap gap-1.5 pt-2">
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">AI
                                        Chatbot LLM</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Auto
                                        Booking</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Calendar
                                        Validation</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">WhatsApp
                                        Cloud API</span>
                                </div>
                            </div>
                            <div class="pt-4 flex items-center justify-between">
                                <div class="text-xs text-on-surface-variant font-label-sm">
                                    Tech: WhatsApp API • OpenAI / Claude • Make Webhook
                                </div>
                                <a class="inline-flex items-center gap-1 font-label-md text-label-md font-bold text-primary hover:text-secondary-container transition-colors"
                                    href="https://wa.me/628123456789">
                                    View Case Study <span
                                        class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                    <!-- PROJECT 07: CUSTOM WEB APP -->
                    <article
                        class="project-card flex flex-col rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden hover:shadow-md transition-shadow"
                        data-category="webapp">
                        <!-- Visual Mockup Container -->
                        <div class="w-full bg-surface-container-low p-6 flex flex-col justify-between">
                            <div class="w-full bg-surface-container-lowest rounded-xl shadow-sm p-4">
                                <div class="flex items-center justify-between pb-2 mb-2">
                                    <div class="text-xs font-bold text-on-surface">Papan Operasional Harian</div>
                                    <span
                                        class="text-[10px] bg-primary-fixed text-primary px-2 py-0.5 rounded font-bold">Live
                                        Status</span>
                                </div>
                                <!-- Mini Kanban Columns -->
                                <div class="grid grid-cols-3 gap-2">
                                    <div class="bg-surface-container p-2 rounded">
                                        <div class="text-[9px] font-bold text-on-surface-variant mb-1">QUEUED (4)</div>
                                        <div
                                            class="bg-surface-container-lowest p-1.5 rounded shadow-xs text-[10px] font-medium mb-1">
                                            Audit Dokumen PT A</div>
                                        <div
                                            class="bg-surface-container-lowest p-1.5 rounded shadow-xs text-[10px] font-medium">
                                            Kirim
                                            Sampel Lab</div>
                                    </div>
                                    <div class="bg-surface-container p-2 rounded">
                                        <div class="text-[9px] font-bold text-primary-container mb-1">PROGRESS (3)</div>
                                        <div
                                            class="bg-surface-container-lowest p-1.5 rounded shadow-xs text-[10px] font-medium mb-1 border-l-2 border-primary-container">
                                            QC Batch #801</div>
                                        <div
                                            class="bg-surface-container-lowest p-1.5 rounded shadow-xs text-[10px] font-medium">
                                            Drafting
                                            Kontrak</div>
                                    </div>
                                    <div class="bg-surface-container p-2 rounded">
                                        <div class="text-[9px] font-bold text-[#1E7E34] mb-1">DONE TODAY (9)</div>
                                        <div
                                            class="bg-surface-container-lowest p-1.5 rounded shadow-xs text-[10px] font-medium text-neutral-400 line-through">
                                            Invoice #1092</div>
                                        <div
                                            class="bg-surface-container-lowest p-1.5 rounded shadow-xs text-[10px] font-medium text-neutral-400 line-through">
                                            Dispatch Truk #4</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Content Body -->
                        <div class="p-6 md:p-8 flex flex-col flex-grow justify-between gap-5">
                            <div class="flex flex-col gap-2.5">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-[11px] uppercase font-bold">Custom
                                        Web App</span>
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Business Operations
                                    Dashboard
                                </h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Aplikasi internal terpusat untuk monitoring workflow manufaktur &amp; logistik,
                                    penugasan tugas
                                    multi-level admin, tracking SLA pengerjaan, dan pencatatan riwayat audit operasional.
                                </p>
                                <!-- Features -->
                                <div class="flex flex-wrap gap-1.5 pt-2">
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Multi-Role
                                        User</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Task
                                        Pipeline</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Operational
                                        SLA</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Real-time
                                        Push Alert</span>
                                </div>
                            </div>
                            <div class="pt-4 flex items-center justify-between">
                                <div class="text-xs text-on-surface-variant font-label-sm">
                                    Tech: Custom Web App • Vue / React • PostgreSQL
                                </div>
                                <a class="inline-flex items-center gap-1 font-label-md text-label-md font-bold text-primary hover:text-secondary-container transition-colors"
                                    href="https://wa.me/628123456789">
                                    View Project <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                    <!-- PROJECT 08: AUTOMATION -->
                    <article
                        class="project-card flex flex-col rounded-2xl bg-surface-container-lowest shadow-sm overflow-hidden hover:shadow-md transition-shadow"
                        data-category="automation">
                        <!-- Visual Mockup Container -->
                        <div class="w-full bg-surface-container-low p-6 flex flex-col justify-between">
                            <div class="w-full bg-surface-container-lowest rounded-xl shadow-sm p-4">
                                <!-- Workflow diagram -->
                                <div class="flex items-center justify-between text-[10px] font-label-sm mb-3">
                                    <span class="px-2 py-1 rounded bg-surface-container">Gudang Database</span>
                                    <span class="text-primary font-bold">→ Trigger Limit</span>
                                    <span class="px-2 py-1 rounded bg-error-container text-error font-bold">Stok &lt; 5
                                        Unit</span>
                                    <span class="text-primary font-bold">→</span>
                                    <span class="px-2 py-1 rounded bg-[#25D366]/20 text-[#075E54] font-bold">WhatsApp
                                        Admin</span>
                                </div>
                                <!-- Real Alert Box Mockup -->
                                <div
                                    class="p-3 rounded-lg bg-inverse-surface text-inverse-on-surface flex items-start gap-2.5">
                                    <span
                                        class="material-symbols-outlined text-primary-container text-[20px]">warning</span>
                                    <div class="text-xs">
                                        <div class="font-bold text-primary-container">ALERT OTOMATIS: Sisa Stok Menipis
                                        </div>
                                        <p class="text-neutral-300 mt-0.5">
                                            Produk: <strong>Beras Premium 5kg (SKU-291)</strong> tersisa <strong>3
                                                unit</strong> di Cabang
                                            Kemang. Link restock supplier siap diakses.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Content Body -->
                        <div class="p-6 md:p-8 flex flex-col flex-grow justify-between gap-5">
                            <div class="flex flex-col gap-2.5">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-primary font-label-sm text-[11px] uppercase font-bold">Automation</span>
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">Inventory Stock
                                    Alert</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Sistem peringatan dini otomatis yang mendeteksi penurunan level stok gudang di bawah
                                    threshold batas
                                    aman dan langsung menembakkan instruksi pembelian via WhatsApp ke divisi procurement.
                                </p>
                                <!-- Features -->
                                <div class="flex flex-wrap gap-1.5 pt-2">
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Real-time
                                        Stock Monitor</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Threshold
                                        Dynamic Rules</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Direct
                                        WhatsApp Alert</span>
                                    <span
                                        class="px-2 py-1 rounded bg-surface-container text-on-surface font-label-sm text-xs">Admin
                                        Purchase Routing</span>
                                </div>
                            </div>
                            <div class="pt-4 flex items-center justify-between">
                                <div class="text-xs text-on-surface-variant font-label-sm">
                                    Tech: Webhook • Database Trigger • WhatsApp Cloud API
                                </div>
                                <a class="inline-flex items-center gap-1 font-label-md text-label-md font-bold text-primary hover:text-secondary-container transition-colors"
                                    href="https://wa.me/628123456789">
                                    View Workflow <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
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
        <!-- Client-side Category Filter Behavior -->
        <script>
            function filterProjects(category, btnElement) {
                // 1. Update pill styling states
                const allButtons = document.querySelectorAll('.filter-btn');
                allButtons.forEach(btn => {
                    btn.classList.remove('bg-primary-container', 'text-on-primary', 'font-semibold', 'shadow-sm');
                    btn.classList.add('bg-surface-container', 'text-on-surface');
                });

                btnElement.classList.remove('bg-surface-container', 'text-on-surface');
                btnElement.classList.add('bg-primary-container', 'text-on-primary', 'font-semibold', 'shadow-sm');

                // 2. Filter project cards
                const cards = document.querySelectorAll('.project-card');
                cards.forEach(card => {
                    const itemCategories = card.getAttribute('data-category').split(' ');
                    if (category === 'all' || itemCategories.includes(category)) {
                        card.classList.remove('hidden');
                        card.classList.add('flex');
                    } else {
                        card.classList.add('hidden');
                        card.classList.remove('flex');
                    }
                });
            }
        </script>
    </div>
@endsection
