<header
    class="fixed top-0 left-0 right-0 z-50 bg-surface-container-lowest/90 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.04)]">

    <!-- DESKTOP -->
    <div class="hidden lg:flex h-20 max-w-[1200px] mx-auto px-gutter items-center justify-between gap-space-md">

        <!-- Logo -->
        <a href="/">
            <img
                src="{{ asset('images/umkm-web-kita_Logo.png') }}"
                class="w-[150px]"
                alt="UMKM Web Kita Logo"
            />
        </a>

        <!-- Navbar -->
        <nav class="flex items-center gap-space-sm">

            <a
                class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full"
                href="/layanan">
                Layanan
            </a>

            <a
                class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full"
                href="/harga">
                Harga
            </a>

            <a
                class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full"
                href="/portfolio">
                Portfolio
            </a>

            <a
                class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full"
                href="/artikel">
                Artikel
            </a>

            <a
                class="px-space-md py-space-xs font-label-md text-label-md text-on-surface-variant hover:text-on-surface transition-colors rounded-full"
                href="/tentang-kami">
                Tentang Kami
            </a>

        </nav>

        <!-- CTA -->
        <div class="flex items-center gap-space-md">
            <a
                class="inline-flex items-center justify-center bg-primary-container text-on-primary font-label-md text-label-md px-space-lg py-space-sm rounded-lg hover:bg-primary transition-all shadow-[0_2px_4px_rgba(17,17,17,0.04)]"
                href="https://wa.me/6285117621116">
                Konsultasi Gratis
            </a>
        </div>

    </div>


    <!-- MOBILE + TABLET -->
    <div class="flex lg:hidden h-20 items-center justify-between max-w-[1200px] mx-auto px-4">

        <!-- Logo -->
        <a href="/">
            <img
                src="{{ asset('images/umkm-web-kita_Logo.png') }}"
                class="w-[130px]"
                alt="UMKM Web Kita Logo"
            />
        </a>

        <!-- Hamburger -->
        <button
            type="button"
            onclick="toggleMenu()"
            class="text-2xl p-2"
            aria-label="Toggle menu">
            &#9776;
        </button>

    </div>


    <!-- MOBILE MENU -->
    <nav
        id="menu"
        class="hidden lg:hidden bg-surface-container-lowest border-t px-6 py-4">

        <div class="flex flex-col gap-4">
            <a href="/layanan"
                class="py-2 text-on-surface-variant hover:text-on-surface">
                Layanan
            </a>
            <a href="/harga"
                class="py-2 text-on-surface-variant hover:text-on-surface">
                Harga
            </a>

            <a href="/portfolio"
                class="py-2 text-on-surface-variant hover:text-on-surface">
                Portfolio
            </a>

            <a href="/artikel"
                class="py-2 text-on-surface-variant hover:text-on-surface">
                Artikel
            </a>

            <a href="/tentang-kami"
                class="py-2 text-on-surface-variant hover:text-on-surface">
                Tentang Kami
            </a>

            <a
                href="#"
                class="inline-flex justify-center bg-primary-container text-on-primary px-5 py-3 rounded-lg">
                Konsultasi Gratis
            </a>

        </div>

    </nav>

</header>