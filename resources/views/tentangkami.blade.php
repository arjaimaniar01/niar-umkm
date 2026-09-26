@extends('layouts.app')

@section('content')
<div class="flex flex-col w-full font-headline-md text-on-surface">
      <!-- ================= SECTION 1: ABOUT HERO ================= -->
      <section class="w-full bg-surface-container-lowest py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <!-- Left Column -->
          <div class="lg:col-span-7 flex flex-col items-start">
            <span
              class="inline-flex items-center px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm uppercase tracking-wider mb-6">
              TENTANG KAMI
            </span>
            <h1 class="font-display text-display text-on-surface tracking-tight leading-tight mb-6">
              Membantu Bisnis Bertumbuh <span class="text-primary-container">Melalui Teknologi</span>
            </h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl mb-8 leading-relaxed">
              Kami membantu UMKM dan bisnis membangun solusi digital yang sederhana, efektif, dan sesuai kebutuhan—mulai
              dari website profesional, toko online, web application, hingga business automation.
            </p>
            <div class="flex flex-wrap items-center gap-4 mb-8">
              <a class="inline-flex items-center justify-center px-7 py-3.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md shadow-sm hover:bg-primary transition-all"
                data-path="konsultasi" href="#">
                Konsultasi Gratis
              </a>
              <a class="inline-flex items-center justify-center px-6 py-3.5 rounded-lg bg-transparent text-on-surface hover:bg-surface-container font-label-md text-label-md transition-all shadow-none"
                data-path="portfolio" href="#">
                Lihat Portfolio
              </a>
            </div>
            <div class="flex items-center gap-3 font-label-sm text-label-sm text-on-surface-variant">
              <span>Website</span>
              <span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
              <span>E-commerce</span>
              <span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
              <span>Web App</span>
              <span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
              <span>Automation</span>
            </div>
          </div>
          <!-- Right Column: Visual Mockup -->
          <div class="lg:col-span-5 relative w-full">
            <!-- Main Dashboard Mockup Card -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-xl relative z-10">
              <div class="flex items-center justify-between pb-4 mb-4 bg-surface-container-low px-4 py-2.5 rounded-xl">
                <div class="flex items-center gap-2">
                  <span class="w-3 h-3 rounded-full bg-error"></span>
                  <span class="w-3 h-3 rounded-full bg-secondary-fixed-dim"></span>
                  <span class="w-3 h-3 rounded-full bg-primary-container"></span>
                  <span class="ml-2 font-label-sm text-on-surface-variant">umkmwebkita.id</span>
                </div>
                <span class="material-symbols-outlined text-primary-container text-sm">bolt</span>
              </div>
              <div class="space-y-4">
                <!-- Header Metrics -->
                <div class="grid grid-cols-2 gap-3">
                  <div class="p-4 rounded-xl bg-surface-container-low">
                    <span class="font-label-sm text-on-surface-variant block mb-1">Pesanan Hari Ini</span>
                    <span class="font-headline-md text-on-surface font-bold">142</span>
                    <span class="font-label-sm text-primary-container flex items-center gap-1 mt-1">
                      <span class="material-symbols-outlined text-[14px]">trending_up</span> +28.4%
                    </span>
                  </div>
                  <div class="p-4 rounded-xl bg-surface-container-low">
                    <span class="font-label-sm text-on-surface-variant block mb-1">Efisiensi Sistem</span>
                    <span class="font-headline-md text-on-surface font-bold">99.8%</span>
                    <span class="font-label-sm text-on-surface-variant flex items-center gap-1 mt-1">
                      <span class="material-symbols-outlined text-[14px]">sync</span> Otomasi Aktif
                    </span>
                  </div>
                </div>
                <!-- Mini Chart Vector -->
                <div class="p-4 rounded-xl bg-surface-container-low">
                  <div class="flex justify-between items-center mb-2">
                    <span class="font-label-sm text-on-surface font-semibold">Trafik &amp; Konversi UMKM</span>
                    <span class="font-label-sm text-primary-container font-semibold">Bulan Ini</span>
                  </div>
                  <svg class="w-full h-24 text-primary-container" fill="none" viewbox="0 0 300 80"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 65 L40 50 L80 58 L120 30 L160 38 L200 15 L240 22 L280 5 L300 10" stroke="currentColor"
                      stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path>
                    <path d="M0 65 L40 50 L80 58 L120 30 L160 38 L200 15 L240 22 L280 5 L300 10 V80 H0 Z"
                      fill="currentColor" fill-opacity="0.12"></path>
                  </svg>
                </div>
              </div>
            </div>
            <!-- 4 Mini Floating Capability Chips -->
            <div class="grid grid-cols-2 gap-3 mt-4">
              <div class="flex items-center gap-3 p-3 bg-surface-container-lowest rounded-xl shadow-md">
                <div
                  class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary-container">
                  <span class="material-symbols-outlined text-[18px]">web</span>
                </div>
                <span class="font-label-sm text-on-surface font-semibold">Website</span>
              </div>
              <div class="flex items-center gap-3 p-3 bg-surface-container-lowest rounded-xl shadow-md">
                <div
                  class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary-container">
                  <span class="material-symbols-outlined text-[18px]">shopping_cart</span>
                </div>
                <span class="font-label-sm text-on-surface font-semibold">E-commerce</span>
              </div>
              <div class="flex items-center gap-3 p-3 bg-surface-container-lowest rounded-xl shadow-md">
                <div
                  class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary-container">
                  <span class="material-symbols-outlined text-[18px]">space_dashboard</span>
                </div>
                <span class="font-label-sm text-on-surface font-semibold">Dashboard</span>
              </div>
              <div class="flex items-center gap-3 p-3 bg-surface-container-lowest rounded-xl shadow-md">
                <div
                  class="w-8 h-8 rounded-lg bg-primary-fixed flex items-center justify-center text-primary-container">
                  <span class="material-symbols-outlined text-[18px]">neurology</span>
                </div>
                <span class="font-label-sm text-on-surface font-semibold">Automation</span>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ================= SECTION 2: OUR STORY ================= -->
      <section class="w-full bg-surface-container-lowest py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <!-- Left Column: Workspace / Project Mockup -->
          <div class="lg:col-span-6">
            <div class="bg-surface-container-low rounded-2xl p-6 shadow-sm">
              <!-- Code & Viewport Visual -->
              <div class="bg-surface-container-lowest rounded-xl p-5 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-3">
                  <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-primary-container"></span>
                    <span class="font-label-sm font-semibold text-on-surface">project-pipeline.config.js</span>
                  </div>
                  <span class="font-label-sm px-2 py-0.5 rounded bg-primary-fixed text-primary">v2.4 Ready</span>
                </div>
                <div
                  class="bg-[#1c1b1b] rounded-lg p-4 font-mono text-xs text-[#cfc5ba] leading-relaxed overflow-x-auto">
                  <p><span class="text-secondary-fixed">const</span> projectSetup = {</p>
                  <p class="pl-4">clientGoal: <span class="text-primary-container">"Digitalize UMKM Flow"</span>,</p>
                  <p class="pl-4">automation: <span class="text-secondary-fixed-dim">true</span>,</p>
                  <p class="pl-4">syncWhatsApp: <span class="text-secondary-fixed-dim">true</span>,</p>
                  <p class="pl-4">impactMetrics: <span class="text-primary-container">"10x Faster Invoicing"</span></p>
                  <p>};</p>
                </div>
                <div class="grid grid-cols-3 gap-3 pt-2">
                  <div class="p-3 bg-surface-container rounded-lg text-center">
                    <span class="material-symbols-outlined text-primary-container text-xl mb-1">devices</span>
                    <p class="font-label-sm text-on-surface font-semibold">Responsive</p>
                  </div>
                  <div class="p-3 bg-surface-container rounded-lg text-center">
                    <span class="material-symbols-outlined text-primary-container text-xl mb-1">api</span>
                    <p class="font-label-sm text-on-surface font-semibold">API Ready</p>
                  </div>
                  <div class="p-3 bg-surface-container rounded-lg text-center">
                    <span class="material-symbols-outlined text-primary-container text-xl mb-1">speed</span>
                    <p class="font-label-sm text-on-surface font-semibold">99+ PageSpeed</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Right Column: Story Text -->
          <div class="lg:col-span-6 flex flex-col items-start">
            <span
              class="inline-flex items-center px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm uppercase tracking-wider mb-4">
              CERITA KAMI
            </span>
            <h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight mb-6">
              Berawal dari Satu Tujuan: Membuat Teknologi Lebih Berguna untuk Bisnis
            </h2>
            <div class="space-y-4 font-body-md text-body-md text-on-surface-variant leading-relaxed mb-8">
              <p>
                Banyak bisnis memiliki proses yang sebenarnya dapat dibuat lebih sederhana dengan teknologi. Namun,
                solusi digital sering kali terasa terlalu kompleks atau tidak sesuai dengan kebutuhan bisnis.
              </p>
              <p>
                Kami hadir untuk membantu bisnis menemukan solusi digital yang tepat—bukan sekadar mengikuti tren
                teknologi.
              </p>
              <p>
                Mulai dari membangun website untuk meningkatkan kredibilitas hingga mengotomatisasi pekerjaan
                administratif, setiap solusi dirancang berdasarkan kebutuhan nyata bisnis.
              </p>
            </div>
            <div class="w-full bg-primary-fixed/40 p-5 rounded-r-xl shadow-sm">
              <p class="font-title-md text-title-md text-on-primary-fixed italic font-semibold">
                “Teknologi seharusnya mempermudah bisnis, bukan membuatnya semakin rumit.”
              </p>
            </div>
          </div>
        </div>
      </section>
      <!-- ================= SECTION 3: WHAT WE DO ================= -->
      <section class="w-full bg-surface-container-low py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-6">
          <div class="text-center max-w-2xl mx-auto mb-14">
            <span
              class="inline-flex items-center px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm uppercase tracking-wider mb-3">
              WHAT WE DO
            </span>
            <h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight mb-4">
              Solusi Digital dari Website hingga Automation
            </h2>
            <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Kami menggabungkan website development, system development, dan automation untuk membantu bisnis membangun
              ekosistem digital yang lebih terintegrasi.
            </p>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card 01 -->
            <div
              class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
              <div>
                <div
                  class="w-12 h-12 rounded-xl bg-primary-fixed text-primary-container flex items-center justify-center mb-6">
                  <span class="material-symbols-outlined text-2xl">desktop_windows</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-3">Website Development</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">
                  Website profesional untuk memperkenalkan bisnis, layanan, dan meningkatkan kepercayaan pelanggan.
                </p>
              </div>
              <div class="flex flex-wrap gap-2 pt-4">
                <span
                  class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-on-surface-variant">Company
                  Profile</span>
                <span
                  class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-on-surface-variant">Landing
                  Page</span>
                <span
                  class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-on-surface-variant">WordPress</span>
              </div>
            </div>
            <!-- Card 02 -->
            <div
              class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
              <div>
                <div
                  class="w-12 h-12 rounded-xl bg-primary-fixed text-primary-container flex items-center justify-center mb-6">
                  <span class="material-symbols-outlined text-2xl">shopping_bag</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-3">E-commerce</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">
                  Toko online yang memungkinkan bisnis mengelola produk, pesanan, pembayaran, dan pelanggan secara
                  ringkas.
                </p>
              </div>
              <div class="flex flex-wrap gap-2 pt-4">
                <span
                  class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-on-surface-variant">WooCommerce</span>
                <span
                  class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-on-surface-variant">Shopify</span>
                <span class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-on-surface-variant">Online
                  Store</span>
              </div>
            </div>
            <!-- Card 03 -->
            <div
              class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
              <div>
                <div
                  class="w-12 h-12 rounded-xl bg-primary-fixed text-primary-container flex items-center justify-center mb-6">
                  <span class="material-symbols-outlined text-2xl">analytics</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-3">Web Application</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">
                  Sistem berbasis web yang disesuaikan dengan alur operasional dan kebutuhan spesifik bisnis Anda.
                </p>
              </div>
              <div class="flex flex-wrap gap-2 pt-4">
                <span
                  class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-on-surface-variant">Dashboard</span>
                <span
                  class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-on-surface-variant">Inventory</span>
                <span
                  class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-on-surface-variant">Booking</span>
                <span
                  class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-on-surface-variant">CRM</span>
              </div>
            </div>
            <!-- Card 04 -->
            <div
              class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
              <div>
                <div
                  class="w-12 h-12 rounded-xl bg-primary-fixed text-primary-container flex items-center justify-center mb-6">
                  <span class="material-symbols-outlined text-2xl">hub</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-3">Business Automation</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-6">
                  Menghubungkan berbagai aplikasi dan mengotomatisasi pekerjaan manual yang berulang agar tim lebih
                  produktif.
                </p>
              </div>
              <div class="flex flex-wrap gap-2 pt-4">
                <span
                  class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-on-surface-variant">Workflow</span>
                <span
                  class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-on-surface-variant">API</span>
                <span
                  class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-on-surface-variant">WhatsApp</span>
                <span
                  class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-on-surface-variant">Reporting</span>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ================= SECTION 4: OUR MISSION ================= -->
      <section class="w-full bg-[#111111] py-space-3xl text-surface-container-lowest">
        <div class="max-w-[1200px] mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <!-- Left Column -->
          <div class="lg:col-span-7">
            <span
              class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container/20 text-primary-container font-label-sm uppercase tracking-wider mb-4">
              OUR MISSION
            </span>
            <h2 class="font-headline-xl text-headline-xl text-surface-container-lowest tracking-tight mb-6">
              Membuat Teknologi Lebih Mudah Diakses oleh Bisnis yang Sedang Bertumbuh
            </h2>
            <p class="font-body-lg text-body-lg text-surface-variant/90 leading-relaxed max-w-xl">
              Misi kami adalah membantu UMKM dan bisnis memanfaatkan teknologi untuk bekerja lebih efisien, memberikan
              pengalaman pelanggan yang lebih baik, dan membangun fondasi digital yang dapat berkembang bersama bisnis.
            </p>
          </div>
          <!-- Right Column: Big Typography -->
          <div
            class="lg:col-span-5 flex flex-col justify-center items-start lg:pl-12 lg:bg-gradient-to-r lg:from-surface-container/10 lg:to-transparent py-4">
            <span class="font-display text-5xl lg:text-6xl font-extrabold text-surface-container-lowest tracking-tight">
              Build.
            </span>
            <span class="font-display text-5xl lg:text-6xl font-extrabold text-primary-container tracking-tight my-2">
              Automate.
            </span>
            <span class="font-display text-5xl lg:text-6xl font-extrabold text-surface-container-lowest tracking-tight">
              Grow.
            </span>
          </div>
        </div>
      </section>
      <!-- ================= SECTION 5: OUR APPROACH ================= -->
      <section class="w-full bg-surface-container-lowest py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-6">
          <div class="text-center max-w-2xl mx-auto mb-16">
            <span
              class="inline-flex items-center px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm uppercase tracking-wider mb-3">
              OUR APPROACH
            </span>
            <h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight mb-4">
              Kami Mulai dari Masalah Bisnis, Bukan dari Teknologi
            </h2>
            <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Setiap project dimulai dengan memahami kebutuhan dan proses bisnis sebelum menentukan solusi teknologi.
            </p>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 relative">
            <!-- Step 01 -->
            <div class="bg-surface-container-low rounded-2xl p-6 shadow-sm flex flex-col justify-between">
              <div>
                <span class="font-display text-4xl font-extrabold text-primary-container block mb-3">01</span>
                <span class="font-label-sm text-primary uppercase font-bold tracking-wider block mb-1">Understand</span>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-3">Memahami Bisnis</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                  Kami mempelajari bagaimana bisnis dan proses operasional berjalan.
                </p>
              </div>
            </div>
            <!-- Step 02 -->
            <div class="bg-surface-container-low rounded-2xl p-6 shadow-sm flex flex-col justify-between">
              <div>
                <span class="font-display text-4xl font-extrabold text-primary-container block mb-3">02</span>
                <span class="font-label-sm text-primary uppercase font-bold tracking-wider block mb-1">Identify</span>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-3">Menemukan Masalah</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                  Menentukan proses yang lambat, manual, atau dapat ditingkatkan.
                </p>
              </div>
            </div>
            <!-- Step 03 -->
            <div class="bg-surface-container-low rounded-2xl p-6 shadow-sm flex flex-col justify-between">
              <div>
                <span class="font-display text-4xl font-extrabold text-primary-container block mb-3">03</span>
                <span class="font-label-sm text-primary uppercase font-bold tracking-wider block mb-1">Build</span>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-3">Membangun Solusi</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                  Memilih dan membangun teknologi yang sesuai dengan kebutuhan.
                </p>
              </div>
            </div>
            <!-- Step 04 -->
            <div class="bg-surface-container-low rounded-2xl p-6 shadow-sm flex flex-col justify-between">
              <div>
                <span class="font-display text-4xl font-extrabold text-primary-container block mb-3">04</span>
                <span class="font-label-sm text-primary uppercase font-bold tracking-wider block mb-1">Improve</span>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-3">Evaluasi &amp; Pengembangan</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                  Sistem dapat dikembangkan seiring pertumbuhan dan perubahan kebutuhan bisnis.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ================= SECTION 6: WHY CHOOSE US ================= -->
      <section class="w-full bg-[#FFF3E8] py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-6">
          <div class="max-w-2xl mb-12">
            <span
              class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container-lowest text-primary-container font-label-sm uppercase tracking-wider mb-3 shadow-sm">
              WHY US
            </span>
            <h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight mb-4">
              Bukan Sekadar Membuat Website
            </h2>
            <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Kami membantu bisnis membangun solusi digital yang benar-benar dapat digunakan dalam operasional
              sehari-hari.
            </p>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Benefit 1 -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm">
              <div
                class="w-10 h-10 rounded-xl bg-primary-fixed text-primary-container flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-xl">domain</span>
              </div>
              <h3 class="font-title-md text-title-md text-on-surface mb-2">Business-Oriented</h3>
              <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Kebutuhan bisnis menjadi dasar sebelum menentukan teknologi.
              </p>
            </div>
            <!-- Benefit 2 -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm">
              <div
                class="w-10 h-10 rounded-xl bg-primary-fixed text-primary-container flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-xl">tune</span>
              </div>
              <h3 class="font-title-md text-title-md text-on-surface mb-2">Custom Solution</h3>
              <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Solusi dapat disesuaikan dengan workflow dan kebutuhan bisnis.
              </p>
            </div>
            <!-- Benefit 3 -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm">
              <div
                class="w-10 h-10 rounded-xl bg-primary-fixed text-primary-container flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-xl">touch_app</span>
              </div>
              <h3 class="font-title-md text-title-md text-on-surface mb-2">Easy to Use</h3>
              <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Sistem dirancang agar mudah digunakan oleh owner maupun tim.
              </p>
            </div>
            <!-- Benefit 4 -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm">
              <div
                class="w-10 h-10 rounded-xl bg-primary-fixed text-primary-container flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-xl">sync_alt</span>
              </div>
              <h3 class="font-title-md text-title-md text-on-surface mb-2">Integration Ready</h3>
              <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Website dan sistem dapat dihubungkan dengan berbagai aplikasi bisnis.
              </p>
            </div>
            <!-- Benefit 5 -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm">
              <div
                class="w-10 h-10 rounded-xl bg-primary-fixed text-primary-container flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-xl">trending_up</span>
              </div>
              <h3 class="font-title-md text-title-md text-on-surface mb-2">Scalable</h3>
              <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Solusi dapat dikembangkan ketika kebutuhan bisnis bertambah.
              </p>
            </div>
            <!-- Benefit 6 -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm">
              <div
                class="w-10 h-10 rounded-xl bg-primary-fixed text-primary-container flex items-center justify-center mb-4">
                <span class="material-symbols-outlined text-xl">support_agent</span>
              </div>
              <h3 class="font-title-md text-title-md text-on-surface mb-2">Long-Term Support</h3>
              <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Tersedia maintenance dan pengembangan setelah project selesai.
              </p>
            </div>
          </div>
        </div>
      </section>
      <!-- ================= SECTION 7: TECHNOLOGY ================= -->
      <section class="w-full bg-surface-container-lowest py-20">
        <div class="max-w-[1200px] mx-auto px-6">
          <div class="text-center max-w-2xl mx-auto mb-12">
            <span
              class="inline-flex items-center px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm uppercase tracking-wider mb-3">
              OUR TOOLS
            </span>
            <h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight mb-4">
              Teknologi yang Membantu Kami Membangun Solusi
            </h2>
            <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Kami tidak terikat pada satu teknologi. Tools dipilih berdasarkan kebutuhan dan tujuan project.
            </p>
          </div>
          <div class="flex flex-wrap items-center justify-center gap-3 max-w-4xl mx-auto">
            <div
              class="px-5 py-2.5 rounded-xl bg-surface-container-low font-label-md text-on-surface font-semibold flex items-center gap-2 shadow-sm">
              <span class="w-2 h-2 rounded-full bg-primary-container"></span>
              WordPress
            </div>
            <div
              class="px-5 py-2.5 rounded-xl bg-surface-container-low font-label-md text-on-surface font-semibold flex items-center gap-2 shadow-sm">
              <span class="w-2 h-2 rounded-full bg-primary-container"></span>
              WooCommerce
            </div>
            <div
              class="px-5 py-2.5 rounded-xl bg-surface-container-low font-label-md text-on-surface font-semibold flex items-center gap-2 shadow-sm">
              <span class="w-2 h-2 rounded-full bg-primary-container"></span>
              Shopify
            </div>
            <div
              class="px-5 py-2.5 rounded-xl bg-surface-container-low font-label-md text-on-surface font-semibold flex items-center gap-2 shadow-sm">
              <span class="w-2 h-2 rounded-full bg-primary-container"></span>
              Laravel
            </div>
            <div
              class="px-5 py-2.5 rounded-xl bg-surface-container-low font-label-md text-on-surface font-semibold flex items-center gap-2 shadow-sm">
              <span class="w-2 h-2 rounded-full bg-primary-container"></span>
              PHP
            </div>
            <div
              class="px-5 py-2.5 rounded-xl bg-surface-container-low font-label-md text-on-surface font-semibold flex items-center gap-2 shadow-sm">
              <span class="w-2 h-2 rounded-full bg-primary-container"></span>
              MySQL
            </div>
            <div
              class="px-5 py-2.5 rounded-xl bg-surface-container-low font-label-md text-on-surface font-semibold flex items-center gap-2 shadow-sm">
              <span class="w-2 h-2 rounded-full bg-primary-container"></span>
              JavaScript
            </div>
            <div
              class="px-5 py-2.5 rounded-xl bg-surface-container-low font-label-md text-on-surface font-semibold flex items-center gap-2 shadow-sm">
              <span class="w-2 h-2 rounded-full bg-primary-container"></span>
              n8n
            </div>
            <div
              class="px-5 py-2.5 rounded-xl bg-surface-container-low font-label-md text-on-surface font-semibold flex items-center gap-2 shadow-sm">
              <span class="w-2 h-2 rounded-full bg-primary-container"></span>
              Zapier
            </div>
            <div
              class="px-5 py-2.5 rounded-xl bg-surface-container-low font-label-md text-on-surface font-semibold flex items-center gap-2 shadow-sm">
              <span class="w-2 h-2 rounded-full bg-primary-container"></span>
              REST API
            </div>
          </div>
        </div>
      </section>
      <!-- ================= SECTION 8: WHO WE HELP ================= -->
      <section class="w-full bg-surface-container-low py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-6">
          <div class="text-center max-w-2xl mx-auto mb-14">
            <span
              class="inline-flex items-center px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm uppercase tracking-wider mb-3">
              WHO WE HELP
            </span>
            <h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight mb-4">
              Membantu Berbagai Jenis Bisnis Bertumbuh Secara Digital
            </h2>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- 01 -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm flex items-start gap-4">
              <div
                class="w-12 h-12 rounded-xl bg-primary-fixed text-primary-container flex-shrink-0 flex items-center justify-center">
                <span class="material-symbols-outlined text-2xl">storefront</span>
              </div>
              <div>
                <span class="font-label-sm text-primary-container font-bold block mb-1">01</span>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-1">UMKM &amp; Local Business</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant font-medium">Website • Leads • Automation
                </p>
              </div>
            </div>
            <!-- 02 -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm flex items-start gap-4">
              <div
                class="w-12 h-12 rounded-xl bg-primary-fixed text-primary-container flex-shrink-0 flex items-center justify-center">
                <span class="material-symbols-outlined text-2xl">shopping_cart</span>
              </div>
              <div>
                <span class="font-label-sm text-primary-container font-bold block mb-1">02</span>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-1">Retail &amp; E-commerce</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant font-medium">Online Store • Inventory •
                  Order</p>
              </div>
            </div>
            <!-- 03 -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm flex items-start gap-4">
              <div
                class="w-12 h-12 rounded-xl bg-primary-fixed text-primary-container flex-shrink-0 flex items-center justify-center">
                <span class="material-symbols-outlined text-2xl">medical_services</span>
              </div>
              <div>
                <span class="font-label-sm text-primary-container font-bold block mb-1">03</span>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-1">Clinic &amp; Healthcare</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant font-medium">Website • Booking • Reminder
                </p>
              </div>
            </div>
            <!-- 04 -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm flex items-start gap-4">
              <div
                class="w-12 h-12 rounded-xl bg-primary-fixed text-primary-container flex-shrink-0 flex items-center justify-center">
                <span class="material-symbols-outlined text-2xl">local_shipping</span>
              </div>
              <div>
                <span class="font-label-sm text-primary-container font-bold block mb-1">04</span>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-1">Distributor</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant font-medium">Order • Inventory • Supplier
                </p>
              </div>
            </div>
            <!-- 05 -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm flex items-start gap-4">
              <div
                class="w-12 h-12 rounded-xl bg-primary-fixed text-primary-container flex-shrink-0 flex items-center justify-center">
                <span class="material-symbols-outlined text-2xl">work</span>
              </div>
              <div>
                <span class="font-label-sm text-primary-container font-bold block mb-1">05</span>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-1">Professional Services</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant font-medium">Website • CRM • Lead Management
                </p>
              </div>
            </div>
            <!-- 06 -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm flex items-start gap-4">
              <div
                class="w-12 h-12 rounded-xl bg-primary-fixed text-primary-container flex-shrink-0 flex items-center justify-center">
                <span class="material-symbols-outlined text-2xl">home_repair_service</span>
              </div>
              <div>
                <span class="font-label-sm text-primary-container font-bold block mb-1">06</span>
                <h3 class="font-headline-sm text-headline-sm text-on-surface mb-1">Homecare &amp; Service Business</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant font-medium">Booking • Customer • Scheduling
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- ================= SECTION 9: OUR VALUES ================= -->
      <section class="w-full bg-surface-container-lowest py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-6">
          <div class="text-center max-w-2xl mx-auto mb-14">
            <span
              class="inline-flex items-center px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm uppercase tracking-wider mb-3">
              OUR VALUES
            </span>
            <h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">
              Prinsip dalam Setiap Project
            </h2>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- 01 Simple -->
            <div class="bg-surface-container-low rounded-2xl p-6 shadow-sm">
              <span class="font-display text-4xl font-extrabold text-primary-container block mb-4">01</span>
              <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Simple</h3>
              <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Solusi tidak perlu rumit untuk memberikan dampak nyata bagi bisnis Anda.
              </p>
            </div>
            <!-- 02 Useful -->
            <div class="bg-surface-container-low rounded-2xl p-6 shadow-sm">
              <span class="font-display text-4xl font-extrabold text-primary-container block mb-4">02</span>
              <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Useful</h3>
              <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Setiap fitur harus memiliki fungsi dan tujuan yang jelas tanpa pemborosan.
              </p>
            </div>
            <!-- 03 Transparent -->
            <div class="bg-surface-container-low rounded-2xl p-6 shadow-sm">
              <span class="font-display text-4xl font-extrabold text-primary-container block mb-4">03</span>
              <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Transparent</h3>
              <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Scope, proses, dan progress project dikomunikasikan secara terbuka.
              </p>
            </div>
            <!-- 04 Continuous Improvement -->
            <div class="bg-surface-container-low rounded-2xl p-6 shadow-sm">
              <span class="font-display text-4xl font-extrabold text-primary-container block mb-4">04</span>
              <h3 class="font-headline-sm text-headline-sm text-on-surface mb-2">Continuous Improvement</h3>
              <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Sistem digital dapat terus dikembangkan mengikuti kebutuhan bisnis yang tumbuh.
              </p>
            </div>
          </div>
        </div>
      </section>
      <!-- ================= SECTION 10: BEHIND THE WORK ================= -->
      <section class="w-full bg-surface py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <!-- Left: Portrait Photo Container -->
          <div class="lg:col-span-5 relative">
            <div class="rounded-2xl overflow-hidden shadow-lg bg-surface-container-lowest relative">
              <img alt="Niar - Founder &amp; Lead Developer Nusantara Digital Agency"
                class="w-full h-auto object-cover aspect-square"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuC2_Mc7J6q6dmn8aF5Rn87P1HGs_mq-fOzIYa9ohc-KOmiQ5GaxBg98Uiq6NU87zgxFcUhpIMPSID2hpfcMuiIHDh7ZMaUD9QmurhDhVLHcgf4W-VmWpBPm_tro4rDoGISQdGS34SwmZzkiqYZmv4wj73TzAsS_uLqcBgrFdOX0hWBpJ7Jyo_n5fwuhP5qYQTt3AEm4WCZPO75l9YcdvyrMXHe7Qvxt-ARffuMVgJH7GyQJztvL18p2uw" />
              <div
                class="absolute bottom-4 left-4 right-4 bg-surface-container-lowest/90 backdrop-blur-md px-4 py-2.5 rounded-xl shadow-sm flex items-center justify-between">
                <span class="font-label-md text-on-surface font-semibold">Niar</span>
                <span class="font-label-sm px-2.5 py-0.5 rounded-full bg-primary-fixed text-primary font-bold">
                  Founder &amp; Lead Developer
                </span>
              </div>
            </div>
          </div>
          <!-- Right: Biography & Expertise -->
          <div class="lg:col-span-7 flex flex-col items-start">
            <span
              class="inline-flex items-center px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-sm uppercase tracking-wider mb-4">
              BEHIND THE WORK
            </span>
            <h2 class="font-headline-xl text-headline-xl text-on-surface tracking-tight mb-4">
              Orang di Balik Solusi Digital Kami
            </h2>
            <div class="mb-4">
              <span class="font-headline-md text-headline-md text-on-surface font-bold">Niar</span>
              <span class="font-body-md text-body-md text-primary-container block font-medium">Web Developer &amp;
                Automation Specialist</span>
            </div>
            <p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed mb-6">
              Berfokus pada pengembangan website dan automation untuk membantu bisnis membangun sistem digital yang
              lebih efektif, terstruktur, dan mudah digunakan.
            </p>
            <!-- Expertise Pill Tags -->
            <div class="flex flex-wrap gap-2.5 mb-8">
              <span class="px-3 py-1.5 rounded-lg bg-surface-container-high font-label-sm text-on-surface">Website
                Development</span>
              <span
                class="px-3 py-1.5 rounded-lg bg-surface-container-high font-label-sm text-on-surface">E-commerce</span>
              <span class="px-3 py-1.5 rounded-lg bg-surface-container-high font-label-sm text-on-surface">Web
                Application</span>
              <span class="px-3 py-1.5 rounded-lg bg-surface-container-high font-label-sm text-on-surface">Business
                Automation</span>
              <span class="px-3 py-1.5 rounded-lg bg-surface-container-high font-label-sm text-on-surface">System
                Integration</span>
            </div>
            <!-- CTA Link -->
            <a class="font-label-md text-label-md text-primary-container font-bold inline-flex items-center gap-2 hover:gap-3 transition-all"
              data-path="konsultasi" href="#">
              Diskusikan Project <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
          </div>
        </div>
      </section>
      <!-- ================= SECTION 11: FINAL CTA ================= -->
      <section class="w-full bg-primary-container py-20 text-center">
        <div class="max-w-[1200px] mx-auto px-6 flex flex-col items-center">
          <h2
            class="font-display text-4xl lg:text-5xl font-extrabold text-[#111111] tracking-tight leading-tight max-w-3xl">
            Punya Ide atau Masalah Bisnis yang Ingin Diselesaikan?
          </h2>
          <p
            class="font-body-lg text-body-lg text-on-surface/90 max-w-2xl mx-auto mt-4 mb-10 font-medium leading-relaxed">
            Ceritakan kebutuhan bisnis Anda. Kami akan membantu menentukan solusi yang tepat—mulai dari website,
            e-commerce, web application, hingga automation.
          </p>
          <div class="flex flex-wrap items-center justify-center gap-4">
            <a class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-[#111111] hover:bg-black text-surface-container-lowest font-label-md text-label-md shadow-md transition-all"
              data-path="konsultasi" href="#">
              Konsultasi Gratis
            </a>
            <a class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-surface-container-lowest/90 hover:bg-surface-container-lowest text-[#111111] font-label-md text-label-md shadow-md transition-all"
              data-path="portfolio" href="#">
              Lihat Portfolio
            </a>
          </div>
        </div>
      </section>
    </div>
@endsection