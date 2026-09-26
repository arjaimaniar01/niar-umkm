@extends('layouts.app')

@section('content')
<div class="flex flex-col w-full">
      <!-- ==================================================
       SECTION 1 — SERVICES HERO
  ================================================== -->
      <section class="w-full bg-surface py-space-3xl relative overflow-hidden">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
            <!-- Hero Copy -->
            <div class="lg:col-span-6 space-y-space-lg">
              <div
                class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm uppercase tracking-wider">
                Layanan Kami
              </div>
              <h1 class="font-display text-display tracking-tight text-on-surface">
                Solusi Digital untuk Membantu <span class="text-primary-container">Bisnis Berkembang</span>
              </h1>
              <p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl leading-relaxed">
                Dari website profesional hingga business automation, kami membantu bisnis membangun solusi digital yang
                sesuai dengan kebutuhan dan alur operasional riil.
              </p>
              <div class="flex flex-wrap items-center gap-space-md pt-space-xs">
                <a class="inline-flex items-center justify-center bg-primary-container hover:bg-secondary-container text-on-primary font-headline-sm text-label-md px-space-xl py-3.5 rounded-xl shadow-md hover:-translate-y-0.5 transition-all"
                  href="#">
                  Konsultasi Gratis
                  <span class="material-symbols-outlined text-[18px] ml-2">arrow_forward</span>
                </a>
                <a class="inline-flex items-center justify-center bg-surface-container-lowest hover:bg-surface-container text-on-surface font-headline-sm text-label-md px-space-xl py-3.5 rounded-xl shadow-sm hover:-translate-y-0.5 transition-all"
                  href="/portfolio">
                  Lihat Portfolio
                </a>
              </div>
              <div class="pt-space-xs flex items-center gap-space-sm text-body-sm font-body-sm text-tertiary">
                <span class="material-symbols-outlined text-primary-container text-[18px]">verified</span>
                <span>Website • E-commerce • Web App • Automation</span>
              </div>
            </div>
            <!-- Hero Visual Mockup Composition -->
            <div class="lg:col-span-6 relative">
              <!-- Ambient blurred glow backdrop -->
              <div
                class="absolute -top-10 -right-10 w-72 h-72 rounded-full bg-primary-fixed/40 blur-3xl pointer-events-none">
              </div>
              <div class="relative w-full space-y-space-md">
                <!-- Browser Mockup Window -->
                <div class="w-full bg-surface-container-lowest rounded-2xl shadow-xl overflow-hidden">
                  <!-- Top bar -->
                  <div class="bg-surface-container-high px-space-md py-space-xs flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                      <span class="w-3 h-3 rounded-full bg-[#FF5F56]"></span>
                      <span class="w-3 h-3 rounded-full bg-[#FFBD2E]"></span>
                      <span class="w-3 h-3 rounded-full bg-[#27C93F]"></span>
                    </div>
                    <div
                      class="bg-surface-container-lowest/80 px-4 py-1 rounded-md text-[11px] font-label-sm text-tertiary w-1/2 text-center truncate">
                      nusantaradigital.id/preview-katalog
                    </div>
                    <div class="w-6"></div>
                  </div>
                  <!-- Browser Mockup Body -->
                  <div class="p-space-lg space-y-space-md bg-surface-container-lowest">
                    <div class="flex items-center justify-between pb-space-sm">
                      <div class="flex items-center gap-2">
                        <div
                          class="w-6 h-6 rounded-md bg-primary-container flex items-center justify-center text-on-primary text-[12px] font-bold">
                          N</div>
                        <span class="font-headline-sm text-body-sm font-semibold text-on-surface">Klinik &amp; Retail
                          Nusantara</span>
                      </div>
                      <div class="flex items-center gap-3 text-body-sm text-tertiary">
                        <span class="font-medium text-primary">Beranda</span>
                        <span>Katalog</span>
                        <span>Reservasi</span>
                      </div>
                    </div>
                    <!-- Mini Hero Banner inside browser -->
                    <div class="bg-surface-container-low p-space-md rounded-xl flex items-center justify-between">
                      <div class="space-y-1">
                        <span class="text-[10px] font-label-sm font-bold uppercase tracking-wider text-primary">Sistem
                          Terpadu</span>
                        <h4 class="font-headline-sm text-body-md text-on-surface">Digitalisasi Bisnis Tanpa Hambatan
                        </h4>
                        <p class="font-body-sm text-[12px] text-on-surface-variant">Solusi multi-cabang terintegrasi
                          WhatsApp &amp; POS.</p>
                      </div>
                      <div
                        class="w-16 h-16 rounded-lg bg-primary-container/10 flex items-center justify-center text-primary-container">
                        <span class="material-symbols-outlined text-[32px]">storefront</span>
                      </div>
                    </div>
                    <!-- Product Preview Row -->
                    <div class="grid grid-cols-2 gap-space-sm">
                      <div
                        class="bg-surface-container-lowest p-space-sm rounded-lg shadow-sm flex items-center gap-space-sm">
                        <div
                          class="w-10 h-10 rounded-md bg-primary-fixed flex items-center justify-center text-primary">
                          <span class="material-symbols-outlined text-[20px]">package_2</span>
                        </div>
                        <div class="min-w-0">
                          <p class="font-headline-sm text-[12px] text-on-surface truncate">Paket Premium UMKM</p>
                          <p class="font-label-sm text-[11px] text-primary-container">Rp 2.450.000</p>
                        </div>
                      </div>
                      <div
                        class="bg-surface-container-lowest p-space-sm rounded-lg shadow-sm flex items-center gap-space-sm">
                        <div
                          class="w-10 h-10 rounded-md bg-surface-container-high flex items-center justify-center text-on-surface-variant">
                          <span class="material-symbols-outlined text-[20px]">shopping_cart</span>
                        </div>
                        <div class="min-w-0">
                          <p class="font-headline-sm text-[12px] text-on-surface truncate">Checkout Otomatis</p>
                          <p class="font-body-sm text-[11px] text-tertiary">QRIS • Instant Notif</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Overlapping Float Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md -mt-4">
                  <!-- Mini Analytics Card -->
                  <div
                    class="bg-surface-container-lowest p-space-md rounded-xl shadow-lg flex items-center gap-space-md">
                    <div
                      class="w-12 h-12 rounded-xl bg-primary-container/10 flex items-center justify-center text-primary-container">
                      <span class="material-symbols-outlined text-[24px]">trending_up</span>
                    </div>
                    <div>
                      <div class="font-label-sm text-[11px] uppercase tracking-wider text-tertiary">Omzet Bulan Ini
                      </div>
                      <div class="font-headline-sm text-headline-sm text-on-surface">Rp 12.450.000</div>
                      <div class="font-label-sm text-[11px] text-[#16A34A] flex items-center gap-0.5">
                        <span class="material-symbols-outlined text-[14px]">arrow_upward</span> +24.8% vs bln lalu
                      </div>
                    </div>
                  </div>
                  <!-- Automation Pipeline Widget -->
                  <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-lg space-y-1.5">
                    <div class="flex items-center justify-between">
                      <span class="font-label-sm text-[11px] uppercase tracking-wider text-primary">Live
                        Automation</span>
                      <span class="w-2 h-2 rounded-full bg-[#16A34A] animate-ping"></span>
                    </div>
                    <div class="flex items-center gap-1.5 text-[11px] font-body-sm text-on-surface">
                      <span class="px-2 py-0.5 rounded bg-surface-container font-mono text-[10px]">Form</span>
                      <span class="material-symbols-outlined text-[14px] text-primary-container">arrow_forward</span>
                      <span class="px-2 py-0.5 rounded bg-surface-container font-mono text-[10px]">DB / CRM</span>
                      <span class="material-symbols-outlined text-[14px] text-primary-container">arrow_forward</span>
                      <span
                        class="px-2 py-0.5 rounded bg-[#DCFCE7] text-[#15803D] font-mono text-[10px] font-bold">WhatsApp</span>
                    </div>
                    <p class="font-body-sm text-[11px] text-tertiary">Kirim invoice &amp; reminder dalam 1.2 detik</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ==================================================
       SECTION 2 — SERVICES OVERVIEW (WHAT WE DO)
  ================================================== -->
      <section class="w-full bg-surface-container-lowest py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin space-y-space-2xl">
          <!-- Section Header -->
          <div class="text-center max-w-2xl mx-auto space-y-space-xs">
            <span
              class="inline-block px-space-md py-space-xs rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm uppercase tracking-wider">
              What We Do
            </span>
            <h2 class="font-headline-xl text-headline-xl text-on-surface">
              Semua yang Dibutuhkan untuk Membangun Bisnis Digital
            </h2>
            <p class="font-body-md text-body-md text-on-surface-variant">
              Setiap bisnis memiliki kebutuhan yang berbeda. Pilih solusi yang sesuai atau kombinasikan beberapa layanan
              menjadi satu sistem digital yang terintegrasi.
            </p>
          </div>
          <!-- 5 Service Cards Grid -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
            <!-- CARD 01: Website Development -->
            <div
              class="bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm hover:shadow-md transition-all group flex flex-col justify-between">
              <div class="space-y-space-md">
                <div class="flex items-center justify-between">
                  <span class="font-display text-headline-lg text-primary-container font-extrabold">01</span>
                  <div
                    class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary-container group-hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-[24px]">language</span>
                  </div>
                </div>
                <div class="space-y-space-xs">
                  <h3 class="font-headline-sm text-headline-sm text-on-surface">Website Development</h3>
                  <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                    Website profesional untuk meningkatkan kredibilitas, memperkenalkan layanan, dan membantu pelanggan
                    menemukan bisnis Anda secara online.
                  </p>
                </div>
                <!-- Feature Pills -->
                <div class="flex flex-wrap gap-1.5 pt-space-xs">
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Company
                    Profile</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Landing
                    Page</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Responsive</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">WhatsApp
                    Integrasi</span>
                </div>
              </div>
              <div class="pt-space-lg">
                <a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary-container font-semibold group-hover:translate-x-1 transition-transform"
                  href="#deep-website">
                  Pelajari Website <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
              </div>
            </div>
            <!-- CARD 02: E-commerce Development -->
            <div
              class="bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm hover:shadow-md transition-all group flex flex-col justify-between">
              <div class="space-y-space-md">
                <div class="flex items-center justify-between">
                  <span class="font-display text-headline-lg text-primary-container font-extrabold">02</span>
                  <div
                    class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary-container group-hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-[24px]">shopping_bag</span>
                  </div>
                </div>
                <div class="space-y-space-xs">
                  <h3 class="font-headline-sm text-headline-sm text-on-surface">E-commerce Development</h3>
                  <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                    Bangun toko online milik bisnis Anda sendiri untuk menjual produk, menerima pembayaran, dan
                    mengelola pesanan tanpa potongan komisi marketplace.
                  </p>
                </div>
                <!-- Feature Pills -->
                <div class="flex flex-wrap gap-1.5 pt-space-xs">
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Katalog
                    Dinamis</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Payment
                    QRIS / VA</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Ongkir
                    Otomatis</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Order
                    Dashboard</span>
                </div>
              </div>
              <div class="pt-space-lg">
                <a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary-container font-semibold group-hover:translate-x-1 transition-transform"
                  href="#deep-ecommerce">
                  Pelajari E-commerce <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
              </div>
            </div>
            <!-- CARD 03: Web Application -->
            <div
              class="bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm hover:shadow-md transition-all group flex flex-col justify-between">
              <div class="space-y-space-md">
                <div class="flex items-center justify-between">
                  <span class="font-display text-headline-lg text-primary-container font-extrabold">03</span>
                  <div
                    class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary-container group-hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-[24px]">dashboard_customize</span>
                  </div>
                </div>
                <div class="space-y-space-xs">
                  <h3 class="font-headline-sm text-headline-sm text-on-surface">Web Application</h3>
                  <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                    Sistem berbasis web yang dibuat berdasarkan proses dan kebutuhan operasional bisnis yang spesifik
                    ketika aplikasi siap pakai tidak lagi memadai.
                  </p>
                </div>
                <!-- Feature Pills -->
                <div class="flex flex-wrap gap-1.5 pt-space-xs">
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Dashboard
                    Stok</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Booking
                    System</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">CRM
                    &amp; Sales</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Custom
                    Internal</span>
                </div>
              </div>
              <div class="pt-space-lg">
                <a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary-container font-semibold group-hover:translate-x-1 transition-transform"
                  href="#deep-webapp">
                  Pelajari Web App <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
              </div>
            </div>
            <!-- CARD 04: Business Automation -->
            <div
              class="bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm hover:shadow-md transition-all group flex flex-col justify-between">
              <div class="space-y-space-md">
                <div class="flex items-center justify-between">
                  <span class="font-display text-headline-lg text-primary-container font-extrabold">04</span>
                  <div
                    class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary-container group-hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-[24px]">hub</span>
                  </div>
                </div>
                <div class="space-y-space-xs">
                  <h3 class="font-headline-sm text-headline-sm text-on-surface">Business Automation</h3>
                  <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                    Otomatiskan pekerjaan berulang dan hubungkan berbagai aplikasi agar proses bisnis berjalan lebih
                    efisien tanpa human error.
                  </p>
                </div>
                <!-- Feature Pills -->
                <div class="flex flex-wrap gap-1.5 pt-space-xs">
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">n8n
                    / API</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">WhatsApp
                    Notif</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Auto
                    Invoicing</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Sinkron
                    Database</span>
                </div>
              </div>
              <div class="pt-space-lg">
                <a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary-container font-semibold group-hover:translate-x-1 transition-transform"
                  href="#deep-automation">
                  Pelajari Automation <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
              </div>
            </div>
            <!-- CARD 05: Website Maintenance -->
            <div
              class="bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm hover:shadow-md transition-all group flex flex-col justify-between md:col-span-2 lg:col-span-1">
              <div class="space-y-space-md">
                <div class="flex items-center justify-between">
                  <span class="font-display text-headline-lg text-primary-container font-extrabold">05</span>
                  <div
                    class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary-container group-hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-[24px]">build_circle</span>
                  </div>
                </div>
                <div class="space-y-space-xs">
                  <h3 class="font-headline-sm text-headline-sm text-on-surface">Website Maintenance</h3>
                  <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                    Menjaga website tetap aman, cepat, ter-update, dan berjalan optimal setiap hari setelah fase
                    implementasi project selesai.
                  </p>
                </div>
                <!-- Feature Pills -->
                <div class="flex flex-wrap gap-1.5 pt-space-xs">
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Backup
                    Cloud Harian</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Security
                    Firewall</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Speed
                    Audit</span>
                  <span
                    class="px-2.5 py-1 rounded-full bg-surface-container text-[12px] font-label-sm text-on-surface-variant">Support
                    WhatsApp</span>
                </div>
              </div>
              <div class="pt-space-lg">
                <a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary-container font-semibold group-hover:translate-x-1 transition-transform"
                  href="#deep-maintenance">
                  Pelajari Maintenance <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ==================================================
       SECTION 3 — WEBSITE DEVELOPMENT (DEEP DIVE)
  ================================================== -->
      <section class="w-full bg-surface-container-low py-space-3xl" id="deep-website">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
            <!-- Visual Mockup Column (Left) -->
            <div class="lg:col-span-6 relative">
              <div
                class="w-full bg-surface-container-lowest rounded-2xl shadow-xl overflow-hidden p-space-md space-y-space-md">
                <div class="flex items-center justify-between pb-space-xs">
                  <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-primary-container"></span>
                    <span class="font-headline-sm text-body-sm text-on-surface font-bold">Karya Nusa Semesta</span>
                  </div>
                  <div class="flex gap-2 text-[11px] font-body-sm text-tertiary">
                    <span class="text-primary font-semibold">Home</span>
                    <span>Tentang</span>
                    <span>Layanan</span>
                    <span>Kontak</span>
                  </div>
                </div>
                <!-- Hero Banner Mock -->
                <div
                  class="bg-gradient-to-r from-surface-container to-surface-container-high rounded-xl p-space-lg space-y-2">
                  <span
                    class="px-2 py-0.5 rounded bg-primary-fixed text-primary font-label-sm text-[10px] uppercase">Solusi
                    Kontraktor &amp; Industri</span>
                  <h4 class="font-headline-sm text-headline-sm text-on-surface font-bold">Membangun Masa Depan Bisnis
                    Indonesia</h4>
                  <p class="font-body-sm text-body-sm text-on-surface-variant">Layanan pengadaan dan konstruksi
                    terintegrasi skala nasional.</p>
                  <div class="pt-2 flex gap-2">
                    <span
                      class="px-3 py-1.5 rounded-md bg-primary-container text-on-primary text-[12px] font-semibold">Konsultasi
                      Project</span>
                    <span class="px-3 py-1.5 rounded-md bg-surface-container-lowest text-on-surface text-[12px]">Katalog
                      Portofolio</span>
                  </div>
                </div>
                <!-- Features 3-col preview -->
                <div class="grid grid-cols-3 gap-space-sm pt-space-xs">
                  <div class="bg-surface-container p-2.5 rounded-lg text-center space-y-1">
                    <span class="material-symbols-outlined text-primary-container text-[20px]">verified</span>
                    <p class="font-headline-sm text-[11px] text-on-surface">Legalitas ISO</p>
                  </div>
                  <div class="bg-surface-container p-2.5 rounded-lg text-center space-y-1">
                    <span class="material-symbols-outlined text-primary-container text-[20px]">speed</span>
                    <p class="font-headline-sm text-[11px] text-on-surface">Fast Loading</p>
                  </div>
                  <div class="bg-surface-container p-2.5 rounded-lg text-center space-y-1">
                    <span class="material-symbols-outlined text-primary-container text-[20px]">chat</span>
                    <p class="font-headline-sm text-[11px] text-on-surface">WA Button</p>
                  </div>
                </div>
              </div>
              <!-- Responsive Floating Mobile Mockup -->
              <div
                class="hidden sm:block absolute -bottom-6 -right-6 w-44 bg-inverse-surface text-inverse-on-surface rounded-2xl p-space-sm shadow-2xl">
                <div class="w-12 h-1 bg-surface-dim/40 rounded-full mx-auto mb-2"></div>
                <div class="bg-surface-container-lowest text-on-surface rounded-lg p-2 space-y-1.5 text-center">
                  <div
                    class="w-6 h-6 rounded-full bg-primary-container text-on-primary mx-auto flex items-center justify-center text-[10px]">
                    <span class="material-symbols-outlined text-[14px]">smartphone</span>
                  </div>
                  <p class="font-headline-sm text-[11px]">100% Mobile Ready</p>
                  <div
                    class="w-full py-1 rounded bg-[#25D366] text-white font-label-sm text-[9px] flex items-center justify-center gap-1">
                    <span class="material-symbols-outlined text-[12px]">chat</span> Chat WhatsApp
                  </div>
                </div>
              </div>
            </div>
            <!-- Deep Dive Copy Column (Right) -->
            <div class="lg:col-span-6 space-y-space-lg">
              <div class="space-y-space-xs">
                <span
                  class="inline-block px-space-md py-space-xs rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm uppercase tracking-wider">
                  Website Development
                </span>
                <h2 class="font-headline-xl text-headline-xl text-on-surface">
                  Bangun Kehadiran Digital yang Lebih Profesional
                </h2>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                  Website bukan sekadar tempat menampilkan profil. Website adalah representasi reputasi bisnis Anda di
                  dunia digital dan menjadi pintu masuk utama calon klien menilai kredibilitas penawaran Anda.
                </p>
              </div>
              <!-- Checklist -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm pt-space-xs">
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-primary-container text-[20px]">check_circle</span>
                  <span class="font-body-md text-body-sm text-on-surface">Company Profile Website</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-primary-container text-[20px]">check_circle</span>
                  <span class="font-body-md text-body-sm text-on-surface">Landing Page Berkonversi</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-primary-container text-[20px]">check_circle</span>
                  <span class="font-body-md text-body-sm text-on-surface">Responsive Desktop &amp; Mobile</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-primary-container text-[20px]">check_circle</span>
                  <span class="font-body-md text-body-sm text-on-surface">Integrasi WhatsApp Langsung</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-primary-container text-[20px]">check_circle</span>
                  <span class="font-body-md text-body-sm text-on-surface">Struktur SEO Siap Google</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-primary-container text-[20px]">check_circle</span>
                  <span class="font-body-md text-body-sm text-on-surface">CMS Mudah Dikelola Sendiri</span>
                </div>
              </div>
              <div class="pt-space-sm space-y-space-sm">
                <a class="inline-flex items-center justify-center bg-primary-container hover:bg-secondary-container text-on-primary font-headline-sm text-label-md px-space-xl py-3.5 rounded-xl shadow-md transition-all"
                  href="#">
                  Buat Website
                  <span class="material-symbols-outlined text-[18px] ml-2">arrow_forward</span>
                </a>
                <p class="font-body-sm text-[13px] text-tertiary">
                  Cocok untuk: UMKM, perusahaan jasa, klinik &amp; faskes, distributor, dan bisnis lokal.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ==================================================
       SECTION 4 — E-COMMERCE DEVELOPMENT (DEEP DIVE)
  ================================================== -->
      <section class="w-full bg-surface py-space-3xl" id="deep-ecommerce">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
            <!-- Content Column (Left) -->
            <div class="lg:col-span-6 space-y-space-lg">
              <div class="space-y-space-xs">
                <span
                  class="inline-block px-space-md py-space-xs rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm uppercase tracking-wider">
                  E-Commerce
                </span>
                <h2 class="font-headline-xl text-headline-xl text-on-surface">
                  Jual Produk Melalui Toko Online Milik Anda Sendiri
                </h2>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                  Bangun channel penjualan digital mandiri yang memungkinkan pelanggan melihat produk, melakukan
                  checkout, dan menyelesaikan pembayaran seketika tanpa beban potongan komisi marketplace yang tinggi.
                </p>
              </div>
              <!-- Checklist -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm pt-space-xs">
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-primary-container text-[20px]">check_circle</span>
                  <span class="font-body-md text-body-sm text-on-surface">Katalog Produk Dinamis</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-primary-container text-[20px]">check_circle</span>
                  <span class="font-body-md text-body-sm text-on-surface">Cart &amp; Instant Checkout</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-primary-container text-[20px]">check_circle</span>
                  <span class="font-body-md text-body-sm text-on-surface">Payment QRIS, VA, E-Wallet</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-primary-container text-[20px]">check_circle</span>
                  <span class="font-body-md text-body-sm text-on-surface">Hitung Ongkir JNE, J&amp;T, SiCepat</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-primary-container text-[20px]">check_circle</span>
                  <span class="font-body-md text-body-sm text-on-surface">Notifikasi WhatsApp Pesanan</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="material-symbols-outlined text-primary-container text-[20px]">check_circle</span>
                  <span class="font-body-md text-body-sm text-on-surface">Akun &amp; Riwayat Transaksi</span>
                </div>
              </div>
              <div class="pt-space-sm space-y-space-sm">
                <a class="inline-flex items-center justify-center bg-primary-container hover:bg-secondary-container text-on-primary font-headline-sm text-label-md px-space-xl py-3.5 rounded-xl shadow-md transition-all"
                  href="#">
                  Bangun Toko Online
                  <span class="material-symbols-outlined text-[18px] ml-2">arrow_forward</span>
                </a>
                <p class="font-body-sm text-[13px] text-tertiary">
                  Cocok untuk: Retail, fashion brand, F&amp;B kemasan, kosmetik, distributor grosir, dan D2C brand.
                </p>
              </div>
            </div>
            <!-- Visual Mockup Column (Right) -->
            <div class="lg:col-span-6 relative">
              <div class="w-full bg-surface-container-lowest p-space-lg rounded-2xl shadow-xl space-y-space-md">
                <!-- Store Header -->
                <div class="flex items-center justify-between pb-space-xs">
                  <div class="font-headline-sm text-body-md font-bold text-on-surface flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-container">store</span>
                    Nusantara Storefront
                  </div>
                  <div class="flex items-center gap-3">
                    <div class="relative">
                      <span class="material-symbols-outlined text-on-surface-variant">shopping_bag</span>
                      <span
                        class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-primary-container text-on-primary text-[9px] flex items-center justify-center font-bold">2</span>
                    </div>
                  </div>
                </div>
                <!-- Product Items Preview -->
                <div class="grid grid-cols-2 gap-space-md">
                  <div class="bg-surface-container-low rounded-xl p-space-sm space-y-2">
                    <div
                      class="h-28 rounded-lg bg-surface-container flex items-center justify-center text-tertiary relative">
                      <span class="material-symbols-outlined text-[36px] text-primary-container/40">apparel</span>
                      <span
                        class="absolute top-2 left-2 px-1.5 py-0.5 rounded bg-primary-container text-on-primary font-label-sm text-[9px] font-bold">Diskon
                        15%</span>
                    </div>
                    <div>
                      <p class="font-headline-sm text-body-sm text-on-surface">Kemeja Tenun Etnik</p>
                      <p class="font-label-sm text-[13px] text-primary font-bold">Rp 185.000</p>
                    </div>
                  </div>
                  <div class="bg-surface-container-low rounded-xl p-space-sm space-y-2">
                    <div
                      class="h-28 rounded-lg bg-surface-container flex items-center justify-center text-tertiary relative">
                      <span class="material-symbols-outlined text-[36px] text-primary-container/40">coffee</span>
                      <span
                        class="absolute top-2 left-2 px-1.5 py-0.5 rounded bg-[#16A34A] text-white font-label-sm text-[9px] font-bold">Ready
                        Stok</span>
                    </div>
                    <div>
                      <p class="font-headline-sm text-body-sm text-on-surface">Kopi Arabika Toraja 250g</p>
                      <p class="font-label-sm text-[13px] text-primary font-bold">Rp 75.000</p>
                    </div>
                  </div>
                </div>
                <!-- Mini Checkout / Payment Drawer Mock -->
                <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-md space-y-space-xs">
                  <div class="flex items-center justify-between text-body-sm">
                    <span class="font-medium text-on-surface">Metode Pembayaran</span>
                    <span class="font-label-sm text-primary text-[12px]">Auto Check</span>
                  </div>
                  <div class="flex items-center gap-2 pt-1">
                    <div
                      class="px-2.5 py-1 rounded bg-surface-container text-on-surface text-[11px] font-bold flex items-center gap-1">
                      <span class="material-symbols-outlined text-[14px] text-primary-container">qr_code_2</span> QRIS
                      Instan
                    </div>
                    <div class="px-2.5 py-1 rounded bg-surface-container text-on-surface text-[11px] font-medium">BCA VA
                    </div>
                    <div class="px-2.5 py-1 rounded bg-surface-container text-on-surface text-[11px] font-medium">
                      Mandiri</div>
                    <div class="px-2.5 py-1 rounded bg-surface-container text-on-surface text-[11px] font-medium">GoPay
                    </div>
                  </div>
                  <div class="pt-2 flex items-center justify-between">
                    <div>
                      <div class="text-[10px] text-tertiary font-body-sm">Total Transaksi</div>
                      <div class="font-headline-sm text-body-md text-on-surface font-bold">Rp 260.000</div>
                    </div>
                    <div
                      class="px-4 py-2 rounded-lg bg-[#25D366] text-white font-headline-sm text-[12px] flex items-center gap-1">
                      <span class="material-symbols-outlined text-[14px]">check</span> Bayar Otomatis
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ==================================================
       SECTION 5 — WEB APPLICATION (DARK SECTION)
  ================================================== -->
      <section class="w-full bg-inverse-surface text-inverse-on-surface py-space-3xl" id="deep-webapp">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
            <!-- Visual Column: Operations Dashboard (Left) -->
            <div class="lg:col-span-7">
              <div class="bg-on-background/70 backdrop-blur-md rounded-2xl p-space-lg shadow-2xl space-y-space-md">
                <!-- Dashboard Bar -->
                <div class="flex items-center justify-between pb-space-xs">
                  <div class="flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full bg-primary-container"></div>
                    <span class="font-headline-sm text-body-md font-bold text-surface-container-lowest">Operations
                      Command Portal</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <span
                      class="px-2.5 py-0.5 rounded-full bg-primary-container/20 text-primary-fixed text-[11px] font-label-sm font-semibold">Live
                      Sync Active</span>
                  </div>
                </div>
                <!-- Stats Metric Cards -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-space-sm">
                  <div class="bg-surface-container-high/10 p-space-sm rounded-xl space-y-1">
                    <p class="text-[10px] font-label-sm uppercase tracking-wider text-surface-dim">Total Revenue</p>
                    <p class="font-headline-sm text-body-md text-surface-container-lowest font-bold">Rp 48.650.000</p>
                    <p class="text-[10px] text-[#22C55E] flex items-center gap-0.5 font-medium">+18.4% bln ini</p>
                  </div>
                  <div class="bg-surface-container-high/10 p-space-sm rounded-xl space-y-1">
                    <p class="text-[10px] font-label-sm uppercase tracking-wider text-surface-dim">Orders Masuk</p>
                    <p class="font-headline-sm text-body-md text-surface-container-lowest font-bold">142 Pesanan</p>
                    <p class="text-[10px] text-[#22C55E] flex items-center gap-0.5 font-medium">99.2% Selesai</p>
                  </div>
                  <div class="bg-surface-container-high/10 p-space-sm rounded-xl space-y-1">
                    <p class="text-[10px] font-label-sm uppercase tracking-wider text-surface-dim">Customer Aktif</p>
                    <p class="font-headline-sm text-body-md text-surface-container-lowest font-bold">1.240 User</p>
                    <p class="text-[10px] text-surface-dim font-medium">+38 minggu ini</p>
                  </div>
                  <div class="bg-surface-container-high/10 p-space-sm rounded-xl space-y-1">
                    <p class="text-[10px] font-label-sm uppercase tracking-wider text-surface-dim">Inventory Health</p>
                    <p class="font-headline-sm text-body-md text-surface-container-lowest font-bold">98% In-Stock</p>
                    <p class="text-[10px] text-primary-fixed font-medium">4 SKU Low</p>
                  </div>
                </div>
                <!-- Chart Simulation SVG -->
                <div class="bg-surface-container-high/10 p-space-md rounded-xl space-y-2">
                  <div class="flex items-center justify-between text-[11px] text-surface-dim">
                    <span class="font-medium text-surface-container-lowest">Grafik Performa Operasional Mingguan</span>
                    <span>Real-time DB query: 14ms</span>
                  </div>
                  <svg class="w-full h-24 text-primary-container" fill="none" preserveaspectratio="none"
                    viewbox="0 0 400 80">
                    <path d="M0,65 Q50,45 100,55 T200,30 T300,40 T400,10" fill="none" stroke="currentColor"
                      stroke-width="3"></path>
                    <path d="M0,65 Q50,45 100,55 T200,30 T300,40 T400,10 L400,80 L0,80 Z" fill="currentColor"
                      fill-opacity="0.12"></path>
                    <circle cx="200" cy="30" fill="currentColor" r="4"></circle>
                    <circle cx="400" cy="10" fill="currentColor" r="4"></circle>
                  </svg>
                </div>
                <!-- Mini Recent Orders Table -->
                <div class="bg-surface-container-high/10 rounded-xl overflow-hidden text-[11px]">
                  <div
                    class="px-space-md py-2 bg-surface-container-high/20 text-surface-dim font-label-sm flex justify-between">
                    <span>Pelanggan</span>
                    <span>Layanan / Unit</span>
                    <span>Status</span>
                  </div>
                  <div class="divide-y divide-surface-container-high/10">
                    <div class="px-space-md py-2 flex justify-between items-center text-surface-container-lowest">
                      <span>Dr. Hendra (Klinik Sehat)</span>
                      <span class="text-surface-dim">Modul Rekam Medis</span>
                      <span
                        class="px-2 py-0.5 rounded bg-[#16A34A]/20 text-[#22C55E] font-medium text-[10px]">Active</span>
                    </div>
                    <div class="px-space-md py-2 flex justify-between items-center text-surface-container-lowest">
                      <span>PT Logistik Cepat</span>
                      <span class="text-surface-dim">Manifest Dispatcher</span>
                      <span
                        class="px-2 py-0.5 rounded bg-primary-container/20 text-primary-fixed font-medium text-[10px]">Processing</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Copy Column (Right) -->
            <div class="lg:col-span-5 space-y-space-lg">
              <div class="space-y-space-xs">
                <span
                  class="inline-block px-space-md py-space-xs rounded-full bg-primary-container text-on-primary font-label-sm text-label-sm uppercase tracking-wider">
                  Web Application
                </span>
                <h2 class="font-headline-xl text-headline-xl text-surface-container-lowest">
                  Sistem yang Dibangun Mengikuti Proses Bisnis Anda
                </h2>
                <p class="font-body-md text-body-md text-surface-dim leading-relaxed">
                  Ketika spreadsheet dan aplikasi umum siap pakai sudah tidak lagi sanggup mengimbangi kompleksitas
                  transaksi, web application hadir dengan alur kerja khusus yang presisi, terukur, dan aman.
                </p>
              </div>
              <!-- 6 Use Cases Grid -->
              <div class="grid grid-cols-2 gap-space-sm pt-space-xs">
                <div class="p-space-sm rounded-xl bg-surface-container-high/10 space-y-1">
                  <span class="material-symbols-outlined text-primary-fixed text-[20px]">inventory_2</span>
                  <p class="font-headline-sm text-body-sm text-surface-container-lowest">Inventory Management</p>
                </div>
                <div class="p-space-sm rounded-xl bg-surface-container-high/10 space-y-1">
                  <span class="material-symbols-outlined text-primary-fixed text-[20px]">calendar_month</span>
                  <p class="font-headline-sm text-body-sm text-surface-container-lowest">Booking &amp; Scheduling</p>
                </div>
                <div class="p-space-sm rounded-xl bg-surface-container-high/10 space-y-1">
                  <span class="material-symbols-outlined text-primary-fixed text-[20px]">group</span>
                  <p class="font-headline-sm text-body-sm text-surface-container-lowest">CRM &amp; Sales Pipeline</p>
                </div>
                <div class="p-space-sm rounded-xl bg-surface-container-high/10 space-y-1">
                  <span class="material-symbols-outlined text-primary-fixed text-[20px]">receipt_long</span>
                  <p class="font-headline-sm text-body-sm text-surface-container-lowest">Order Management</p>
                </div>
                <div class="p-space-sm rounded-xl bg-surface-container-high/10 space-y-1">
                  <span class="material-symbols-outlined text-primary-fixed text-[20px]">account_balance_wallet</span>
                  <p class="font-headline-sm text-body-sm text-surface-container-lowest">Finance Dashboard</p>
                </div>
                <div class="p-space-sm rounded-xl bg-surface-container-high/10 space-y-1">
                  <span class="material-symbols-outlined text-primary-fixed text-[20px]">badge</span>
                  <p class="font-headline-sm text-body-sm text-surface-container-lowest">Internal Staff Portal</p>
                </div>
              </div>
              <div class="pt-space-sm">
                <a class="inline-flex items-center justify-center bg-primary-container hover:bg-secondary-container text-on-primary font-headline-sm text-label-md px-space-xl py-3.5 rounded-xl shadow-md transition-all"
                  href="#">
                  Diskusikan Sistem Anda
                  <span class="material-symbols-outlined text-[18px] ml-2">arrow_forward</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ==================================================
       SECTION 6 — BUSINESS AUTOMATION (DEEP DIVE)
  ================================================== -->
      <section class="w-full bg-surface-container-lowest py-space-3xl" id="deep-automation">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin space-y-space-2xl">
          <!-- Section Header -->
          <div class="text-center max-w-2xl mx-auto space-y-space-xs">
            <span
              class="inline-block px-space-md py-space-xs rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm uppercase tracking-wider">
              Business Automation
            </span>
            <h2 class="font-headline-xl text-headline-xl text-on-surface">
              Kurangi Pekerjaan Manual. Biarkan Sistem yang Bekerja.
            </h2>
            <p class="font-body-md text-body-md text-on-surface-variant">
              Hubungkan berbagai aplikasi dan otomatisasi pekerjaan berulang agar tim Anda dapat fokus pada pertumbuhan
              dan layanan pelanggan yang bernilai tinggi.
            </p>
          </div>
          <!-- Horizontal Pipeline Visualization -->
          <div class="bg-surface-container-low p-space-xl rounded-2xl shadow-sm">
            <div class="text-center mb-space-lg">
              <span class="font-label-sm text-[12px] uppercase tracking-wider text-primary font-bold">Standard
                Integrated Pipeline Architecture</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-space-sm items-center text-center">
              <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm">
                <div
                  class="w-10 h-10 rounded-full bg-primary-fixed text-primary mx-auto mb-2 flex items-center justify-center">
                  <span class="material-symbols-outlined text-[20px]">assignment</span>
                </div>
                <p class="font-headline-sm text-body-sm text-on-surface font-semibold">Form Input</p>
                <p class="text-[11px] text-tertiary">Website / Landing</p>
              </div>
              <div class="hidden md:flex justify-center text-primary-container">
                <span class="material-symbols-outlined text-[24px]">trending_flat</span>
              </div>
              <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm">
                <div
                  class="w-10 h-10 rounded-full bg-primary-fixed text-primary mx-auto mb-2 flex items-center justify-center">
                  <span class="material-symbols-outlined text-[20px]">database</span>
                </div>
                <p class="font-headline-sm text-body-sm text-on-surface font-semibold">Database Sistem</p>
                <p class="text-[11px] text-tertiary">Cloud SQL / Sheets</p>
              </div>
              <div class="hidden md:flex justify-center text-primary-container">
                <span class="material-symbols-outlined text-[24px]">trending_flat</span>
              </div>
              <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm">
                <div
                  class="w-10 h-10 rounded-full bg-primary-container text-on-primary mx-auto mb-2 flex items-center justify-center">
                  <span class="material-symbols-outlined text-[20px]">sync_alt</span>
                </div>
                <p class="font-headline-sm text-body-sm text-on-surface font-semibold">Automation Engine</p>
                <p class="text-[11px] text-tertiary">n8n / Webhook / API</p>
              </div>
            </div>
            <!-- Bottom Output Split -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md mt-space-md pt-space-md">
              <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center gap-space-md">
                <div
                  class="w-10 h-10 rounded-full bg-[#DCFCE7] text-[#15803D] flex items-center justify-center flex-shrink-0">
                  <span class="material-symbols-outlined text-[20px]">send</span>
                </div>
                <div>
                  <p class="font-headline-sm text-body-sm text-on-surface font-semibold">WhatsApp &amp; Email Notifikasi
                  </p>
                  <p class="font-body-sm text-[12px] text-tertiary">Pelanggan menerima konfirmasi, invoice PDF &amp;
                    update resi dalam hitungan detik.</p>
                </div>
              </div>
              <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex items-center gap-space-md">
                <div
                  class="w-10 h-10 rounded-full bg-primary-fixed text-primary flex items-center justify-center flex-shrink-0">
                  <span class="material-symbols-outlined text-[20px]">analytics</span>
                </div>
                <div>
                  <p class="font-headline-sm text-body-sm text-on-surface font-semibold">Laporan Terpusat Otomatis</p>
                  <p class="font-body-sm text-[12px] text-tertiary">Rekap penjualan dikirim langsung ke grup WA
                    manajemen setiap pukul 21:00 WIB.</p>
                </div>
              </div>
            </div>
          </div>
          <!-- 5 Practical Real-life Workflow Cards -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-md">
            <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm space-y-2">
              <div
                class="w-8 h-8 rounded-lg bg-primary-fixed text-primary flex items-center justify-center text-label-sm font-bold">
                1</div>
              <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">Registrasi &amp; Leads Instan</h4>
              <p class="font-body-sm text-body-sm text-on-surface-variant">Form masuk → simpan database pusat → otomatis
                kirim WhatsApp ucapan selamat datang &amp; instruksi.</p>
            </div>
            <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm space-y-2">
              <div
                class="w-8 h-8 rounded-lg bg-primary-fixed text-primary flex items-center justify-center text-label-sm font-bold">
                2</div>
              <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">Auto Invoice &amp; Sinkron Stok
              </h4>
              <p class="font-body-sm text-body-sm text-on-surface-variant">Order masuk → kurangi kuota stok gudang →
                generate invoice PDF berstempel lunas secara instan.</p>
            </div>
            <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm space-y-2">
              <div
                class="w-8 h-8 rounded-lg bg-primary-fixed text-primary flex items-center justify-center text-label-sm font-bold">
                3</div>
              <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">Daily Executive Report</h4>
              <p class="font-body-sm text-body-sm text-on-surface-variant">Data transaksi harian → agregasi omzet
                otomatis → kirim ringkasan ke WhatsApp dan email owner.</p>
            </div>
            <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm space-y-2">
              <div
                class="w-8 h-8 rounded-lg bg-primary-fixed text-primary flex items-center justify-center text-label-sm font-bold">
                4</div>
              <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">Booking &amp; Pengingat Janji</h4>
              <p class="font-body-sm text-body-sm text-on-surface-variant">Reservasi masuk → auto sinkron ke Google
                Calendar dokter/konsultan → kirim reminder H-1 jam ke pasien.</p>
            </div>
            <div
              class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm space-y-2 md:col-span-2 lg:col-span-2">
              <div
                class="w-8 h-8 rounded-lg bg-primary-fixed text-primary flex items-center justify-center text-label-sm font-bold">
                5</div>
              <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">Smart Sales Lead Allocation</h4>
              <p class="font-body-sm text-body-sm text-on-surface-variant">Lead iklan masuk → distribusikan bergantian
                (round-robin) ke WhatsApp sales tim → pantau status follow-up di dashboard CRM.</p>
            </div>
          </div>
          <!-- CTA -->
          <div class="text-center pt-space-xs">
            <a class="inline-flex items-center justify-center bg-primary-container hover:bg-secondary-container text-on-primary font-headline-sm text-label-md px-space-2xl py-3.5 rounded-xl shadow-md transition-all"
              href="#">
              Otomatiskan Bisnis
              <span class="material-symbols-outlined text-[18px] ml-2">bolt</span>
            </a>
          </div>
        </div>
      </section>
      <!-- ==================================================
       SECTION 7 — WEBSITE MAINTENANCE & SUPPORT
  ================================================== -->
      <section class="w-full bg-primary-fixed/30 py-space-3xl" id="deep-maintenance">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
            <!-- Copy Column (Left) -->
            <div class="lg:col-span-5 space-y-space-lg">
              <div class="space-y-space-xs">
                <span
                  class="inline-block px-space-md py-space-xs rounded-full bg-primary-container text-on-primary font-label-sm text-label-sm uppercase tracking-wider">
                  Maintenance &amp; Support
                </span>
                <h2 class="font-headline-xl text-headline-xl text-on-surface">
                  Website Tetap Aman, Cepat, dan Terawat
                </h2>
                <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                  Website memerlukan pemeliharaan berkelanjutan setelah tayang. Kami menjaga website Anda selalu
                  beroperasi prima, terlindungi dari malware, dan siap melayani pengunjung 24 jam setiap hari tanpa
                  kendala tak terduga.
                </p>
              </div>
              <div>
                <a class="inline-flex items-center justify-center bg-inverse-surface hover:bg-on-background text-inverse-on-surface font-headline-sm text-label-md px-space-xl py-3.5 rounded-xl shadow-md transition-all"
                  href="#">
                  Lihat Paket Maintenance
                  <span class="material-symbols-outlined text-[18px] ml-2">shield</span>
                </a>
              </div>
            </div>
            <!-- 6 Benefit Cards (Right) -->
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-space-md">
              <div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm space-y-2">
                <div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                  <span class="material-symbols-outlined text-[20px]">update</span>
                </div>
                <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">WordPress &amp; Theme Updates
                </h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Pembaruan rutin versi core stabil tanpa
                  merusak layout dan styling yang sudah berjalan.</p>
              </div>
              <div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm space-y-2">
                <div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                  <span class="material-symbols-outlined text-[20px]">extension</span>
                </div>
                <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">Plugin &amp; Compatibility Test
                </h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Uji kompatibilitas di server staging
                  sebelum dipasang ke website utama agar tidak terjadi konflik script.</p>
              </div>
              <div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm space-y-2">
                <div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                  <span class="material-symbols-outlined text-[20px]">cloud_sync</span>
                </div>
                <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">Regular Cloud Backup</h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Cadangan data otomatis harian dan mingguan
                  yang disimpan di cloud storage independen terpisah.</p>
              </div>
              <div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm space-y-2">
                <div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                  <span class="material-symbols-outlined text-[20px]">security</span>
                </div>
                <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">Security &amp; Malware Scan</h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Firewall aktif, proteksi brute force login,
                  dan scanning malware proaktif secara berkala.</p>
              </div>
              <div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm space-y-2">
                <div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                  <span class="material-symbols-outlined text-[20px]">support_agent</span>
                </div>
                <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">Bug Fixing &amp; Fast Support
                </h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Bantuan teknis via WhatsApp khusus saat
                  terjadi kendala tampilan, form macet, atau database down.</p>
              </div>
              <div class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm space-y-2">
                <div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                  <span class="material-symbols-outlined text-[20px]">speed</span>
                </div>
                <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">Performance Optimization</h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Monitor Core Web Vitals, optimasi cache
                  server, dan kompresi aset gambar agar loading selalu instan.</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ==================================================
       SECTION 8 — WHICH SERVICE DO YOU NEED? (DECISION HELPER)
  ================================================== -->
      <section class="w-full bg-surface-container-lowest py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin space-y-space-2xl">
          <!-- Section Header -->
          <div class="text-center max-w-2xl mx-auto space-y-space-xs">
            <span
              class="inline-block px-space-md py-space-xs rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm uppercase tracking-wider">
              Find Your Solution
            </span>
            <h2 class="font-headline-xl text-headline-xl text-on-surface">
              Belum Tahu Layanan yang Anda Butuhkan?
            </h2>
            <p class="font-body-md text-body-md text-on-surface-variant">
              Mulai dari tantangan riil bisnis Anda saat ini. Kami bantu merekomendasikan solusi teknologi yang paling
              efisien tanpa membebani biaya operasional.
            </p>
          </div>
          <!-- 5 Problem-to-Solution Cards -->
          <div class="space-y-space-sm max-w-4xl mx-auto">
            <!-- 1 -->
            <div
              class="bg-surface-container-low p-space-lg rounded-2xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-md hover:bg-surface-container transition-colors">
              <div class="flex items-start gap-space-sm">
                <span class="material-symbols-outlined text-primary-container text-[24px] mt-0.5">help</span>
                <div>
                  <p class="font-headline-sm text-body-md text-on-surface font-semibold">“Saya belum punya website dan
                    ingin bisnis terlihat lebih terpercaya di mata klien &amp; mitra.”</p>
                  <p class="font-body-sm text-body-sm text-on-surface-variant">Fokus pada branding profil, showcase
                    portofolio, dan nomor kontak resmi terverifikasi.</p>
                </div>
              </div>
              <span
                class="inline-flex items-center self-start sm:self-auto px-space-md py-2 rounded-xl bg-primary-container text-on-primary font-label-md text-label-sm font-bold whitespace-nowrap shadow-sm">
                → Website Development
              </span>
            </div>
            <!-- 2 -->
            <div
              class="bg-surface-container-low p-space-lg rounded-2xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-md hover:bg-surface-container transition-colors">
              <div class="flex items-start gap-space-sm">
                <span class="material-symbols-outlined text-primary-container text-[24px] mt-0.5">help</span>
                <div>
                  <p class="font-headline-sm text-body-md text-on-surface font-semibold">“Saya ingin jualan langsung
                    melalui website sendiri tanpa potongan fee marketplace.”</p>
                  <p class="font-body-sm text-body-sm text-on-surface-variant">Menerima pembayaran QRIS langsung ke
                    rekening sendiri dan kirim invoice WhatsApp.</p>
                </div>
              </div>
              <span
                class="inline-flex items-center self-start sm:self-auto px-space-md py-2 rounded-xl bg-primary-container text-on-primary font-label-md text-label-sm font-bold whitespace-nowrap shadow-sm">
                → E-commerce Development
              </span>
            </div>
            <!-- 3 -->
            <div
              class="bg-surface-container-low p-space-lg rounded-2xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-md hover:bg-surface-container transition-colors">
              <div class="flex items-start gap-space-sm">
                <span class="material-symbols-outlined text-primary-container text-[24px] mt-0.5">help</span>
                <div>
                  <p class="font-headline-sm text-body-md text-on-surface font-semibold">“Saya ingin membuat sistem
                    custom untuk mencatat stok, antrean klinik, dan operasional.”</p>
                  <p class="font-body-sm text-body-sm text-on-surface-variant">Database internal yang disesuaikan 100%
                    dengan standard operating procedure perusahaan.</p>
                </div>
              </div>
              <span
                class="inline-flex items-center self-start sm:self-auto px-space-md py-2 rounded-xl bg-primary-container text-on-primary font-label-md text-label-sm font-bold whitespace-nowrap shadow-sm">
                → Web Application
              </span>
            </div>
            <!-- 4 -->
            <div
              class="bg-surface-container-low p-space-lg rounded-2xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-md hover:bg-surface-container transition-colors">
              <div class="flex items-start gap-space-sm">
                <span class="material-symbols-outlined text-primary-container text-[24px] mt-0.5">help</span>
                <div>
                  <p class="font-headline-sm text-body-md text-on-surface font-semibold">“Tim saya terlalu banyak
                    mengerjakan pekerjaan manual yang berulang dan melelahkan.”</p>
                  <p class="font-body-sm text-body-sm text-on-surface-variant">Hubungkan Google Sheets, WhatsApp, CRM,
                    dan sistem keuangan tanpa ketik ulang manual.</p>
                </div>
              </div>
              <span
                class="inline-flex items-center self-start sm:self-auto px-space-md py-2 rounded-xl bg-primary-container text-on-primary font-label-md text-label-sm font-bold whitespace-nowrap shadow-sm">
                → Business Automation
              </span>
            </div>
            <!-- 5 -->
            <div
              class="bg-surface-container-low p-space-lg rounded-2xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-md hover:bg-surface-container transition-colors">
              <div class="flex items-start gap-space-sm">
                <span class="material-symbols-outlined text-primary-container text-[24px] mt-0.5">help</span>
                <div>
                  <p class="font-headline-sm text-body-md text-on-surface font-semibold">“Saya sudah punya website
                    tetapi tidak ada staf yang merawat, update, dan backup.”</p>
                  <p class="font-body-sm text-body-sm text-on-surface-variant">Serahkan keamanan, update versi, dan
                    pemeliharaan server ke tim teknis kami.</p>
                </div>
              </div>
              <span
                class="inline-flex items-center self-start sm:self-auto px-space-md py-2 rounded-xl bg-primary-container text-on-primary font-label-md text-label-sm font-bold whitespace-nowrap shadow-sm">
                → Website Maintenance
              </span>
            </div>
          </div>
          <!-- Action Prompt Banner -->
          <div class="max-w-4xl mx-auto bg-surface-container p-space-xl rounded-2xl text-center space-y-space-md">
            <h3 class="font-headline-md text-headline-md text-on-surface">Masih Ragu Menentukan Pilihan?</h3>
            <p class="font-body-md text-body-md text-on-surface-variant max-w-xl mx-auto">
              Diskusikan secara santai dengan konsultan teknologi kami tanpa komitmen awal. Kami bantu petakan roadmap
              sistem bisnis Anda.
            </p>
            <a class="inline-flex items-center justify-center bg-primary-container hover:bg-secondary-container text-on-primary font-headline-sm text-label-md px-space-2xl py-3.5 rounded-xl shadow-md transition-all"
              href="#">
              Ceritakan Kebutuhan Anda — Konsultasi Gratis WhatsApp
              <span class="material-symbols-outlined text-[18px] ml-2">chat</span>
            </a>
          </div>
        </div>
      </section>
      <!-- ==================================================
       SECTION 9 — COMBINE SERVICES (DIGITAL ECOSYSTEM)
  ================================================== -->
      <section class="w-full bg-inverse-surface text-inverse-on-surface py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin space-y-space-2xl">
          <!-- Section Header -->
          <div class="text-center max-w-2xl mx-auto space-y-space-xs">
            <span
              class="inline-block px-space-md py-space-xs rounded-full bg-primary-container text-on-primary font-label-sm text-label-sm uppercase tracking-wider">
              Connected Digital System
            </span>
            <h2 class="font-headline-xl text-headline-xl text-surface-container-lowest">
              Layanan Bisa Digabungkan Menjadi Satu Sistem
            </h2>
            <p class="font-body-md text-body-md text-surface-dim">
              Website, aplikasi bisnis, dan automasi dapat saling terhubung membentuk alur operasional otomatis tanpa
              hambatan kerja antar divisi.
            </p>
          </div>
          <!-- Connected Flow Diagram -->
          <div class="p-space-xl rounded-2xl bg-surface-container-high/10 space-y-space-lg">
            <div class="grid grid-cols-2 md:grid-cols-6 gap-space-sm text-center">
              <div class="p-space-sm bg-on-background/40 rounded-xl space-y-1">
                <span class="material-symbols-outlined text-primary-fixed text-[24px]">public</span>
                <p class="font-headline-sm text-[12px] text-surface-container-lowest">Website / Landing</p>
              </div>
              <div class="p-space-sm bg-on-background/40 rounded-xl space-y-1">
                <span class="material-symbols-outlined text-primary-fixed text-[24px]">input</span>
                <p class="font-headline-sm text-[12px] text-surface-container-lowest">Lead / Order Masuk</p>
              </div>
              <div class="p-space-sm bg-on-background/40 rounded-xl space-y-1">
                <span class="material-symbols-outlined text-primary-fixed text-[24px]">point_of_sale</span>
                <p class="font-headline-sm text-[12px] text-surface-container-lowest">Business POS / App</p>
              </div>
              <div class="p-space-sm bg-on-background/40 rounded-xl space-y-1">
                <span class="material-symbols-outlined text-primary-fixed text-[24px]">psychology</span>
                <p class="font-headline-sm text-[12px] text-surface-container-lowest">Workflow Logic</p>
              </div>
              <div class="p-space-sm bg-on-background/40 rounded-xl space-y-1">
                <span class="material-symbols-outlined text-primary-fixed text-[24px]">chat</span>
                <p class="font-headline-sm text-[12px] text-surface-container-lowest">Notif WA &amp; Email</p>
              </div>
              <div class="p-space-sm bg-on-background/40 rounded-xl space-y-1">
                <span class="material-symbols-outlined text-primary-fixed text-[24px]">table_chart</span>
                <p class="font-headline-sm text-[12px] text-surface-container-lowest">Rekap Laporan</p>
              </div>
            </div>
            <!-- Practical Scenario Case Box -->
            <div class="p-space-lg rounded-xl bg-on-background/60 space-y-2">
              <div class="flex items-center gap-2 text-primary-fixed">
                <span class="material-symbols-outlined text-[20px]">lightbulb</span>
                <span class="font-headline-sm text-body-sm font-semibold uppercase tracking-wider">Contoh Nyata di
                  Lapangan</span>
              </div>
              <p class="font-body-md text-body-sm text-surface-dim leading-relaxed">
                Customer mengisi form reservasi di website → data langsung tercatat di database CRM internal klinik →
                notifikasi WhatsApp konfirmasi instan meluncur ke nomor pasien beserta link Google Maps → reminder
                otomatis terkirim H-1 → dokter membuka rekam medis digital via tablet tanpa kertas.
              </p>
            </div>
          </div>
        </div>
      </section>
      <!-- ==================================================
       SECTION 10 — HOW WE WORK (OUR PROCESS)
  ================================================== -->
      <section class="w-full bg-surface-container-lowest py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin space-y-space-2xl">
          <!-- Section Header -->
          <div class="text-center max-w-2xl mx-auto space-y-space-xs">
            <span
              class="inline-block px-space-md py-space-xs rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm uppercase tracking-wider">
              Our Process
            </span>
            <h2 class="font-headline-xl text-headline-xl text-on-surface">
              Dari Kebutuhan Menjadi Solusi Nyata
            </h2>
            <p class="font-body-md text-body-md text-on-surface-variant">
              Metodologi terstruktur, transparan, dan berorientasi hasil agar setiap rupiah investasi teknologi Anda
              memberikan dampak nyata bagi bisnis.
            </p>
          </div>
          <!-- 5 Progression Steps Grid -->
          <div class="grid grid-cols-1 md:grid-cols-5 gap-space-md">
            <!-- 01 -->
            <div
              class="bg-surface-container-low p-space-lg rounded-2xl shadow-sm space-y-space-sm flex flex-col justify-between">
              <div class="space-y-space-xs">
                <span class="font-display text-headline-lg text-primary-container font-extrabold">01</span>
                <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">Discovery</h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                  Mempelajari model bisnis, alur kerja harian tim, kendala operasional, dan target pencapaian terukur.
                </p>
              </div>
              <div class="w-full h-1 rounded-full bg-primary-container/20">
                <div class="w-full h-full bg-primary-container rounded-full"></div>
              </div>
            </div>
            <!-- 02 -->
            <div
              class="bg-surface-container-low p-space-lg rounded-2xl shadow-sm space-y-space-sm flex flex-col justify-between">
              <div class="space-y-space-xs">
                <span class="font-display text-headline-lg text-primary-container font-extrabold">02</span>
                <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">Solution Plan</h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                  Menentukan arsitektur solusi, pemilihan modul inti, timeline delivery terinci, dan estimasi biaya
                  transparan.
                </p>
              </div>
              <div class="w-full h-1 rounded-full bg-primary-container/20">
                <div class="w-full h-full bg-primary-container rounded-full"></div>
              </div>
            </div>
            <!-- 03 -->
            <div
              class="bg-surface-container-low p-space-lg rounded-2xl shadow-sm space-y-space-sm flex flex-col justify-between">
              <div class="space-y-space-xs">
                <span class="font-display text-headline-lg text-primary-container font-extrabold">03</span>
                <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">UI/UX Design</h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                  Merancang wireframe, antarmuka visual yang modern, user flow yang ramah pengguna, serta prototipe
                  interaktif.
                </p>
              </div>
              <div class="w-full h-1 rounded-full bg-primary-container/20">
                <div class="w-full h-full bg-primary-container rounded-full"></div>
              </div>
            </div>
            <!-- 04 -->
            <div
              class="bg-surface-container-low p-space-lg rounded-2xl shadow-sm space-y-space-sm flex flex-col justify-between">
              <div class="space-y-space-xs">
                <span class="font-display text-headline-lg text-primary-container font-extrabold">04</span>
                <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">Development</h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                  Pengerjaan kode bersih, integrasi API sistem pihak ketiga, uji coba keamanan, dan audit kecepatan
                  loading.
                </p>
              </div>
              <div class="w-full h-1 rounded-full bg-primary-container/20">
                <div class="w-full h-full bg-primary-container rounded-full"></div>
              </div>
            </div>
            <!-- 05 -->
            <div
              class="bg-surface-container-low p-space-lg rounded-2xl shadow-sm space-y-space-sm flex flex-col justify-between">
              <div class="space-y-space-xs">
                <span class="font-display text-headline-lg text-primary-container font-extrabold">05</span>
                <h4 class="font-headline-sm text-body-md text-on-surface font-semibold">Launch &amp; Live</h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                  Rilis resmi ke server hosting live, pelatihan penggunaan untuk tim operasional, serta pendampingan
                  intensif.
                </p>
              </div>
              <div class="w-full h-1 rounded-full bg-primary-container/20">
                <div class="w-full h-full bg-primary-container rounded-full"></div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ==================================================
       SECTION 11 — TECHNOLOGY / TOOLS
  ================================================== -->
      <section class="w-full bg-surface-container-low py-space-2xl">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin text-center space-y-space-md">
          <div class="space-y-1">
            <span
              class="inline-block px-space-md py-space-xs rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm uppercase tracking-wider">
              Technology
            </span>
            <h3 class="font-headline-lg text-headline-lg text-on-surface">Tools yang Kami Gunakan</h3>
            <p class="font-body-md text-body-sm text-on-surface-variant max-w-xl mx-auto">
              Teknologi dipilih berdasarkan kebutuhan riil dan kemudahan pemeliharaan jangka panjang bisnis Anda.
            </p>
          </div>
          <!-- Tech Badges -->
          <div class="flex flex-wrap justify-center items-center gap-space-sm pt-space-xs max-w-4xl mx-auto">
            <span
              class="px-space-lg py-2.5 rounded-xl bg-surface-container-lowest shadow-sm font-label-md text-body-sm text-on-surface font-semibold flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full bg-primary-container"></span> WordPress
            </span>
            <span
              class="px-space-lg py-2.5 rounded-xl bg-surface-container-lowest shadow-sm font-label-md text-body-sm text-on-surface font-semibold flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full bg-[#96588A]"></span> WooCommerce
            </span>
            <span
              class="px-space-lg py-2.5 rounded-xl bg-surface-container-lowest shadow-sm font-label-md text-body-sm text-on-surface font-semibold flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full bg-[#95BF47]"></span> Shopify
            </span>
            <span
              class="px-space-lg py-2.5 rounded-xl bg-surface-container-lowest shadow-sm font-label-md text-body-sm text-on-surface font-semibold flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full bg-[#FF2D20]"></span> Laravel
            </span>
            <span
              class="px-space-lg py-2.5 rounded-xl bg-surface-container-lowest shadow-sm font-label-md text-body-sm text-on-surface font-semibold flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full bg-[#777BB4]"></span> PHP
            </span>
            <span
              class="px-space-lg py-2.5 rounded-xl bg-surface-container-lowest shadow-sm font-label-md text-body-sm text-on-surface font-semibold flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full bg-[#00758F]"></span> MySQL
            </span>
            <span
              class="px-space-lg py-2.5 rounded-xl bg-surface-container-lowest shadow-sm font-label-md text-body-sm text-on-surface font-semibold flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full bg-[#F7DF1E]"></span> JavaScript
            </span>
            <span
              class="px-space-lg py-2.5 rounded-xl bg-surface-container-lowest shadow-sm font-label-md text-body-sm text-on-surface font-semibold flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full bg-primary-container"></span> n8n Automation
            </span>
            <span
              class="px-space-lg py-2.5 rounded-xl bg-surface-container-lowest shadow-sm font-label-md text-body-sm text-on-surface font-semibold flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full bg-[#FF4A00]"></span> Zapier
            </span>
            <span
              class="px-space-lg py-2.5 rounded-xl bg-surface-container-lowest shadow-sm font-label-md text-body-sm text-on-surface font-semibold flex items-center gap-2">
              <span class="w-2.5 h-2.5 rounded-full bg-primary"></span> REST API Integration
            </span>
          </div>
        </div>
      </section>
      <!-- ==================================================
       SECTION 12 — FREQUENTLY ASKED QUESTIONS (FAQ)
  ================================================== -->
      <section class="w-full bg-surface-container-lowest py-space-3xl">
        <div class="max-w-[960px] mx-auto px-margin-mobile lg:px-margin space-y-space-2xl">
          <!-- Section Header -->
          <div class="text-center space-y-space-xs">
            <span
              class="inline-block px-space-md py-space-xs rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm uppercase tracking-wider">
              FAQ
            </span>
            <h2 class="font-headline-xl text-headline-xl text-on-surface">
              Pertanyaan Tentang Layanan Kami
            </h2>
            <p class="font-body-md text-body-md text-on-surface-variant">
              Jawaban lugas dan transparan seputar alur kerja, integrasi, dan biaya project.
            </p>
          </div>
          <!-- FAQ Accordion List -->
          <div class="space-y-space-sm" id="services-faq-accordion">
            <!-- 1 -->
            <div class="bg-surface-container-low rounded-2xl shadow-sm p-space-md transition-all">
              <button
                class="w-full text-left flex items-center justify-between gap-4 font-headline-sm text-body-md text-on-surface font-semibold faq-toggle"
                onclick="toggleFaq(this)">
                <span>Berapa biaya pembuatan website atau sistem?</span>
                <span class="material-symbols-outlined text-primary-container transition-transform">expand_more</span>
              </button>
              <div class="faq-content hidden pt-space-sm text-body-sm text-on-surface-variant leading-relaxed">
                Biaya disesuaikan secara transparan berdasarkan kompleksitas fitur yang Anda butuhkan. Mulai dari paket
                landing page UMKM ramah anggaran hingga custom web application enterprise dengan database multi-cabang.
                Kami menyediakan quotation resmi terperinci sebelum project dimulai tanpa biaya tersembunyi.
              </div>
            </div>
            <!-- 2 -->
            <div class="bg-surface-container-low rounded-2xl shadow-sm p-space-md transition-all">
              <button
                class="w-full text-left flex items-center justify-between gap-4 font-headline-sm text-body-md text-on-surface font-semibold faq-toggle"
                onclick="toggleFaq(this)">
                <span>Berapa lama proses pengerjaan project?</span>
                <span class="material-symbols-outlined text-primary-container transition-transform">expand_more</span>
              </button>
              <div class="faq-content hidden pt-space-sm text-body-sm text-on-surface-variant leading-relaxed">
                Untuk website company profile atau landing page standar biasanya selesai dalam 5-10 hari kerja. Untuk
                toko online e-commerce lengkap dengan payment gateway membutuhkan 10-15 hari kerja. Sementara aplikasi
                web custom atau automasi multi-channel berkisar antara 2-4 minggu tergantung kesiapan data dan materi.
              </div>
            </div>
            <!-- 3 -->
            <div class="bg-surface-container-low rounded-2xl shadow-sm p-space-md transition-all">
              <button
                class="w-full text-left flex items-center justify-between gap-4 font-headline-sm text-body-md text-on-surface font-semibold faq-toggle"
                onclick="toggleFaq(this)">
                <span>Apakah bisa membuat website sesuai dengan desain sendiri (custom design)?</span>
                <span class="material-symbols-outlined text-primary-container transition-transform">expand_more</span>
              </button>
              <div class="faq-content hidden pt-space-sm text-body-sm text-on-surface-variant leading-relaxed">
                Sangat bisa. Kami menerima file desain langsung dari Figma, Adobe XD, atau sketsa referensi Anda. Kami
                juga dapat merancang desain eksklusif dari nol yang disesuaikan dengan identitas brand (brand identity
                guidelines) bisnis Anda.
              </div>
            </div>
            <!-- 4 -->
            <div class="bg-surface-container-low rounded-2xl shadow-sm p-space-md transition-all">
              <button
                class="w-full text-left flex items-center justify-between gap-4 font-headline-sm text-body-md text-on-surface font-semibold faq-toggle"
                onclick="toggleFaq(this)">
                <span>Apakah bisa membuat toko online dengan payment gateway lokal?</span>
                <span class="material-symbols-outlined text-primary-container transition-transform">expand_more</span>
              </button>
              <div class="faq-content hidden pt-space-sm text-body-sm text-on-surface-variant leading-relaxed">
                Tentu. Kami memiliki pengalaman luas mengintegrasikan payment gateway berizin Bank Indonesia seperti
                Midtrans, Xendit, Doku, dan Faspay untuk mendukung pembayaran otomatis via QRIS (semua e-wallet),
                Virtual Account BCA/Mandiri/BRI/BNI, hingga minimarket Alfamart/Indomaret.
              </div>
            </div>
            <!-- 5 -->
            <div class="bg-surface-container-low rounded-2xl shadow-sm p-space-md transition-all">
              <button
                class="w-full text-left flex items-center justify-between gap-4 font-headline-sm text-body-md text-on-surface font-semibold faq-toggle"
                onclick="toggleFaq(this)">
                <span>Apakah bisa membuat sistem khusus yang disesuaikan dengan SOP bisnis kami?</span>
                <span class="material-symbols-outlined text-primary-container transition-transform">expand_more</span>
              </button>
              <div class="faq-content hidden pt-space-sm text-body-sm text-on-surface-variant leading-relaxed">
                Ya, inilah spesialisasi layanan Custom Web Application kami. Tim kami akan membedah alur SOP Anda (mulai
                dari cara tim gudang mencatat mutasi barang, validasi approval manajer, hingga cetak surat jalan) dan
                menerjemahkannya ke dalam logika aplikasi yang mudah digunakan oleh staf lapangan.
              </div>
            </div>
            <!-- 6 -->
            <div class="bg-surface-container-low rounded-2xl shadow-sm p-space-md transition-all">
              <button
                class="w-full text-left flex items-center justify-between gap-4 font-headline-sm text-body-md text-on-surface font-semibold faq-toggle"
                onclick="toggleFaq(this)">
                <span>Apa perbedaan website company profile dan web application?</span>
                <span class="material-symbols-outlined text-primary-container transition-transform">expand_more</span>
              </button>
              <div class="faq-content hidden pt-space-sm text-body-sm text-on-surface-variant leading-relaxed">
                Website company profile berfokus pada informasi, katalog, kredibilitas, dan edukasi publik untuk
                mendatangkan kontak atau calon pembeli. Sedangkan Web Application adalah software berbasis browser yang
                memiliki logika kerja dinamis (login berjenjang, input transaksi, penghitungan rumus internal, dan
                automasi database).
              </div>
            </div>
            <!-- 7 -->
            <div class="bg-surface-container-low rounded-2xl shadow-sm p-space-md transition-all">
              <button
                class="w-full text-left flex items-center justify-between gap-4 font-headline-sm text-body-md text-on-surface font-semibold faq-toggle"
                onclick="toggleFaq(this)">
                <span>Proses operasional apa saja yang bisa diotomatisasi?</span>
                <span class="material-symbols-outlined text-primary-container transition-transform">expand_more</span>
              </button>
              <div class="faq-content hidden pt-space-sm text-body-sm text-on-surface-variant leading-relaxed">
                Hampir semua proses digital berulang: input leads form ke CRM/Sheets, notifikasi WhatsApp otomatis saat
                ada pesanan baru, generate invoice PDF dan kwitansi, sinkronisasi stok antar cabang, pengingat jatuh
                tempo pembayaran, dan auto-rekap performa sales harian.
              </div>
            </div>
            <!-- 8 -->
            <div class="bg-surface-container-low rounded-2xl shadow-sm p-space-md transition-all">
              <button
                class="w-full text-left flex items-center justify-between gap-4 font-headline-sm text-body-md text-on-surface font-semibold faq-toggle"
                onclick="toggleFaq(this)">
                <span>Apakah website dan sistem bisa terhubung langsung dengan WhatsApp?</span>
                <span class="material-symbols-outlined text-primary-container transition-transform">expand_more</span>
              </button>
              <div class="faq-content hidden pt-space-sm text-body-sm text-on-surface-variant leading-relaxed">
                Bisa. Mulai dari tombol Click-to-Chat dengan template pesan dinamis sesuai produk yang diklik, hingga
                integrasi WhatsApp Business Cloud API untuk pengiriman pesan otomatis (auto-responder atau notifikasi
                sistem 24/7).
              </div>
            </div>
            <!-- 9 -->
            <div class="bg-surface-container-low rounded-2xl shadow-sm p-space-md transition-all">
              <button
                class="w-full text-left flex items-center justify-between gap-4 font-headline-sm text-body-md text-on-surface font-semibold faq-toggle"
                onclick="toggleFaq(this)">
                <span>Apakah bisa terhubung dengan software lain melalui API?</span>
                <span class="material-symbols-outlined text-primary-container transition-transform">expand_more</span>
              </button>
              <div class="faq-content hidden pt-space-sm text-body-sm text-on-surface-variant leading-relaxed">
                Tentu. Kami menyediakan layanan integrasi REST API dan Webhook untuk menghubungkan sistem Anda dengan
                POS kasir, Accurate/Jurnal, Google Workspace, kurir ekspedisi logistik, dan software pihak ketiga
                lainnya.
              </div>
            </div>
            <!-- 10 -->
            <div class="bg-surface-container-low rounded-2xl shadow-sm p-space-md transition-all">
              <button
                class="w-full text-left flex items-center justify-between gap-4 font-headline-sm text-body-md text-on-surface font-semibold faq-toggle"
                onclick="toggleFaq(this)">
                <span>Apakah tersedia layanan maintenance dan pendampingan setelah project live?</span>
                <span class="material-symbols-outlined text-primary-container transition-transform">expand_more</span>
              </button>
              <div class="faq-content hidden pt-space-sm text-body-sm text-on-surface-variant leading-relaxed">
                Ya. Setiap project yang kami selesaikan mendapatkan garansi teknis gratis 30 hari pasca-peluncuran.
                Selain itu, kami menyediakan paket Website Maintenance bulanan agar server, backup, dan sistem Anda
                senantiasa dimonitor secara profesional.
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ==================================================
       SECTION 13 — FINAL CALL TO ACTION (ORANGE BANNER)
  ================================================== -->
      <section
        class="w-full bg-primary-container py-space-3xl px-margin-mobile lg:px-margin text-center text-on-primary relative overflow-hidden">
        <!-- Subtle circular gradient backdrop -->
        <div
          class="absolute -bottom-20 -left-20 w-80 h-80 rounded-full bg-secondary-container/40 blur-3xl pointer-events-none">
        </div>
        <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full bg-primary-fixed/20 blur-3xl pointer-events-none">
        </div>
        <div class="max-w-4xl mx-auto space-y-space-lg relative z-10">
          <div class="space-y-space-xs">
            <h2 class="font-display text-display text-on-primary">
              Mulai dari Masalah Bisnis Anda
            </h2>
            <p class="font-body-lg text-body-lg text-on-primary/90 max-w-2xl mx-auto leading-relaxed">
              Tidak yakin apakah membutuhkan website baru, custom web application, atau sekadar automasi alur WhatsApp?
              Ceritakan kendala operasional Anda sekarang, tim konsultan kami siap membantu memetakan solusi yang paling
              hemat dan berdampak.
            </p>
          </div>
          <!-- Action Buttons -->
          <div class="flex flex-wrap items-center justify-center gap-space-md pt-space-xs">
            <a class="inline-flex items-center gap-2 bg-on-background hover:bg-inverse-surface text-on-primary font-headline-sm text-label-md px-space-2xl py-4 rounded-xl shadow-xl hover:-translate-y-0.5 transition-all"
              href="#">
              <span class="material-symbols-outlined text-[20px]">chat</span>
              Konsultasi Gratis via WhatsApp
            </a>
            <a class="inline-flex items-center gap-2 bg-surface-container-lowest hover:bg-surface-container text-on-surface font-headline-sm text-label-md px-space-2xl py-4 rounded-xl shadow-md hover:-translate-y-0.5 transition-all"
              href="#">
              <span class="material-symbols-outlined text-[20px]">visibility</span>
              Lihat Portfolio Kami
            </a>
          </div>
          <!-- Trust Badges -->
          <div
            class="pt-space-md flex flex-wrap items-center justify-center gap-space-md text-[13px] font-body-sm text-on-primary/80">
            <div class="flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[18px]">bolt</span>
              <span>Respon Cepat &lt; 15 Menit</span>
            </div>
            <span>•</span>
            <div class="flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[18px]">price_check</span>
              <span>Estimasi Biaya Transparan</span>
            </div>
            <span>•</span>
            <div class="flex items-center gap-1.5">
              <span class="material-symbols-outlined text-[18px]">verified_user</span>
              <span>Garansi Pasca-Rilis 30 Hari</span>
            </div>
          </div>
        </div>
      </section>
    </div>
    <!-- Vanilla JS for Interactive Accordion -->
    <script>
      function toggleFaq(btn) {
        const parent = btn.parentElement;
        const content = parent.querySelector('.faq-content');
        const icon = btn.querySelector('.material-symbols-outlined');
        const isHidden = content.classList.contains('hidden');

        // Close all other accordions for clean single view
        document.querySelectorAll('#services-faq-accordion .faq-content').forEach(el => {
          el.classList.add('hidden');
        });
        document.querySelectorAll('#services-faq-accordion .material-symbols-outlined').forEach(el => {
          el.style.transform = 'rotate(0deg)';
        });

        if (isHidden) {
          content.classList.remove('hidden');
          icon.style.transform = 'rotate(180deg)';
        } else {
          content.classList.add('hidden');
          icon.style.transform = 'rotate(0deg)';
        }
      }
    </script>

    @endsection