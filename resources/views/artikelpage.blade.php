@extends('layouts.app')

@section('content')
<div class="flex flex-col w-full">
      <!-- Top Decorative Ambient Glow -->
      <div class="relative w-full overflow-hidden">
        <div
          class="absolute top-0 left-1/2 -translate-x-1/2 w-[1000px] h-[360px] bg-gradient-to-b from-primary-fixed/30 via-surface-container-low/20 to-transparent blur-3xl pointer-events-none -z-10">
        </div>
        <!-- 1. BLOG HERO & FILTER SECTION -->
        <section class="w-full max-w-[1240px] mx-auto px-gutter pt-space-2xl pb-space-xl">
          <div class="flex flex-col items-center text-center max-w-3xl mx-auto">
            <!-- Badge -->
            <div
              class="inline-flex items-center gap-space-xs px-space-md py-1 rounded-full bg-primary-fixed text-on-primary-fixed font-label-sm text-label-sm tracking-wide uppercase mb-space-md shadow-sm">
              <span class="w-1.5 h-1.5 rounded-full bg-primary animate-ping"></span>
              <span>Wawasan Bisnis Nusantara</span>
            </div>
            <!-- Headline -->
            <h1
              class="font-display text-display max-sm:text-display-mobile text-on-surface tracking-tight leading-tight">
              Artikel &amp; Insight untuk Bisnis yang Ingin Berkembang
            </h1>
            <!-- Subtitle -->
            <p class="mt-space-md font-body-lg text-body-lg text-on-surface-variant max-w-2xl leading-relaxed">
              Pelajari cara memanfaatkan website profesional, toko online, sistem POS, automation workflow, dan AI
              cerdas untuk membantu bisnis Anda beroperasi lebih efisien dengan hasil terukur.
            </p>
            <!-- Search Bar -->
            <div class="w-full max-w-xl mt-space-xl relative">
              <div
                class="relative flex items-center shadow-[0_4px_20px_rgba(17,17,17,0.06)] rounded-xl overflow-hidden bg-surface-container-lowest">
                <span class="material-symbols-outlined text-outline ml-space-md text-[22px]">search</span>
                <input
                  class="w-full h-14 pl-space-sm pr-space-xl font-body-md text-body-md text-on-surface bg-transparent focus:outline-none placeholder:text-outline/70"
                  id="article-search" placeholder="Cari artikel seputar website, POS, automation, chatbot..."
                  type="text" />
                <button
                  class="absolute right-2 px-space-md py-space-xs rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-primary transition-all flex items-center gap-1 shadow-sm">
                  <span>Cari</span>
                </button>
              </div>
            </div>
            <!-- Category Filter Chips -->
            <div class="w-full mt-space-lg flex flex-wrap items-center justify-center gap-space-xs sm:gap-space-sm"
              id="category-chips">
              <button
                class="category-chip px-space-lg py-2 rounded-full font-label-md text-label-md bg-primary-container text-on-primary shadow-sm hover:opacity-95 transition-all"
                data-filter="all">
                Semua
              </button>
              <button
                class="category-chip px-space-md py-2 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all shadow-[0_1px_3px_rgba(0,0,0,0.04)]"
                data-filter="website">
                Website
              </button>
              <button
                class="category-chip px-space-md py-2 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all shadow-[0_1px_3px_rgba(0,0,0,0.04)]"
                data-filter="toko-online">
                Toko Online
              </button>
              <button
                class="category-chip px-space-md py-2 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all shadow-[0_1px_3px_rgba(0,0,0,0.04)]"
                data-filter="pos">
                POS
              </button>
              <button
                class="category-chip px-space-md py-2 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all shadow-[0_1px_3px_rgba(0,0,0,0.04)]"
                data-filter="automation">
                Automation
              </button>
              <button
                class="category-chip px-space-md py-2 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all shadow-[0_1px_3px_rgba(0,0,0,0.04)]"
                data-filter="ai-chatbot">
                AI Chatbot
              </button>
              <button
                class="category-chip px-space-md py-2 rounded-full font-label-md text-label-md bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container transition-all shadow-[0_1px_3px_rgba(0,0,0,0.04)]"
                data-filter="bisnis-digital">
                Bisnis Digital
              </button>
            </div>
          </div>
        </section>
        <!-- 2. LATEST ARTICLES GRID -->
        <section class="w-full max-w-[1240px] mx-auto px-gutter pb-space-3xl mt-10">
          <!-- Grid Cards -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-lg" id="article-grid">
            <!-- CARD 1: WEBSITE -->
            @foreach ($blogs as $blog)
                    <x-blogcard 
                    :title="$blog->title" 
                    :image="$blog->image" 
                    :category="$blog->category?->name" 
                    :tag="$blog->tags->first()?->name"
                    :content="$blog->content"
                    :user-name="$blog->user?->name"
                    :slug="$blog->slug"
                 />
                @endforeach
          </div>
        </section>
        <!-- CONSULTATION / NEWSLETTER CALL TO ACTION -->
        <section class="w-full max-w-[1240px] mx-auto px-gutter py-space-3xl">
          <div
            class="relative rounded-3xl overflow-hidden bg-inverse-surface text-inverse-on-surface p-space-xl md:p-space-3xl shadow-xl">
            <!-- Decorative Ambient Light -->
            <div
              class="absolute -right-24 -bottom-24 w-96 h-96 rounded-full bg-primary/30 blur-3xl pointer-events-none">
            </div>
            <div
              class="absolute -left-20 -top-20 w-72 h-72 rounded-full bg-primary-container/20 blur-2xl pointer-events-none">
            </div>
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
              <div class="lg:col-span-8 space-y-space-md">
                <div
                  class="inline-flex items-center gap-space-xs px-space-md py-1 rounded-full bg-surface-container-highest/20 text-inverse-on-surface font-label-sm text-label-sm">
                  <span class="w-2 h-2 rounded-full bg-primary-container animate-pulse"></span>
                  <span>KONSULTASI SOLUSI DIGITAL GRATIS</span>
                </div>
                <h2 class="font-headline-xl text-headline-xl text-inverse-on-surface tracking-tight leading-snug">
                  Butuh Bantuan Memilih Solusi Digital yang Tepat untuk Bisnis Anda?
                </h2>
                <p class="font-body-lg text-body-lg text-inverse-on-surface/80 max-w-2xl leading-relaxed">
                  Tim konsultan kami siap membantu memetakan kebutuhan website, toko online, sistem kasir, atau
                  otomatisasi alur kerja tanpa komitmen dan tanpa kerumitan teknis.
                </p>
                <div
                  class="pt-space-xs flex flex-wrap items-center gap-space-lg text-body-sm text-inverse-on-surface/70">
                  <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-container text-[20px]">check</span>
                    <span>Analisis Kebutuhan Bisnis 1-on-1</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-container text-[20px]">check</span>
                    <span>Estimasi Biaya Transparan</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary-container text-[20px]">check</span>
                    <span>Bebas Tanya Jawab SOP</span>
                  </div>
                </div>
              </div>
              <div class="lg:col-span-4 flex flex-col gap-space-md">
                <div class="bg-surface-container-lowest/10 backdrop-blur-md p-space-lg rounded-2xl space-y-space-md">
                  <div class="space-y-1">
                    <div class="font-label-md text-label-md text-inverse-on-surface font-bold">Chat Langsung Bersama
                      Spesialis</div>
                    <div class="font-body-sm text-body-sm text-inverse-on-surface/70">Rata-rata waktu tanggap tim kami
                      di bawah 15 menit.</div>
                  </div>
                  <a class="w-full flex items-center justify-center gap-space-sm bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md px-space-lg py-space-md rounded-xl transition-all shadow-md"
                    href="#">
                    <span class="material-symbols-outlined text-[20px]">chat</span>
                    <span>Konsultasi Gratis via WhatsApp</span>
                  </a>
                  <a class="w-full flex items-center justify-center gap-space-xs bg-surface-container-lowest/15 hover:bg-surface-container-lowest/25 text-inverse-on-surface font-label-md text-label-md px-space-lg py-space-sm rounded-xl transition-all"
                    href="#">
                    <span>Lihat Portfolio Studi Kasus</span>
                    <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
    <script>
      // Simple interactive category filtering & client search
      document.addEventListener('DOMContentLoaded', () => {
        const chips = document.querySelectorAll('.category-chip');
        const articles = document.querySelectorAll('.article-item');
        const searchInput = document.getElementById('article-search');

        function applyFilter(category, query) {
          const q = query.trim().toLowerCase();
          articles.forEach(card => {
            const cardCat = card.getAttribute('data-category');
            const cardText = card.innerText.toLowerCase();

            const matchesCat = (category === 'all' || !category || cardCat === category);
            const matchesQuery = !q || cardText.includes(q);

            if (matchesCat && matchesQuery) {
              card.classList.remove('hidden');
            } else {
              card.classList.add('hidden');
            }
          });
        }

        let activeCategory = 'all';

        chips.forEach(chip => {
          chip.addEventListener('click', (e) => {
            e.preventDefault();
            chips.forEach(c => {
              c.classList.remove('bg-primary-container', 'text-on-primary', 'shadow-sm');
              c.classList.add('bg-surface-container-lowest', 'text-on-surface-variant');
            });
            chip.classList.remove('bg-surface-container-lowest', 'text-on-surface-variant');
            chip.classList.add('bg-primary-container', 'text-on-primary', 'shadow-sm');

            activeCategory = chip.getAttribute('data-filter');
            applyFilter(activeCategory, searchInput.value);
          });
        });

        if (searchInput) {
          searchInput.addEventListener('input', (e) => {
            applyFilter(activeCategory, e.target.value);
          });
        }
      });
    </script>
@endsection