<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="web_standard" name="shell-type" />
    <link rel="icon" href="{{ asset('images/umkm-web-kita_favicon.png') }}" type="image/x-icon">
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    {!! \Artesaos\SEOTools\Facades\SEOTools::generate() !!}
    <style>
        @layer base {

            html,
            body {
                margin: 0;
                padding: 0;
            }

            body {
                overscroll-behavior: none;
            }

            main>:first-child {
                margin-top: 0 !important;
            }

            main>:last-child {
                margin-bottom: 0 !important;
            }
        }

        ::-webkit-scrollbar {
            display: none;
        }

        .blog-content {
            color: #374151;
            font-size: 1.0625rem;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .blog-content h2,
        .blog-content h3 {
            color: #1c1b1b;
            font-family: "Plus Jakarta Sans", sans-serif;
            font-weight: 700;
            line-height: 1.3;
        }

        .blog-content h2 {
            font-size: clamp(1.5rem, 3vw, 1.875rem);
            margin: 2.5rem 0 1rem;
        }

        .blog-content h3 {
            font-size: clamp(1.25rem, 2.5vw, 1.5rem);
            margin: 2rem 0 0.75rem;
        }

        .blog-content h2:first-child,
        .blog-content h3:first-child {
            margin-top: 0;
        }

        .blog-content p {
            margin: 0 0 1.25rem;
        }

        .blog-content ul,
        .blog-content ol {
            margin: 0 0 1.5rem;
            padding-left: 1.5rem;
        }

        .blog-content ul {
            list-style: disc;
        }

        .blog-content ol {
            list-style: decimal;
        }

        .blog-content li + li {
            margin-top: 0.4rem;
        }

        .blog-content blockquote {
            border-left: 4px solid #ff6b00;
            margin: 1.75rem 0;
            padding: 0.25rem 0 0.25rem 1rem;
            color: #5a4136;
        }

        .blog-content a {
            color: #a04100;
            text-decoration: underline;
            text-underline-offset: 0.2em;
        }

        .blog-content img {
            border-radius: 0.75rem;
            height: auto;
            margin: 1.5rem auto;
            max-width: 100%;
        }

        .blog-content table {
            display: block;
            max-width: 100%;
            overflow-x: auto;
        }

        .blog-content th,
        .blog-content td {
            border: 1px solid #e5e7eb;
            padding: 0.5rem 0.75rem;
            text-align: left;
        }

        .blog-content th {
            background: #f6f3f2;
            font-weight: 600;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container-lowest": "#ffffff",
                        "primary-fixed": "#ffdbcc",
                        "on-primary-fixed-variant": "#7a3000",
                        "primary-fixed-dim": "#ffb693",
                        "outline": "#8e7164",
                        "inverse-primary": "#ffb693",
                        "surface-container-high": "#ebe7e7",
                        "surface-container-low": "#f6f3f2",
                        "on-error": "#ffffff",
                        "surface-bright": "#fcf9f8",
                        "primary": "#a04100",
                        "background": "#fcf9f8",
                        "tertiary": "#655d55",
                        "on-tertiary-container": "#363029",
                        "on-secondary": "#ffffff",
                        "secondary-container": "#fd6c18",
                        "on-secondary-fixed": "#351000",
                        "on-tertiary-fixed": "#201b14",
                        "surface-tint": "#a04100",
                        "on-surface": "#1c1b1b",
                        "surface-container": "#f0edec",
                        "secondary-fixed-dim": "#ffb595",
                        "inverse-on-surface": "#f3f0ef",
                        "on-surface-variant": "#5a4136",
                        "tertiary-fixed-dim": "#cfc5ba",
                        "tertiary-container": "#a1978e",
                        "error": "#ba1a1a",
                        "surface-dim": "#dcd9d9",
                        "surface": "#fcf9f8",
                        "surface-container-highest": "#e5e2e1",
                        "secondary-fixed": "#ffdbcd",
                        "error-container": "#ffdad6",
                        "primary-container": "#ff6b00",
                        "on-tertiary": "#ffffff",
                        "tertiary-fixed": "#ece1d6",
                        "on-error-container": "#93000a",
                        "on-background": "#1c1b1b",
                        "on-primary-fixed": "#351000",
                        "on-secondary-fixed-variant": "#7c2e00",
                        "surface-variant": "#e5e2e1",
                        "secondary": "#a23f00",
                        "on-primary-container": "#572000",
                        "outline-variant": "#e2bfb0",
                        "on-tertiary-fixed-variant": "#4d463e",
                        "on-primary": "#ffffff",
                        "on-secondary-container": "#581f00",
                        "inverse-surface": "#313030"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "space-sm": "0.5rem",
                        "space-md": "1rem",
                        "margin-mobile": "1rem",
                        "space-lg": "1.5rem",
                        "space-2xl": "3rem",
                        "margin": "2rem",
                        "gutter": "1.5rem",
                        "gutter-mobile": "1rem",
                        "space-xl": "2rem",
                        "space-3xl": "4.5rem",
                        "space-xs": "0.25rem"
                    },
                    "fontFamily": {
                        "title-md": ["Plus Jakarta Sans"],
                        "headline-xl-mobile": ["Plus Jakarta Sans"],
                        "label-md": ["Plus Jakarta Sans"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-lg-mobile": ["Plus Jakarta Sans"],
                        "headline-lg": ["Plus Jakarta Sans"],
                        "display": ["Plus Jakarta Sans"],
                        "headline-sm": ["Plus Jakarta Sans"],
                        "headline-md": ["Plus Jakarta Sans"],
                        "body-sm": ["Inter"],
                        "display-mobile": ["Plus Jakarta Sans"],
                        "headline-xl": ["Plus Jakarta Sans"],
                        "label-sm": ["Plus Jakarta Sans"]
                    },
                    "fontSize": {
                        "title-md": ["18px", {
                            "lineHeight": "26px",
                            "fontWeight": "600"
                        }],
                        "headline-xl-mobile": ["28px", {
                            "lineHeight": "36px",
                            "fontWeight": "700"
                        }],
                        "label-md": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "600"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "fontWeight": "700"
                        }],
                        "display": ["56px", {
                            "lineHeight": "64px",
                            "fontWeight": "800"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "display-mobile": ["36px", {
                            "lineHeight": "44px",
                            "fontWeight": "800"
                        }],
                        "headline-xl": ["40px", {
                            "lineHeight": "48px",
                            "fontWeight": "700"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "700"
                        }]
                    }
                }
            }
        }
    </script>
</head>

<body>

    @include('components.navbar')

    <main class="max-w-full mx-auto px-4 py-20">
        @yield('content')
    </main>

    @include('components.footer')
    <script>
      <!--navbar-->
        function toggleMenu() {
            const menu = document.getElementById('menu');

            menu.classList.toggle('hidden');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>

</html>
