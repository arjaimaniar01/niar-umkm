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
                  href="https://wa.me/6285117621116" target="_blank">
                  <span class="material-symbols-outlined text-[20px]">chat</span>
                  Konsultasi Gratis
                </a>
                <a class="inline-flex items-center justify-center gap-space-sm bg-surface-container-high hover:bg-surface-container-highest text-on-surface font-label-md text-label-md px-space-lg py-3.5 rounded-lg transition-colors"
                  href="/layanan">
                  <span class="material-symbols-outlined text-[20px]">explore</span>
                  Lihat Layanan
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
              href="/layanan#deep-ecommerce">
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
              href="/layanan#deep-ecommerce">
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
              href="https://wa.me/6285117621116">
              Konsultasi Custom System →
            </a>
          </div>
        </div>
      </section>
      <!-- HOW WE WORK (OUR PROCESS)-->
      <section class="w-full bg-surface-container-lowest py-space-3xl">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin space-y-space-2xl">
          <!-- Section Header -->
          <div class="text-center max-w-2xl mx-auto space-y-space-xs">
            <span
              class="inline-block px-space-md py-space-xs rounded-full text-primary font-label-sm text-label-sm uppercase tracking-wider">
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
      <!-- TECHNOLOGY / TOOLS-->
      <section class="w-full bg-surface-container-low py-space-2xl">
        <div class="max-w-[1200px] mx-auto px-margin-mobile lg:px-margin text-center space-y-space-md">
          <div class="space-y-1">
            <span
              class="inline-block px-space-md py-space-xs rounded-full text-primary font-label-sm text-label-sm uppercase tracking-wider">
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
      <!-- FREQUENTLY ASKED QUESTIONS (FAQ)-->
      <section class="w-full bg-surface-container-lowest py-space-3xl">
        <div class="max-w-[960px] mx-auto px-margin-mobile lg:px-margin space-y-space-2xl">
          <!-- Section Header -->
          <div class="text-center space-y-space-xs">
            <span
              class="inline-block px-space-md py-space-xs rounded-full text-primary font-label-sm text-label-sm uppercase tracking-wider">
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
      <!-- OUR MISSIONS -->
      <section class="w-full bg-[#111111] py-space-3xl text-surface-container-lowest">
        <div class="max-w-[1200px] mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
          <!-- Left Column -->
          <div class="lg:col-span-7">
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
      <!-- FINAL CALL TO ACTION (ORANGE BANNER)-->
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
              href="https://wa.me/6285117621116">
              <span class="material-symbols-outlined text-[20px]">chat</span>
              Konsultasi Gratis via WhatsApp
            </a>
            <a class="inline-flex items-center gap-2 bg-surface-container-lowest hover:bg-surface-container text-on-surface font-headline-sm text-label-md px-space-2xl py-4 rounded-xl shadow-md hover:-translate-y-0.5 transition-all"
              href="/portfolio">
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
      
      
@endsection
