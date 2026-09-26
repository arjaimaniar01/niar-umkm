@extends('layouts.app')

@section('content')
<div class="flex flex-col w-full">
      <!-- SECTION 1: PRICING HERO -->
      <section class="w-full bg-surface py-space-3xl relative overflow-hidden">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin text-center">
          <!-- Badge -->
          <div
            class="inline-flex items-center gap-space-xs px-space-md py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm tracking-widest uppercase mb-space-md shadow-sm">
            <span class="w-2 h-2 rounded-full bg-primary-container animate-pulse"></span>
            Harga Layanan
          </div>
          <!-- Main Headline -->
          <h1
            class="font-display text-display-mobile lg:text-display text-on-surface tracking-tight max-w-4xl mx-auto leading-tight">
            Investasi Digital yang Sesuai dengan <span class="text-primary-container">Kebutuhan Bisnis</span>
          </h1>
          <!-- Supporting Text -->
          <p
            class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto mt-space-md mb-space-xl leading-relaxed">
            Pilih layanan yang sesuai dengan kebutuhan bisnis Anda. Mulai dari website company profile, toko online,
            hingga sistem web custom.
          </p>
          <!-- Trust Badges with Dots -->
          <div
            class="inline-flex flex-wrap items-center justify-center gap-space-sm sm:gap-space-md bg-surface-container-lowest px-space-lg py-space-sm rounded-full shadow-sm text-on-surface-variant font-label-md text-label-md">
            <div class="flex items-center gap-space-xs">
              <span class="material-symbols-outlined text-primary text-[18px]">verified</span>
              <span>Transparan</span>
            </div>
            <span class="w-1.5 h-1.5 rounded-full bg-outline-variant"></span>
            <div class="flex items-center gap-space-xs">
              <span class="material-symbols-outlined text-primary text-[18px]">devices</span>
              <span>Responsive</span>
            </div>
            <span class="w-1.5 h-1.5 rounded-full bg-outline-variant"></span>
            <div class="flex items-center gap-space-xs">
              <span class="material-symbols-outlined text-primary text-[18px]">support_agent</span>
              <span>Support &amp; Maintenance</span>
            </div>
          </div>
        </div>
      </section>
      <!-- SECTION 2: PRICING CARDS (3-COLUMN GRID) -->
      <section class="w-full bg-surface-container-low py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin">
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-space-xl items-stretch">
            <!-- CARD 01: COMPANY PROFILE -->
            <div
              class="bg-surface-container-lowest rounded-xl p-space-xl flex flex-col justify-between shadow-sm hover:shadow-md transition-all">
              <div>
                <div class="flex items-center justify-between">
                  <span
                    class="font-label-sm text-label-sm tracking-wider uppercase text-on-surface-variant">WEBSITE</span>
                  <span class="material-symbols-outlined text-on-surface-variant text-[20px]">corporate_fare</span>
                </div>
                <h2 class="font-headline-md text-headline-md text-on-surface mt-space-xs font-bold">Company Profile</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs mb-space-lg">
                  Website profesional untuk memperkenalkan bisnis, layanan, dan meningkatkan kepercayaan calon
                  pelanggan.
                </p>
                <!-- Price Container -->
                <div class="bg-surface-container-low p-space-md rounded-lg mb-space-lg">
                  <span class="font-label-sm text-label-sm text-on-surface-variant block">Mulai dari</span>
                  <div class="font-headline-xl text-headline-xl text-on-surface font-extrabold tracking-tight mt-0.5">
                    Rp1.300.000
                  </div>
                  <span class="font-label-sm text-label-sm text-on-surface-variant block mt-1">WordPress Website</span>
                </div>
                <!-- Features -->
                <div class="font-label-md text-label-md text-on-surface font-semibold mb-space-sm">Sudah Termasuk</div>
                <ul class="space-y-space-sm font-body-sm text-body-sm text-on-surface-variant">
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Website WordPress</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Hingga 3 halaman</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Responsive Desktop, Tablet &amp; Mobile</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Desain menyesuaikan branding bisnis</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>WhatsApp Integration</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Contact Form</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Google Maps Integration</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Social Media Integration</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Basic SEO Setup</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Basic Speed Optimization</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>SSL / HTTPS Enkripsi</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>CMS mudah dikelola sendiri</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>2x revisi desain minor</span>
                  </li>
                </ul>
                <!-- Bonus Box -->
                <div class="bg-primary-fixed/40 rounded-xl p-space-md my-space-lg">
                  <div
                    class="font-label-sm text-label-sm text-primary uppercase font-bold tracking-wider mb-space-sm flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px] text-primary-container">card_giftcard</span>
                    Bonus Gratis
                  </div>
                  <ul class="space-y-1.5 font-body-sm text-body-sm text-on-surface">
                    <li class="flex items-center gap-space-xs">
                      <span class="material-symbols-outlined text-primary text-[16px]">check</span>
                      <span>Domain 1 Tahun*</span>
                    </li>
                    <li class="flex items-center gap-space-xs">
                      <span class="material-symbols-outlined text-primary text-[16px]">check</span>
                      <span>Hosting 1 Bulan</span>
                    </li>
                    <li class="flex items-center gap-space-xs">
                      <span class="material-symbols-outlined text-primary text-[16px]">check</span>
                      <span>Maintenance 3 Bulan</span>
                    </li>
                    <li class="flex items-center gap-space-xs">
                      <span class="material-symbols-outlined text-primary text-[16px]">check</span>
                      <span>Setup Google Search Console</span>
                    </li>
                    <li class="flex items-center gap-space-xs">
                      <span class="material-symbols-outlined text-primary text-[16px]">check</span>
                      <span>Submission Sitemap ke Google</span>
                    </li>
                    <li class="flex items-center gap-space-xs">
                      <span class="material-symbols-outlined text-primary text-[16px]">check</span>
                      <span>Training Pengelolaan Singkat</span>
                    </li>
                  </ul>
                </div>
              </div>
              <a class="w-full bg-primary-container text-on-primary font-label-md text-label-md py-3.5 rounded-lg text-center hover:bg-secondary transition-all shadow-sm hover:shadow mt-space-md"
                href="#">
                Buat Website
              </a>
            </div>
            <!-- CARD 02: E-COMMERCE (RECOMMENDED) -->
            <div
              class="bg-surface-container-lowest rounded-xl p-space-xl flex flex-col justify-between shadow-xl relative hover:-translate-y-1 transition-all">
              <!-- Top Badge -->
              <div
                class="bg-primary-container text-on-primary font-label-sm text-label-sm uppercase tracking-widest px-space-md py-1 rounded-full absolute -top-3.5 left-1/2 -translate-x-1/2 shadow flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">star</span>
                RECOMMENDED
              </div>
              <div>
                <div class="flex items-center justify-between">
                  <span
                    class="font-label-sm text-label-sm tracking-wider uppercase text-primary font-bold">E-COMMERCE</span>
                  <span class="material-symbols-outlined text-primary-container text-[20px]">shopping_cart</span>
                </div>
                <h2 class="font-headline-md text-headline-md text-on-surface mt-space-xs font-bold">Toko Online</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs mb-space-lg">
                  Website e-commerce untuk menjual produk, menerima pesanan, dan mengelola transaksi secara online
                  terpadu.
                </p>
                <!-- Price Container -->
                <div class="bg-primary-fixed/20 p-space-md rounded-lg mb-space-lg">
                  <span class="font-label-sm text-label-sm text-primary font-medium block">Mulai dari</span>
                  <div class="font-headline-xl text-headline-xl text-primary font-extrabold tracking-tight mt-0.5">
                    Rp3.500.000
                  </div>
                  <span class="font-label-sm text-label-sm text-on-surface-variant block mt-1">WordPress +
                    WooCommerce</span>
                </div>
                <!-- Features -->
                <div class="font-label-md text-label-md text-on-surface font-semibold mb-space-sm">Sudah Termasuk</div>
                <ul class="space-y-space-sm font-body-sm text-body-sm text-on-surface-variant">
                  <li class="flex items-start gap-space-xs">
                    <span
                      class="material-symbols-outlined text-primary-container text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>WordPress + WooCommerce Setup</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span
                      class="material-symbols-outlined text-primary-container text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Hingga 3 halaman utama (Home, Shop, Contact)</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span
                      class="material-symbols-outlined text-primary-container text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Product Catalog &amp; Detail Page</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span
                      class="material-symbols-outlined text-primary-container text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Shopping Cart &amp; Checkout System</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span
                      class="material-symbols-outlined text-primary-container text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Customer Account &amp; Order History</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span
                      class="material-symbols-outlined text-primary-container text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Order Management Dashboard</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span
                      class="material-symbols-outlined text-primary-container text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>WhatsApp Checkout Integration</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span
                      class="material-symbols-outlined text-primary-container text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Setup metode pembayaran dasar</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span
                      class="material-symbols-outlined text-primary-container text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Setup kalkulasi pengiriman kurir lokal</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span
                      class="material-symbols-outlined text-primary-container text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Responsive Desktop, Tablet &amp; Mobile</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span
                      class="material-symbols-outlined text-primary-container text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Basic SEO &amp; Speed Optimization</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span
                      class="material-symbols-outlined text-primary-container text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>SSL / HTTPS Enkripsi</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span
                      class="material-symbols-outlined text-primary-container text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>2x revisi desain</span>
                  </li>
                </ul>
                <!-- Bonus Box -->
                <div class="bg-primary-fixed/50 rounded-xl p-space-md my-space-lg">
                  <div
                    class="font-label-sm text-label-sm text-primary uppercase font-bold tracking-wider mb-space-sm flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px] text-primary-container">stars</span>
                    Bonus Gratis Tambahan
                  </div>
                  <ul class="space-y-1.5 font-body-sm text-body-sm text-on-surface">
                    <li class="flex items-center gap-space-xs">
                      <span class="material-symbols-outlined text-primary-container text-[16px]">check</span>
                      <span>Domain 1 Tahun*</span>
                    </li>
                    <li class="flex items-center gap-space-xs">
                      <span class="material-symbols-outlined text-primary-container text-[16px]">check</span>
                      <span>Hosting 1 Bulan Cloud Cepat</span>
                    </li>
                    <li class="flex items-center gap-space-xs">
                      <span class="material-symbols-outlined text-primary-container text-[16px]">check</span>
                      <span>Maintenance 3 Bulan</span>
                    </li>
                    <li class="flex items-center gap-space-xs">
                      <span class="material-symbols-outlined text-primary-container text-[16px]">check</span>
                      <span>Upload hingga 10 Produk Awal</span>
                    </li>
                    <li class="flex items-center gap-space-xs">
                      <span class="material-symbols-outlined text-primary-container text-[16px]">check</span>
                      <span>Setup Google Search Console</span>
                    </li>
                    <li class="flex items-center gap-space-xs">
                      <span class="material-symbols-outlined text-primary-container text-[16px]">check</span>
                      <span>Training Pengelolaan Produk &amp; Pesanan</span>
                    </li>
                  </ul>
                </div>
              </div>
              <a class="w-full bg-primary-container text-on-primary font-label-md text-label-md py-4 rounded-lg text-center font-bold hover:bg-secondary-container transition-all shadow-md mt-space-md"
                href="#">
                Buat Toko Online
              </a>
            </div>
            <!-- CARD 03: CUSTOM WEB DEVELOPMENT -->
            <div
              class="bg-surface-container-lowest rounded-xl p-space-xl flex flex-col justify-between shadow-sm hover:shadow-md transition-all">
              <div>
                <div class="flex items-center justify-between">
                  <span class="font-label-sm text-label-sm tracking-wider uppercase text-on-surface-variant">CUSTOM
                    SOLUTION</span>
                  <span class="material-symbols-outlined text-on-surface-variant text-[20px]">terminal</span>
                </div>
                <h2 class="font-headline-md text-headline-md text-on-surface mt-space-xs font-bold">Custom Web</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs mb-space-lg">
                  Sistem berbasis web yang dikembangkan sesuai kebutuhan dan proses operasional bisnis spesifik Anda.
                </p>
                <!-- Price Container -->
                <div class="bg-surface-container-low p-space-md rounded-lg mb-space-lg">
                  <span class="font-label-sm text-label-sm text-on-surface-variant block">Investasi</span>
                  <div class="font-headline-xl text-headline-xl text-on-surface font-extrabold tracking-tight mt-0.5">
                    Custom Pricing
                  </div>
                  <span class="font-label-sm text-label-sm text-on-surface-variant block mt-1">Sesuai fitur &amp;
                    kompleksitas</span>
                </div>
                <!-- Features -->
                <div class="font-label-md text-label-md text-on-surface font-semibold mb-space-xs">Cocok untuk</div>
                <ul class="space-y-space-xs font-body-sm text-body-sm text-on-surface-variant mb-space-md">
                  <li class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px]">widgets</span>
                    <span>Business Operations Dashboard</span>
                  </li>
                  <li class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px]">inventory_2</span>
                    <span>Inventory &amp; Stock Management</span>
                  </li>
                  <li class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px]">calendar_month</span>
                    <span>Booking &amp; Reservation System</span>
                  </li>
                  <li class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px]">account_box</span>
                    <span>CRM &amp; Lead Management</span>
                  </li>
                  <li class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px]">account_balance_wallet</span>
                    <span>Customer Portal &amp; Invoicing</span>
                  </li>
                  <li class="flex items-center gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px]">sync_alt</span>
                    <span>API Integration &amp; Automation</span>
                  </li>
                </ul>
                <div class="font-label-md text-label-md text-on-surface font-semibold mb-space-xs">Sudah Termasuk</div>
                <ul class="space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Analisis kebutuhan &amp; spesifikasi alur</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Perancangan UI/UX responsif modern</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Database &amp; User Role Authentication</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Custom Business Logic Architecture</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Testing, Security Hardening &amp; Deploy</span>
                  </li>
                  <li class="flex items-start gap-space-xs">
                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">check_circle</span>
                    <span>Dokumentasi Teknis Dasar</span>
                  </li>
                </ul>
              </div>
              <a class="w-full bg-inverse-surface text-inverse-on-surface font-label-md text-label-md py-3.5 rounded-lg text-center hover:bg-on-background transition-all shadow-sm mt-space-md"
                href="#">
                Diskusikan Project
              </a>
            </div>
          </div>
        </div>
      </section>
      <!-- SECTION 3: BONUS VALUE SECTION -->
      <section class="w-full bg-primary-fixed/20 py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin">
          <div class="text-center max-w-2xl mx-auto mb-space-2xl">
            <span class="font-label-sm text-label-sm text-primary tracking-widest uppercase font-bold">BONUS
              PROJECT</span>
            <h2 class="font-headline-lg text-headline-lg text-on-surface mt-space-xs">
              Lebih dari Sekadar Membuat Website
            </h2>
            <p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">
              Setiap project website mendapatkan beberapa layanan tambahan untuk membantu website siap digunakan setelah
              launch.
            </p>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-lg">
            <!-- 01 Domain -->
            <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-shadow">
              <div
                class="w-12 h-12 rounded-lg bg-primary-fixed flex items-center justify-center text-primary mb-space-md">
                <span class="material-symbols-outlined text-[24px]">language</span>
              </div>
              <h3 class="font-title-md text-title-md text-on-surface font-bold">Domain Gratis</h3>
              <p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">
                Gratis domain 1 tahun untuk paket website tertentu demi identitas kredibel bisnis Anda.*
              </p>
            </div>
            <!-- 02 Maintenance -->
            <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-shadow">
              <div
                class="w-12 h-12 rounded-lg bg-primary-fixed flex items-center justify-center text-primary mb-space-md">
                <span class="material-symbols-outlined text-[24px]">build_circle</span>
              </div>
              <h3 class="font-title-md text-title-md text-on-surface font-bold">Maintenance 3 Bulan</h3>
              <p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">
                Gratis maintenance selama 3 bulan pertama setelah website live untuk pemantauan teknis.
              </p>
            </div>
            <!-- 03 Google Setup -->
            <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-shadow">
              <div
                class="w-12 h-12 rounded-lg bg-primary-fixed flex items-center justify-center text-primary mb-space-md">
                <span class="material-symbols-outlined text-[24px]">travel_explore</span>
              </div>
              <h3 class="font-title-md text-title-md text-on-surface font-bold">Google Setup</h3>
              <p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">
                Setup Google Search Console dan submission sitemap agar terindeks di mesin pencari.
              </p>
            </div>
            <!-- 04 Training -->
            <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm hover:shadow-md transition-shadow">
              <div
                class="w-12 h-12 rounded-lg bg-primary-fixed flex items-center justify-center text-primary mb-space-md">
                <span class="material-symbols-outlined text-[24px]">school</span>
              </div>
              <h3 class="font-title-md text-title-md text-on-surface font-bold">Training Mandiri</h3>
              <p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">
                Training singkat dan panduan agar tim Anda dapat mengelola konten website secara mandiri.
              </p>
            </div>
          </div>
        </div>
      </section>
      <!-- SECTION 4: WHAT DOES MAINTENANCE INCLUDE? -->
      <section class="w-full bg-surface-container-lowest py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
            <!-- Left Column -->
            <div class="lg:col-span-5 space-y-space-md">
              <span class="font-label-sm text-label-sm text-primary uppercase font-bold tracking-widest">FREE
                MAINTENANCE</span>
              <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold">
                Gratis Maintenance 3 Bulan
              </h2>
              <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                Setelah website diluncurkan, kami tetap mendampingi untuk memastikan performa website berjalan lancar,
                aman, dan siap menyerap leads baru.
              </p>
              <div
                class="p-space-md rounded-lg bg-surface-container-low text-on-surface-variant text-body-sm font-body-sm flex gap-space-sm items-start">
                <span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">info</span>
                <p>
                  Maintenance gratis berlaku untuk kebutuhan pemeliharaan dasar dan stabilitas sistem, tidak mencakup
                  penambahan fitur baru atau desain ulang tampilan secara menyeluruh.
                </p>
              </div>
            </div>
            <!-- Right Column (Checklist Cards) -->
            <div class="lg:col-span-7">
              <div class="bg-surface-container-low p-space-xl rounded-xl shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                  <div
                    class="flex items-center gap-space-sm p-space-md bg-surface-container-lowest rounded-lg shadow-sm">
                    <span
                      class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                      <span class="material-symbols-outlined text-[18px]">system_update</span>
                    </span>
                    <div>
                      <div class="font-label-md text-label-md text-on-surface font-bold">WordPress Core Update</div>
                      <div class="font-body-sm text-body-sm text-on-surface-variant">Pembaruan versi sistem aman</div>
                    </div>
                  </div>
                  <div
                    class="flex items-center gap-space-sm p-space-md bg-surface-container-lowest rounded-lg shadow-sm">
                    <span
                      class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                      <span class="material-symbols-outlined text-[18px]">extension</span>
                    </span>
                    <div>
                      <div class="font-label-md text-label-md text-on-surface font-bold">Plugin Update</div>
                      <div class="font-body-sm text-body-sm text-on-surface-variant">Update ekstensi berkala</div>
                    </div>
                  </div>
                  <div
                    class="flex items-center gap-space-sm p-space-md bg-surface-container-lowest rounded-lg shadow-sm">
                    <span
                      class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                      <span class="material-symbols-outlined text-[18px]">cloud_sync</span>
                    </span>
                    <div>
                      <div class="font-label-md text-label-md text-on-surface font-bold">Basic Backup</div>
                      <div class="font-body-sm text-body-sm text-on-surface-variant">Penyimpanan cadangan rutin</div>
                    </div>
                  </div>
                  <div
                    class="flex items-center gap-space-sm p-space-md bg-surface-container-lowest rounded-lg shadow-sm">
                    <span
                      class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                      <span class="material-symbols-outlined text-[18px]">security</span>
                    </span>
                    <div>
                      <div class="font-label-md text-label-md text-on-surface font-bold">Basic Security Check</div>
                      <div class="font-body-sm text-body-sm text-on-surface-variant">Pencegahan celah malware</div>
                    </div>
                  </div>
                  <div
                    class="flex items-center gap-space-sm p-space-md bg-surface-container-lowest rounded-lg shadow-sm">
                    <span
                      class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                      <span class="material-symbols-outlined text-[18px]">bug_report</span>
                    </span>
                    <div>
                      <div class="font-label-md text-label-md text-on-surface font-bold">Minor Bug Fix</div>
                      <div class="font-body-sm text-body-sm text-on-surface-variant">Perbaikan error tak terduga</div>
                    </div>
                  </div>
                  <div
                    class="flex items-center gap-space-sm p-space-md bg-surface-container-lowest rounded-lg shadow-sm">
                    <span
                      class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                      <span class="material-symbols-outlined text-[18px]">monitoring</span>
                    </span>
                    <div>
                      <div class="font-label-md text-label-md text-on-surface font-bold">Website Monitoring</div>
                      <div class="font-body-sm text-body-sm text-on-surface-variant">Uptime &amp; kestabilan akses</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- SECTION 5: COMPARISON SECTION -->
      <section class="w-full bg-surface-container py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin">
          <div class="text-center max-w-xl mx-auto mb-space-2xl">
            <span class="font-label-sm text-label-sm text-primary uppercase font-bold tracking-widest">KOMPARASI</span>
            <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold mt-space-xs">
              Pilih Sesuai Kebutuhan Bisnis Anda
            </h2>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
            <!-- Col 1 -->
            <div class="bg-surface-container-lowest p-space-xl rounded-xl shadow-sm flex flex-col justify-between">
              <div>
                <div class="font-label-sm text-label-sm text-on-surface-variant font-bold uppercase tracking-wider">
                  PAKET 01</div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1">Company Profile</h3>
                <div class="mt-space-md pt-space-md space-y-space-sm">
                  <div>
                    <span class="font-label-sm text-label-sm text-on-surface-variant block">Cocok untuk:</span>
                    <p class="font-body-sm text-body-sm text-on-surface font-medium">Bisnis yang membutuhkan website
                      perkenalan profesional.</p>
                  </div>
                  <div>
                    <span class="font-label-sm text-label-sm text-on-surface-variant block">Tujuan Utama:</span>
                    <span
                      class="inline-block px-2.5 py-0.5 bg-surface-container text-on-surface rounded text-label-sm font-semibold">Branding
                      &amp; Informasi</span>
                  </div>
                </div>
              </div>
              <div class="mt-space-lg pt-space-md">
                <span class="font-label-sm text-label-sm text-on-surface-variant block">Mulai</span>
                <div class="font-headline-md text-headline-md text-on-surface font-bold">Rp1.300.000</div>
              </div>
            </div>
            <!-- Col 2 -->
            <div class="bg-surface-container-lowest p-space-xl rounded-xl shadow-md flex flex-col justify-between">
              <div>
                <div class="font-label-sm text-label-sm text-primary font-bold uppercase tracking-wider">PAKET 02</div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1">Toko Online</h3>
                <div class="mt-space-md pt-space-md space-y-space-sm">
                  <div>
                    <span class="font-label-sm text-label-sm text-on-surface-variant block">Cocok untuk:</span>
                    <p class="font-body-sm text-body-sm text-on-surface font-medium">Bisnis yang ingin menjual produk
                      secara online terstruktur.</p>
                  </div>
                  <div>
                    <span class="font-label-sm text-label-sm text-on-surface-variant block">Tujuan Utama:</span>
                    <span
                      class="inline-block px-2.5 py-0.5 bg-primary-fixed text-primary rounded text-label-sm font-semibold">Online
                      Sales &amp; Catalog</span>
                  </div>
                </div>
              </div>
              <div class="mt-space-lg pt-space-md">
                <span class="font-label-sm text-label-sm text-on-surface-variant block">Mulai</span>
                <div class="font-headline-md text-headline-md text-primary font-bold">Rp3.500.000</div>
              </div>
            </div>
            <!-- Col 3 -->
            <div class="bg-surface-container-lowest p-space-xl rounded-xl shadow-sm flex flex-col justify-between">
              <div>
                <div class="font-label-sm text-label-sm text-on-surface-variant font-bold uppercase tracking-wider">
                  PAKET 03</div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold mt-1">Custom Web</h3>
                <div class="mt-space-md pt-space-md space-y-space-sm">
                  <div>
                    <span class="font-label-sm text-label-sm text-on-surface-variant block">Cocok untuk:</span>
                    <p class="font-body-sm text-body-sm text-on-surface font-medium">Bisnis dengan kebutuhan alur
                      operasional &amp; sistem khusus.</p>
                  </div>
                  <div>
                    <span class="font-label-sm text-label-sm text-on-surface-variant block">Tujuan Utama:</span>
                    <span
                      class="inline-block px-2.5 py-0.5 bg-surface-container text-on-surface rounded text-label-sm font-semibold">Business
                      Operations</span>
                  </div>
                </div>
              </div>
              <div class="mt-space-lg pt-space-md">
                <span class="font-label-sm text-label-sm text-on-surface-variant block">Investasi</span>
                <div class="font-headline-md text-headline-md text-on-surface font-bold">Custom Pricing</div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- SECTION 6: IMPORTANT PRICING NOTE -->
      <section class="w-full bg-surface py-space-xl">
        <div class="max-w-4xl mx-auto px-margin-mobile lg:px-margin">
          <div class="bg-surface-container-lowest p-space-xl rounded-xl shadow-sm">
            <div class="flex items-center gap-space-sm mb-space-md">
              <span class="material-symbols-outlined text-primary text-[24px]">verified_user</span>
              <h3 class="font-title-md text-title-md text-on-surface font-bold">Catatan &amp; Ketentuan Transparan</h3>
            </div>
            <ul class="space-y-space-sm font-body-sm text-body-sm text-on-surface-variant">
              <li class="flex items-start gap-space-xs">
                <span class="text-primary font-bold">•</span>
                <span>Harga di atas merupakan harga mulai. Harga akhir dapat berubah menyesuaikan jumlah halaman,
                  kebutuhan desain spesifik, integrasi API, jumlah produk, dan kompleksitas fitur.</span>
              </li>
              <li class="flex items-start gap-space-xs">
                <span class="text-primary font-bold">•</span>
                <span>Gratis domain berlaku untuk ekstensi domain standar (.com, .id, atau .my.id) sesuai ketersediaan
                  dan ketentuan paket, tidak termasuk domain kategori premium.</span>
              </li>
              <li class="flex items-start gap-space-xs">
                <span class="text-primary font-bold">•</span>
                <span>Biaya perpanjangan sewa domain dan paket cloud hosting setelah periode gratis berakhir sepenuhnya
                  menjadi tanggung jawab klien.</span>
              </li>
            </ul>
          </div>
        </div>
      </section>
      <!-- SECTION 7: FAQ — PRICING (ACCORDION) -->
      <section class="w-full bg-surface-container-lowest py-space-3xl">
        <div class="max-w-4xl mx-auto px-margin-mobile lg:px-margin">
          <div class="text-center mb-space-2xl">
            <span class="font-label-sm text-label-sm text-primary uppercase font-bold tracking-widest">FAQ</span>
            <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold mt-space-xs">
              Pertanyaan Tentang Harga
            </h2>
          </div>
          <div class="space-y-space-md" id="faqAccordion">
            <!-- Item 1 -->
            <details
              class="group bg-surface-container-low rounded-xl p-space-lg [&amp;_summary::-webkit-details-marker]:hidden cursor-pointer open:bg-surface-container-lowest open:shadow-sm transition-all"
              open="">
              <summary
                class="flex items-center justify-between font-title-md text-title-md text-on-surface font-semibold list-none">
                <span>Apakah harga sudah termasuk domain dan hosting?</span>
                <span
                  class="material-symbols-outlined text-on-surface-variant group-open:rotate-180 transition-transform">expand_more</span>
              </summary>
              <p class="font-body-md text-body-md text-on-surface-variant mt-space-md pt-space-xs leading-relaxed">
                Paket tertentu mendapatkan bonus domain 1 tahun dan hosting 1 bulan sesuai ketentuan paket yang dipilih.
                Anda tidak perlu repot melakukan setup awal.
              </p>
            </details>
            <!-- Item 2 -->
            <details
              class="group bg-surface-container-low rounded-xl p-space-lg [&amp;_summary::-webkit-details-marker]:hidden cursor-pointer open:bg-surface-container-lowest open:shadow-sm transition-all">
              <summary
                class="flex items-center justify-between font-title-md text-title-md text-on-surface font-semibold list-none">
                <span>Apakah ada biaya bulanan yang mengikat?</span>
                <span
                  class="material-symbols-outlined text-on-surface-variant group-open:rotate-180 transition-transform">expand_more</span>
              </summary>
              <p class="font-body-md text-body-md text-on-surface-variant mt-space-md pt-space-xs leading-relaxed">
                Biaya pembuatan website adalah sistem one-time project fee. Setelah periode bonus berakhir, hanya
                terdapat biaya perpanjangan tahunan resmi untuk domain, hosting server, serta perpanjangan maintenance
                rutin apabila Anda ingin tetap didampingi teknisi kami.
              </p>
            </details>
            <!-- Item 3 -->
            <details
              class="group bg-surface-container-low rounded-xl p-space-lg [&amp;_summary::-webkit-details-marker]:hidden cursor-pointer open:bg-surface-container-lowest open:shadow-sm transition-all">
              <summary
                class="flex items-center justify-between font-title-md text-title-md text-on-surface font-semibold list-none">
                <span>Apakah saya bisa menambah halaman di kemudian hari?</span>
                <span
                  class="material-symbols-outlined text-on-surface-variant group-open:rotate-180 transition-transform">expand_more</span>
              </summary>
              <p class="font-body-md text-body-md text-on-surface-variant mt-space-md pt-space-xs leading-relaxed">
                Bisa sekali. CMS kami bangun dengan struktur modular (WordPress Gutenberg / Custom blocks), memudahkan
                penambahan halaman baru kapan saja dengan biaya tambahan proporsional sesuai kebutuhan.
              </p>
            </details>
            <!-- Item 4 -->
            <details
              class="group bg-surface-container-low rounded-xl p-space-lg [&amp;_summary::-webkit-details-marker]:hidden cursor-pointer open:bg-surface-container-lowest open:shadow-sm transition-all">
              <summary
                class="flex items-center justify-between font-title-md text-title-md text-on-surface font-semibold list-none">
                <span>Apakah harga toko online sudah termasuk payment gateway?</span>
                <span
                  class="material-symbols-outlined text-on-surface-variant group-open:rotate-180 transition-transform">expand_more</span>
              </summary>
              <p class="font-body-md text-body-md text-on-surface-variant mt-space-md pt-space-xs leading-relaxed">
                Setup dan konfigurasi integrasi metode pembayaran (Midtrans, Xendit, atau transfer manual) sudah
                tercakup dalam project setup. Sementara biaya transaksi per transaksi (MDR) mengikuti kebijakan tarif
                dari masing-masing payment gateway provider terkait.
              </p>
            </details>
            <!-- Item 5 -->
            <details
              class="group bg-surface-container-low rounded-xl p-space-lg [&amp;_summary::-webkit-details-marker]:hidden cursor-pointer open:bg-surface-container-lowest open:shadow-sm transition-all">
              <summary
                class="flex items-center justify-between font-title-md text-title-md text-on-surface font-semibold list-none">
                <span>Berapa kisaran harga Custom Web Development?</span>
                <span
                  class="material-symbols-outlined text-on-surface-variant group-open:rotate-180 transition-transform">expand_more</span>
              </summary>
              <p class="font-body-md text-body-md text-on-surface-variant mt-space-md pt-space-xs leading-relaxed">
                Harga Custom Web Development dihitung berdasarkan daftar fitur fungsional, estimasi beban traffic,
                struktur database, integrasi pihak ketiga, dan durasi pengerjaan. Kami menyusun proposal penawaran
                transparan setelah sesi brief kebutuhan awal.
              </p>
            </details>
          </div>
        </div>
      </section>
      <!-- SECTION 8: FINAL CTA -->
      <section class="w-full bg-primary-container text-on-primary py-space-3xl relative overflow-hidden">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin text-center relative z-10">
          <h2
            class="font-display text-display-mobile lg:text-display font-extrabold tracking-tight max-w-3xl mx-auto leading-tight">
            Belum Tahu Paket yang Cocok?
          </h2>
          <p
            class="font-body-lg text-body-lg text-primary-fixed max-w-2xl mx-auto mt-space-md mb-space-xl leading-relaxed">
            Ceritakan kebutuhan dan proses bisnis Anda. Kami akan membantu menentukan solusi yang tepat sasaran tanpa
            harus memilih paket berlebihan yang tidak Anda butuhkan.
          </p>
          <div class="flex flex-col sm:flex-row items-center justify-center gap-space-md">
            <a class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs bg-inverse-surface text-inverse-on-surface font-label-md text-label-md px-space-xl py-4 rounded-lg shadow-md hover:bg-on-background transition-transform hover:-translate-y-0.5"
              href="https://wa.me/" rel="noopener noreferrer" target="_blank">
              <span class="material-symbols-outlined text-[20px]">chat</span>
              <span>Konsultasi Gratis via WhatsApp</span>
            </a>
            <a class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs bg-surface-container-lowest text-on-surface font-label-md text-label-md px-space-xl py-4 rounded-lg shadow-sm hover:bg-surface-container-low transition-colors"
              href="#">
              <span>Lihat Portfolio Kami</span>
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
          </div>
        </div>
      </section>
    </div>

@endsection