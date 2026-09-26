@extends('layouts.app')

@section('content')
 <!-- HERO SECTION -->
      <section class="relative w-full bg-surface-container-lowest overflow-hidden py-space-3xl">
        <div
          class="absolute -top-32 -right-32 w-96 h-96 bg-primary-container/10 rounded-full blur-3xl pointer-events-none">
        </div>
        <div
          class="absolute bottom-0 left-10 w-72 h-72 bg-secondary-container/5 rounded-full blur-2xl pointer-events-none">
        </div>
        <div class="max-w-[1200px] mx-auto px-gutter relative z-10">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
            <!-- Left Column -->
            <div class="lg:col-span-6 flex flex-col items-start gap-space-md">
              <div
                class="inline-flex items-center gap-space-xs px-space-md py-1 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm tracking-wide uppercase">
                <span class="w-2 h-2 rounded-full bg-primary-container animate-pulse"></span>
                Digital Solutions for Business
              </div>
              <h1
                class="font-display text-headline-xl lg:text-display text-on-surface font-extrabold tracking-tight leading-tight">
                Website, Sistem &amp; Automation untuk Bisnis yang <span
                  class="text-primary-container decoration-primary-fixed-dim underline underline-offset-8">Lebih
                  Efisien</span>
              </h1>
              <p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl">
                Kami membantu UMKM dan bisnis modern membangun toko online mandiri, company profile kredibel, POS kasir,
                sistem klinik, automasi alur kerja, hingga AI chatbot terpadu.
              </p>
              <div class="flex flex-wrap items-center gap-space-md pt-space-xs w-full sm:w-auto">
                <a class="inline-flex items-center justify-center gap-space-sm bg-primary-container hover:bg-secondary text-on-primary font-label-md text-label-md px-space-xl py-3.5 rounded-lg shadow-lg shadow-primary-container/20 transition-all duration-200"
                  href="https://wa.me/62812000000" target="_blank">
                  <span class="material-symbols-outlined text-[20px]">chat</span>
                  Konsultasi Gratis
                </a>
                <a class="inline-flex items-center justify-center gap-space-sm bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md px-space-lg py-3.5 rounded-lg transition-colors"
                  href="#solusi">
                  <span class="material-symbols-outlined text-[20px]">explore</span>
                  Lihat Solusi
                </a>
              </div>
              <div
                class="flex flex-wrap items-center gap-space-xs pt-space-sm text-on-surface-variant font-label-sm text-label-sm">
                <span class="px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant">Toko
                  Online</span>
                <span class="text-outline-variant">•</span>
                <span class="px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant">POS
                  System</span>
                <span class="text-outline-variant">•</span>
                <span class="px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant">Company
                  Profile</span>
                <span class="text-outline-variant">•</span>
                <span
                  class="px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant">Automation</span>
                <span class="text-outline-variant">•</span>
                <span class="px-space-sm py-1 rounded-full bg-surface-container text-on-surface-variant">AI
                  Chatbot</span>
              </div>
            </div>
            <!-- Right Column Mockup -->
            <div class="lg:col-span-6 relative">
              <!-- Main SaaS Card -->
              <div
                class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-xl shadow-on-surface/5 relative z-10">
                <div class="flex items-center justify-between pb-space-md mb-space-md">
                  <div class="flex items-center gap-space-sm">
                    <div
                      class="w-10 h-10 rounded-lg bg-primary-fixed flex items-center justify-center text-primary-container">
                      <span class="material-symbols-outlined text-[22px]">point_of_sale</span>
                    </div>
                    <div>
                      <h4 class="font-headline-sm text-headline-sm text-on-surface">Terminal Kasir #01</h4>
                      <p class="font-body-sm text-body-sm text-on-surface-variant">Cabang Utama • Online Real-time</p>
                    </div>
                  </div>
                  <span
                    class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-surface-container text-primary font-label-sm text-label-sm font-semibold">
                    <span class="w-2 h-2 rounded-full bg-primary-container"></span> Aktif
                  </span>
                </div>
                <!-- Stats Bar -->
                <div class="grid grid-cols-2 gap-space-sm mb-space-md">
                  <div class="p-space-md rounded-xl bg-surface-container-low">
                    <span class="font-label-sm text-label-sm text-on-surface-variant block mb-1">Total Omzet Hari
                      Ini</span>
                    <span class="font-headline-md text-headline-md text-on-surface font-bold">Rp8.450.000</span>
                    <span class="font-label-sm text-label-sm text-primary flex items-center gap-1 mt-1 font-semibold">
                      <span class="material-symbols-outlined text-[16px]">trending_up</span> +14.2% vs kemarin
                    </span>
                  </div>
                  <div class="p-space-md rounded-xl bg-surface-container-low">
                    <span class="font-label-sm text-label-sm text-on-surface-variant block mb-1">Transaksi
                      Berhasil</span>
                    <span class="font-headline-md text-headline-md text-on-surface font-bold">124 Order</span>
                    <span class="font-label-sm text-label-sm text-on-surface-variant block mt-1">QRIS &amp; Virtual
                      Account</span>
                  </div>
                </div>
                <!-- Simulated POS Bar Chart -->
                <div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm mb-space-md">
                  <div
                    class="flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm mb-space-sm">
                    <span>Aktivitas Jam Sibuk (09:00 - 18:00)</span>
                    <span class="text-primary-container font-semibold">Puncak 13:00</span>
                  </div>
                  <div class="h-20 flex items-end justify-between gap-1.5 pt-2">
                    <div class="w-full bg-surface-container-high rounded-t h-8"></div>
                    <div class="w-full bg-surface-container-high rounded-t h-12"></div>
                    <div class="w-full bg-primary-fixed rounded-t h-14"></div>
                    <div class="w-full bg-primary-container rounded-t h-20"></div>
                    <div class="w-full bg-primary-container rounded-t h-16"></div>
                    <div class="w-full bg-secondary-container rounded-t h-12"></div>
                    <div class="w-full bg-surface-container-high rounded-t h-9"></div>
                  </div>
                </div>
                <!-- Live Transaction Snippet -->
                <div class="flex items-center justify-between p-space-sm rounded-lg bg-surface-container-low">
                  <div class="flex items-center gap-space-sm">
                    <span class="material-symbols-outlined text-primary-container text-[20px]">qr_code_scanner</span>
                    <div>
                      <span class="font-label-md text-label-md text-on-surface block leading-tight">Order #ND-9842
                        Selesai</span>
                      <span class="font-body-sm text-body-sm text-on-surface-variant">Batik Tulis Prabuseno (L) •
                        Rp345.000</span>
                    </div>
                  </div>
                  <span
                    class="px-space-sm py-1 rounded bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm">QRIS
                    Valid</span>
                </div>
              </div>
              <!-- Floating Badge 1: WhatsApp Chatbot -->
              <div
                class="absolute -top-6 -right-4 md:-right-6 bg-surface-container-lowest p-space-md rounded-xl shadow-lg max-w-xs z-20 hidden sm:flex items-start gap-space-sm animate-bounce"
                style="animation-duration: 4s;">
                <div class="w-8 h-8 rounded-full bg-[#25D366]/20 flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-[#128C7E] text-[18px]">smart_toy</span>
                </div>
                <div>
                  <p class="font-label-sm text-label-sm text-on-surface font-semibold">AI CS WhatsApp Aktif</p>
                  <p class="font-body-sm text-body-sm text-on-surface-variant leading-snug">"Halo Kak! Stok Kemeja Batik
                    L ready 12 pcs, mau langsung dibuatkan invoice?"</p>
                </div>
              </div>
              <!-- Floating Badge 2: Clinic Appointment -->
              <div
                class="absolute -bottom-6 -left-4 md:-left-6 bg-surface-container-lowest p-space-md rounded-xl shadow-lg z-20 hidden sm:flex items-center gap-space-sm">
                <div
                  class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary shrink-0">
                  <span class="material-symbols-outlined text-[18px]">event_available</span>
                </div>
                <div>
                  <p class="font-label-sm text-label-sm text-on-surface font-semibold">Janji Temu Klinik Terkonfirmasi
                  </p>
                  <p class="font-body-sm text-body-sm text-on-surface-variant">dr. Siti Rahma, Sp.KK • Jam 15:30 WIB</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- QUICK NAVIGATION (6 Core Solutions) -->
      <section class="w-full py-space-3xl bg-surface-container-low" id="solusi">
        <div class="max-w-[1200px] mx-auto px-gutter">
          <div class="text-center max-w-2xl mx-auto mb-space-2xl">
            <span
              class="font-label-sm text-label-sm tracking-widest uppercase font-bold text-primary-container block mb-space-xs">Quick
              Exploration</span>
            <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">6 Solusi Digital
              Terintegrasi untuk Percepatan Bisnis</h2>
            <p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">Fondasi teknologi siap pakai yang
              dirancang khusus menjawab dinamika pasar retail, klinik kesehatan, dan operasional UMKM.</p>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
            <!-- Card 1 -->
            <a class="group bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between"
              href="#toko-online">
              <div>
                <div
                  class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary-container mb-space-lg group-hover:scale-110 transition-transform">
                  <span class="material-symbols-outlined text-[28px]">shopping_bag</span>
                </div>
                <span class="font-label-sm text-label-sm text-primary font-bold block mb-1">01. E-COMMERCE</span>
                <h3
                  class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs group-hover:text-primary-container transition-colors">
                  Toko Online Mandiri</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Jual produk mandiri tanpa potongan komisi,
                  terima QRIS &amp; kelola stok multi-variasi otomatis.</p>
              </div>
              <div
                class="pt-space-lg flex items-center gap-space-xs text-primary font-label-md text-label-md font-semibold">
                Pelajari Detail <span
                  class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
              </div>
            </a>
            <!-- Card 2 -->
            <a class="group bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between"
              href="#company-profile">
              <div>
                <div
                  class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary-container mb-space-lg group-hover:scale-110 transition-transform">
                  <span class="material-symbols-outlined text-[28px]">domain</span>
                </div>
                <span class="font-label-sm text-label-sm text-primary font-bold block mb-1">02. BRANDING</span>
                <h3
                  class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs group-hover:text-primary-container transition-colors">
                  Company Profile</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Tingkatkan kredibilitas &amp; reputasi
                  brand profesional di Google dengan loading secepat kilat.</p>
              </div>
              <div
                class="pt-space-lg flex items-center gap-space-xs text-primary font-label-md text-label-md font-semibold">
                Pelajari Detail <span
                  class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
              </div>
            </a>
            <!-- Card 3 -->
            <a class="group bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between"
              href="#pos-system">
              <div>
                <div
                  class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary-container mb-space-lg group-hover:scale-110 transition-transform">
                  <span class="material-symbols-outlined text-[28px]">desktop_windows</span>
                </div>
                <span class="font-label-sm text-label-sm text-primary font-bold block mb-1">03. RETAIL SYSTEM</span>
                <h3
                  class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs group-hover:text-primary-container transition-colors">
                  POS &amp; Kasir Bisnis</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Kasir modern, catat transaksi barcode,
                  cetak thermal, dan pembukuan rapi bebas selisih kas.</p>
              </div>
              <div
                class="pt-space-lg flex items-center gap-space-xs text-primary font-label-md text-label-md font-semibold">
                Pelajari Detail <span
                  class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
              </div>
            </a>
            <!-- Card 4 -->
            <a class="group bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between"
              href="#klinik">
              <div>
                <div
                  class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary-container mb-space-lg group-hover:scale-110 transition-transform">
                  <span class="material-symbols-outlined text-[28px]">medical_services</span>
                </div>
                <span class="font-label-sm text-label-sm text-primary font-bold block mb-1">04. HEALTHCARE</span>
                <h3
                  class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs group-hover:text-primary-container transition-colors">
                  Website Klinik &amp; Medis</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Sistem booking jadwal dokter online, tarif
                  transparan, dan reminder WhatsApp otomatis.</p>
              </div>
              <div
                class="pt-space-lg flex items-center gap-space-xs text-primary font-label-md text-label-md font-semibold">
                Pelajari Detail <span
                  class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
              </div>
            </a>
            <!-- Card 5 -->
            <a class="group bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between"
              href="#automation">
              <div>
                <div
                  class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary-container mb-space-lg group-hover:scale-110 transition-transform">
                  <span class="material-symbols-outlined text-[28px]">bolt</span>
                </div>
                <span class="font-label-sm text-label-sm text-primary font-bold block mb-1">05. WORKFLOW</span>
                <h3
                  class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs group-hover:text-primary-container transition-colors">
                  Business Automation</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Otomasi faktur penjualan, pembuatan invoice
                  PDF seketika &amp; sinkronisasi data antar spreadsheet.</p>
              </div>
              <div
                class="pt-space-lg flex items-center gap-space-xs text-primary font-label-md text-label-md font-semibold">
                Pelajari Detail <span
                  class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
              </div>
            </a>
            <!-- Card 6 -->
            <a class="group bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between"
              href="#chatbot">
              <div>
                <div
                  class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary-container mb-space-lg group-hover:scale-110 transition-transform">
                  <span class="material-symbols-outlined text-[28px]">smart_toy</span>
                </div>
                <span class="font-label-sm text-label-sm text-primary font-bold block mb-1">06. ARTIFICIAL
                  INTELLIGENCE</span>
                <h3
                  class="font-headline-sm text-headline-sm text-on-surface font-bold mb-space-xs group-hover:text-primary-container transition-colors">
                  AI Chatbot CS 24/7</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Customer service pintar WhatsApp &amp; Web
                  yang menjawab pertanyaan produk dan closing otomatis.</p>
              </div>
              <div
                class="pt-space-lg flex items-center gap-space-xs text-primary font-label-md text-label-md font-semibold">
                Pelajari Detail <span
                  class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
              </div>
            </a>
          </div>
          <!-- Custom Notice Pill -->
          <div
            class="mt-space-2xl p-space-md rounded-2xl bg-surface-container flex flex-col sm:flex-row items-center justify-between gap-space-md">
            <div class="flex items-center gap-space-md">
              <div
                class="w-10 h-10 rounded-full bg-primary-container text-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[20px]">architecture</span>
              </div>
              <p class="font-body-sm text-body-sm text-on-surface">
                <strong>Membutuhkan alur bisnis khusus?</strong> Kami membangun Custom Web Application yang 100%
                dirancang spesifik mengikuti SOP dan alur kerja unik Anda.
              </p>
            </div>
            <a class="inline-flex items-center gap-space-xs font-label-md text-label-md text-primary font-bold whitespace-nowrap hover:text-secondary"
              href="https://wa.me/62812000000">
              Konsultasi Custom System →
            </a>
          </div>
        </div>
      </section>

    <!-- SERVICE 05: BUSINESS AUTOMATION & WORKFLOW -->
      <section class="w-full py-space-3xl bg-white" id="automation">
        <div class="max-w-[1200px] mx-auto px-gutter">
          <div class="text-center max-w-2xl mx-auto mb-space-2xl">
            <span
              class="font-label-sm text-label-sm tracking-widest uppercase font-bold text-primary-container block mb-space-xs">05
              • Business Automation</span>
            <h2 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">Kurangi Pekerjaan
              Manual dengan Business Automation</h2>
            <p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">
              Hubungkan sistem kasir, toko online, database gudang, dan customer service untuk memproses ribuan data
              tanpa keterlibatan manual yang berisiko human error.
            </p>
          </div>
          <!-- Diagram Flow Card -->
          <div class="bg-surface-container-lowest p-space-xl rounded-2xl shadow-sm mb-space-2xl">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-space-md relative">
              <!-- Step 1 -->
              <div class="flex flex-col items-center text-center p-space-md rounded-xl bg-surface-container-low">
                <div
                  class="w-12 h-12 rounded-full bg-primary-fixed text-primary-container flex items-center justify-center mb-space-sm font-bold">
                  1
                </div>
                <h5 class="font-title-md text-title-md text-on-surface font-bold mb-1">Pesanan Masuk</h5>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Dari Website, WhatsApp atau Kasir POS
                  gerai.</p>
              </div>
              <!-- Step 2 -->
              <div class="flex flex-col items-center text-center p-space-md rounded-xl bg-surface-container-low">
                <div
                  class="w-12 h-12 rounded-full bg-primary-fixed text-primary-container flex items-center justify-center mb-space-sm font-bold">
                  2
                </div>
                <h5 class="font-title-md text-title-md text-on-surface font-bold mb-1">Cek Pembayaran</h5>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Mutasi otomatis bank / QRIS memverifikasi
                  dana seketika.</p>
              </div>
              <!-- Step 3 -->
              <div class="flex flex-col items-center text-center p-space-md rounded-xl bg-surface-container-low">
                <div
                  class="w-12 h-12 rounded-full bg-primary-fixed text-primary-container flex items-center justify-center mb-space-sm font-bold">
                  3
                </div>
                <h5 class="font-title-md text-title-md text-on-surface font-bold mb-1">Sinkronisasi Gudang</h5>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Stok terpotong otomatis dan label
                  pengiriman tercetak.</p>
              </div>
              <!-- Step 4 -->
              <div class="flex flex-col items-center text-center p-space-md rounded-xl bg-surface-container-low">
                <div
                  class="w-12 h-12 rounded-full bg-primary-container text-on-primary flex items-center justify-center mb-space-sm font-bold">
                  4
                </div>
                <h5 class="font-title-md text-title-md text-on-surface font-bold mb-1">Kirim Resi &amp; Invoice</h5>
                <p class="font-body-sm text-body-sm text-on-surface-variant">WhatsApp otomatis mengirim PDF invoice dan
                  nomor pelacakan kurir.</p>
              </div>
            </div>
            <div class="mt-space-xl text-center">
              <a class="inline-flex items-center gap-space-sm bg-primary-container hover:bg-secondary text-on-primary font-label-md text-label-md px-space-xl py-3 rounded-lg shadow-sm transition-all"
                href="https://wa.me/62812000000">
                Otomatiskan Bisnis Anda Sekarang <span
                  class="material-symbols-outlined text-[18px]">arrow_forward</span>
              </a>
            </div>
          </div>
        </div>
      </section>
      <!-- SERVICE 06: AI CHATBOT CS 24/7 -->
      <section class="w-full py-space-3xl bg-surface-container-lowest" id="chatbot">
        <div class="max-w-[1200px] mx-auto px-gutter">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
            <!-- Left Visual: Chat Simulation -->
            <div class="lg:col-span-6 bg-surface-container-low p-space-lg rounded-2xl shadow-sm">
              <div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm">
                <!-- WA Header -->
                <div class="bg-[#075E54] text-white p-space-sm flex items-center justify-between">
                  <div class="flex items-center gap-space-sm">
                    <div class="w-9 h-9 rounded-full bg-white/20 flex items-center justify-center font-bold">
                      <span class="material-symbols-outlined text-[20px]">smart_toy</span>
                    </div>
                    <div>
                      <h5 class="font-label-md text-label-md font-bold leading-tight">Asisten AI Nusantara</h5>
                      <p class="text-[11px] text-white/80">Online 24 Jam • Respon Instan</p>
                    </div>
                  </div>
                  <span class="material-symbols-outlined text-white/80 text-[20px]">more_vert</span>
                </div>
                <!-- Chat Body -->
                <div class="p-space-md space-y-space-sm bg-[#EFE7DD] text-on-surface font-body-sm text-body-sm">
                  <!-- Customer -->
                  <div class="flex justify-end">
                    <div class="bg-[#E7FFDB] p-space-sm rounded-lg max-w-xs shadow-sm">
                      <p>Malam min, mau tanya kemeja batik warna biru navynya masih ada ukuran XL?</p>
                      <span class="text-[10px] text-on-surface-variant float-right mt-1">21:14</span>
                    </div>
                  </div>
                  <!-- AI Response -->
                  <div class="flex justify-start">
                    <div class="bg-surface-container-lowest p-space-sm rounded-lg max-w-sm shadow-sm">
                      <p>Halo Kak! Batik Parang Navy ukuran <strong>XL masih ready 4 pcs</strong> di gudang kami.</p>
                      <p class="mt-1">Harga promo hari ini Rp185.000 (diskon 15%). Apakah ingin kami kirimkan link
                        checkout QRIS langsung?</p>
                      <span class="text-[10px] text-on-surface-variant float-right mt-1">21:14 • Dijawab oleh AI</span>
                    </div>
                  </div>
                  <!-- Customer -->
                  <div class="flex justify-end">
                    <div class="bg-[#E7FFDB] p-space-sm rounded-lg max-w-xs shadow-sm">
                      <p>Mau dong min, langsung bayar sekarang ya.</p>
                      <span class="text-[10px] text-on-surface-variant float-right mt-1">21:15</span>
                    </div>
                  </div>
                  <!-- AI Invoice -->
                  <div class="flex justify-start">
                    <div class="bg-surface-container-lowest p-space-sm rounded-lg max-w-sm shadow-sm">
                      <p class="font-semibold text-primary">Pesanan #BTK-109 Siap!</p>
                      <p class="mt-1 text-xs">Silakan scan kode QRIS berikut atau klik tautan pembayaran aman
                        terverifikasi.</p>
                      <div class="mt-2 p-2 rounded bg-surface-container flex items-center justify-between">
                        <span class="font-bold">Total: Rp185.000</span>
                        <span class="text-xs bg-primary-container text-white px-2 py-1 rounded">Bayar QRIS</span>
                      </div>
                      <span class="text-[10px] text-on-surface-variant float-right mt-1">21:15</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Right Content -->
            <div class="lg:col-span-6 flex flex-col gap-space-md">
              <div
                class="inline-flex items-center gap-space-xs px-space-sm py-1 rounded-full bg-primary-fixed text-on-primary-fixed-variant font-label-sm text-label-sm w-fit font-bold">
                06 • Customer Service Cerdas
              </div>
              <h3 class="font-headline-lg text-headline-lg text-on-surface font-bold">AI Chatbot Pintar untuk Customer
                Service 24/7</h3>
              <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                Tingkatkan rasio closing penjualan dan tangani ratusan pertanyaan calon konsumen secara serentak tanpa
                jeda tunggu. Model AI dilatih khusus memahami katalog, FAQ, dan karakter bahasa bisnis Anda.
              </p>
              <div class="space-y-space-sm pt-space-xs">
                <div class="flex items-start gap-space-sm">
                  <span
                    class="w-6 h-6 rounded-full bg-primary-fixed flex items-center justify-center text-primary-container shrink-0 mt-0.5">
                    <span class="material-symbols-outlined text-[16px]">check</span>
                  </span>
                  <div>
                    <strong class="font-label-md text-label-md text-on-surface block">Bahasa Indonesia Santun &amp;
                      Luwes</strong>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Menjawab dengan tone of voice ramah,
                      luwes, dan solutif layaknya admin berpengalaman.</p>
                  </div>
                </div>
                <div class="flex items-start gap-space-sm">
                  <span
                    class="w-6 h-6 rounded-full bg-primary-fixed flex items-center justify-center text-primary-container shrink-0 mt-0.5">
                    <span class="material-symbols-outlined text-[16px]">check</span>
                  </span>
                  <div>
                    <strong class="font-label-md text-label-md text-on-surface block">Integrasi Resmi WhatsApp Cloud
                      API</strong>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Aman dari risiko banned nomor, centang
                      hijau terverifikasi, dan multi-admin human handoff.</p>
                  </div>
                </div>
                <div class="flex items-start gap-space-sm">
                  <span
                    class="w-6 h-6 rounded-full bg-primary-fixed flex items-center justify-center text-primary-container shrink-0 mt-0.5">
                    <span class="material-symbols-outlined text-[16px]">check</span>
                  </span>
                  <div>
                    <strong class="font-label-md text-label-md text-on-surface block">Generasi Invoice &amp; Link Bayar
                      Seketika</strong>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Langsung mengubah obrolan konsultasi
                      menjadi konversi transaksi pembayaran sukses.</p>
                  </div>
                </div>
              </div>
              <div class="pt-space-xs">
                <a class="inline-flex items-center gap-space-sm bg-primary-container hover:bg-secondary text-on-primary font-label-md text-label-md px-space-lg py-3 rounded-lg shadow-sm transition-all"
                  href="https://wa.me/62812000000">
                  Coba Demo AI Chatbot Sekarang →
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- HIGH CONVERSION WHATSAPP CTA -->
      <section class="w-full py-space-3xl bg-surface-container-low">
        <div class="max-w-[1200px] mx-auto px-gutter">
          <div
            class="bg-inverse-surface rounded-3xl p-space-xl md:p-space-3xl text-center text-inverse-on-surface relative overflow-hidden shadow-2xl">
            <div
              class="absolute -top-24 -left-24 w-80 h-80 bg-primary-container/20 rounded-full blur-3xl pointer-events-none">
            </div>
            <div
              class="absolute -bottom-24 -right-24 w-80 h-80 bg-secondary-container/20 rounded-full blur-3xl pointer-events-none">
            </div>
            <div class="relative z-10 max-w-2xl mx-auto flex flex-col items-center gap-space-md">
              <span
                class="inline-flex items-center gap-2 px-space-md py-1 rounded-full bg-[#2a2a2a] text-secondary-fixed-dim font-label-sm text-label-sm uppercase tracking-wider font-bold">
                <span class="w-2 h-2 rounded-full bg-primary-container animate-ping"></span>
                Respon Cepat &lt; 15 Menit di Jam Kerja
              </span>
              <h2
                class="font-display text-headline-lg lg:text-headline-xl font-bold tracking-tight text-surface-container-lowest">
                Siap Mengembangkan Bisnis Anda ke Ranah Digital?
              </h2>
              <p class="font-body-lg text-body-lg text-surface-variant/80">
                Diskusikan tantangan operasional dan target penjualan bisnis Anda bersama tim konsultan teknologi
                Nusantara Digital Agency secara gratis tanpa ikatan.
              </p>
              <div class="pt-space-sm w-full sm:w-auto">
                <a class="w-full sm:w-auto inline-flex items-center justify-center gap-space-sm bg-primary-container hover:bg-secondary text-on-primary font-label-md text-label-md px-space-2xl py-4 rounded-xl shadow-xl shadow-primary-container/25 text-base font-bold transition-all"
                  href="https://wa.me/62812000000" target="_blank">
                  <span class="material-symbols-outlined text-[24px]">chat</span>
                  Chat WhatsApp - Bebas Biaya Konsultasi
                </a>
              </div>
              <div
                class="flex flex-wrap items-center justify-center gap-y-2 gap-x-space-lg pt-space-md text-surface-variant/70 font-label-sm text-label-sm">
                <span class="flex items-center gap-1.5">
                  <span class="material-symbols-outlined text-primary-fixed-dim text-[18px]">verified</span>
                  Garansi Pasca-Rilis 30 Hari
                </span>
                <span class="flex items-center gap-1.5">
                  <span class="material-symbols-outlined text-primary-fixed-dim text-[18px]">lock</span>
                  100% Hak Milik Source Code &amp; Aset
                </span>
                <span class="flex items-center gap-1.5">
                  <span class="material-symbols-outlined text-primary-fixed-dim text-[18px]">price_check</span>
                  Transparan Tanpa Biaya Tersembunyi
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>
@endsection
