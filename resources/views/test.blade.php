<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Takumi Competition - Select Competition</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "outline-variant": "#c1c6d7",
                        "surface-dim": "#d2dbe4",
                        "inverse-surface": "#293138",
                        "on-tertiary-fixed": "#161c22",
                        "on-primary": "#ffffff",
                        "secondary-fixed-dim": "#c5c7c8",
                        "outline": "#717786",
                        "on-secondary-fixed-variant": "#454748",
                        "primary": "#0059bb",
                        "inverse-primary": "#adc7ff",
                        "inverse-on-surface": "#e9f2fb",
                        "on-background": "#141d23",
                        "tertiary-fixed": "#dde3eb",
                        "surface-container-highest": "#dbe4ed",
                        "primary-container": "#0070ea",
                        "secondary-container": "#e1e3e4",
                        "secondary": "#5c5f60",
                        "on-tertiary-container": "#fcfcff",
                        "on-primary-fixed-variant": "#004493",
                        "primary-fixed": "#d8e2ff",
                        "tertiary-fixed-dim": "#c1c7ce",
                        "surface-tint": "#005bc0",
                        "tertiary-container": "#6f757c",
                        "surface-bright": "#f6faff",
                        "on-secondary-fixed": "#191c1d",
                        "on-secondary-container": "#626566",
                        "surface-container-high": "#e0e9f2",
                        "surface": "#f6faff",
                        "on-primary-fixed": "#001a41",
                        "surface-variant": "#dbe4ed",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-fixed-variant": "#41474e",
                        "error-container": "#ffdad6",
                        "on-surface": "#141d23",
                        "surface-container-low": "#ecf5fe",
                        "error": "#ba1a1a",
                        "on-error": "#ffffff",
                        "surface-container": "#e6eff8",
                        "on-secondary": "#ffffff",
                        "secondary-fixed": "#e1e3e4",
                        "on-error-container": "#93000a",
                        "on-surface-variant": "#414754",
                        "background": "#f6faff",
                        "on-primary-container": "#fefcff",
                        "surface-container-lowest": "#ffffff",
                        "primary-fixed-dim": "#adc7ff",
                        "tertiary": "#575d63"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-desktop": "40px",
                        "stack-md": "16px",
                        "container-max": "1440px",
                        "gutter": "24px",
                        "stack-sm": "8px",
                        "margin-mobile": "16px",
                        "stack-lg": "32px"
                    },
                    "fontFamily": {
                        "body-md": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "title-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "display-lg": ["Inter"]
                    },
                    "fontSize": {
                        "body-md": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "body-lg": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "title-lg": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "label-md": ["12px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "500"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.01em",
                            "fontWeight": "600"
                        }],
                        "display-lg": ["48px", {
                            "lineHeight": "56px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f6faff;
        }

        .bento-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
        }

        .competition-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .competition-card:hover {
            transform: translateY(-4px);
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.08);
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>

<body class="bg-background text-on-surface">
    <!-- SideNavBar (Shared Component) -->
    <aside
        class="w-[280px] h-full fixed left-0 top-0 flex flex-col bg-surface shadow-sm border-r border-outline-variant z-50">
        <div class="p-stack-lg flex flex-col gap-2">
            <h1 class="text-title-lg font-title-lg text-primary">Takumi Competition</h1>
            <p class="font-label-md text-label-md text-secondary">Participant Portal</p>
        </div>
        <nav class="flex-1 px-4 mt-4 space-y-2">
            <a class="flex items-center gap-3 px-4 py-3 text-secondary hover:bg-surface-container-low transition-colors duration-200 font-label-md text-label-md rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                Dashboard
            </a>
            <a class="flex items-center gap-3 px-4 py-3 bg-secondary-container text-primary font-bold rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined" data-icon="emoji_events"
                    style="font-variation-settings: 'FILL' 1;">emoji_events</span>
                Competitions
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-secondary hover:bg-surface-container-low transition-colors duration-200 font-label-md text-label-md rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="assignment_ind">assignment_ind</span>
                My Registrations
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-secondary hover:bg-surface-container-low transition-colors duration-200 font-label-md text-label-md rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="payments">payments</span>
                Payments
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-secondary hover:bg-surface-container-low transition-colors duration-200 font-label-md text-label-md rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="person">person</span>
                Profile
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-secondary hover:bg-surface-container-low transition-colors duration-200 font-label-md text-label-md rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="help">help</span>
                Support
            </a>
        </nav>
        <div class="p-gutter border-t border-outline-variant">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary">
                    <span class="material-symbols-outlined">account_circle</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-label-md text-label-md text-on-surface font-bold">Alex Johnson</span>
                    <span class="font-label-md text-label-md text-secondary">ID: 2409821</span>
                </div>
            </div>
        </div>
    </aside>
    <!-- Main Content Area -->
    <main class="ml-[280px] min-h-screen">
        <!-- TopNavBar (Shared Component) -->
        <header
            class="sticky top-0 z-40 bg-surface border-b border-outline-variant flex justify-between items-center w-full h-16 px-gutter">
            <div class="flex items-center gap-4 flex-1">
                <div class="relative w-full max-w-md">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline"
                        data-icon="search">search</span>
                    <input
                        class="w-full bg-surface-container-low border border-outline-variant rounded-full py-2 pl-10 pr-4 focus:ring-2 focus:ring-primary focus:border-primary outline-none font-body-md text-body-md transition-all"
                        placeholder="Search competitions..." type="text" />
                </div>
            </div>
            <div class="flex items-center gap-4">
                <button
                    class="w-10 h-10 flex items-center justify-center text-on-surface-variant hover:bg-surface-container transition-colors rounded-full relative">
                    <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full"></span>
                </button>
                <button
                    class="w-10 h-10 flex items-center justify-center text-on-surface-variant hover:bg-surface-container transition-colors rounded-full">
                    <span class="material-symbols-outlined" data-icon="settings">settings</span>
                </button>
                <div class="w-8 h-8 rounded-full bg-surface-container-highest overflow-hidden">
                    <img alt="User Avatar" class="w-full h-full object-cover"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCmUUY4io7U39mst4M3j2OzwrnLkRvXwhHDqo-v_OGZyFftu2zJoWlWaeYlCvNAFLE06zVAbuopQlNR-v2pDcqedCeXJhcbfeGZQMY-vJAwZsL_XNM26TF2gPss_jza54R9q2AwxyIUm6K84jqxk9JZVffhPahvgrZOsEldMzRPiGR8EGneHatRdSNOSVm6QSkNDJer10m-2Rxko9sDEbGkWwwDB3hAvUUI-0yP2PBRqjYZX7om3Vocz5MFNwr_da0fhgl4QmtHSwg" />
                </div>
            </div>
        </header>
        <!-- Content Canvas -->
        <div class="p-gutter max-w-container-max mx-auto">
            <!-- Header Section -->
            <div class="mb-stack-lg">
                <h2 class="font-headline-lg text-headline-lg text-on-surface mb-2">Available Competitions</h2>
                <p class="font-body-lg text-body-lg text-secondary">Discover and join prestigious academic and creative
                    challenges.</p>
            </div>
            <!-- Filter Chips -->
            <div class="flex items-center gap-3 mb-stack-lg overflow-x-auto scrollbar-hide pb-2">
                <button
                    class="px-6 py-2 rounded-full bg-primary text-on-primary font-label-md text-label-md shadow-sm whitespace-nowrap">All</button>
                <button
                    class="px-6 py-2 rounded-full bg-white border border-outline-variant text-secondary hover:bg-surface-container-low transition-colors font-label-md text-label-md whitespace-nowrap">Academic</button>
                <button
                    class="px-6 py-2 rounded-full bg-white border border-outline-variant text-secondary hover:bg-surface-container-low transition-colors font-label-md text-label-md whitespace-nowrap">IT</button>
                <button
                    class="px-6 py-2 rounded-full bg-white border border-outline-variant text-secondary hover:bg-surface-container-low transition-colors font-label-md text-label-md whitespace-nowrap">Multimedia</button>
                <button
                    class="px-6 py-2 rounded-full bg-white border border-outline-variant text-secondary hover:bg-surface-container-low transition-colors font-label-md text-label-md whitespace-nowrap">Design</button>
            </div>
            <!-- Grid Layout -->
            <div class="bento-grid">
                <!-- Competition Card 1 -->
                <div
                    class="competition-card bg-white rounded-xl border border-outline-variant flex flex-col overflow-hidden">
                    <div class="h-48 relative overflow-hidden bg-surface-container-highest">
                        <img class="w-full h-full object-cover"
                            data-alt="A cinematic, top-down view of a modern workstation with multiple monitors displaying complex glowing code and server diagnostics. The scene is bathed in a professional Takumi Blue and neon cyan light, reflecting an advanced IT and cybersecurity environment. The atmosphere is sharp, high-tech, and minimal, emphasizing precision and modern data infrastructure in a clean light-mode setting."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBqlDGbMN__AkxO26SR5b9ub-HBlXMXSSGH7-juAH4yW8kdu-QJInDu8jQqK7OutxyaOGd9Riq7tiLtznAmCR8x3VXL7I1W_7lHslLnSzASrRllT4Yl6yPsVTf1rTxOcNbAZE7SNSpdHQlnyfWDuy4jJHI2Wa3GjdxPI_2hodTo6VPCFWNKOb-WCgl0ThHIkLFBW4gvNkBhYx1Q6QtxOCKXbHKeZIghkSS1elP_ehq2-MLz2tM0lZ0lDofhIBjprIKcZnRI5QcT0cs" />
                        <div class="absolute top-4 left-4">
                            <span
                                class="px-3 py-1 bg-primary text-on-primary rounded-full font-label-md text-label-md shadow-sm">IT</span>
                        </div>
                    </div>
                    <div class="p-stack-md flex flex-col flex-1">
                        <h3 class="font-title-lg text-title-lg text-on-surface mb-2">Cybersecurity Challenge 2024</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-4">Master the art of
                            defense and penetration testing in this elite CTF-style competition for tech enthusiasts.
                        </p>
                        <div class="grid grid-cols-2 gap-y-3 mb-6">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">payments</span>
                                <span class="font-label-md text-label-md text-secondary">Fee: Rp 150.000</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">groups</span>
                                <span class="font-label-md text-label-md text-secondary">Quota: 50 Teams</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">calendar_today</span>
                                <span class="font-label-md text-label-md text-secondary">Deadline: 15 Oct</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="material-symbols-outlined text-primary text-[18px]">workspace_premium</span>
                                <span class="font-label-md text-label-md text-secondary">Pro Level</span>
                            </div>
                        </div>
                        <div class="mt-auto">
                            <button
                                class="w-full py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md font-bold hover:bg-primary-container active:scale-95 transition-all">Register
                                Competition</button>
                        </div>
                    </div>
                </div>
                <!-- Competition Card 2 -->
                <div
                    class="competition-card bg-white rounded-xl border border-outline-variant flex flex-col overflow-hidden">
                    <div class="h-48 relative overflow-hidden bg-surface-container-highest">
                        <img class="w-full h-full object-cover"
                            data-alt="A minimalist and high-end graphic design studio setting with clean white surfaces and soft natural lighting. On the table sits a sleek tablet displaying a vibrant, abstract brand identity concept with fluid organic shapes. The color scheme is a sophisticated mix of pristine whites and deep corporate blues. The mood is creative, calm, and intellectually stimulating, embodying modern academic design excellence."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDtw5YvFlgMDfoLIW2aG1tVnAcDlNgFFDcQ7rmS451mkJW3oiWbd_xqlP2WyRc_SEmbQJg6a47GnUynmnj0Cyq2QD2bcKkimNmivwimNiZYYLRXCMMHgIKwXOW7cm9BAqxEUwQ0Acdp_5DzX7n7TAZseNVOe6JKxW4qUB5X0Vb3a7Rz_mwLezvBKS5up7_AXhSVugzvJV4EJrrwMlKdCOgGMbE0xTbDqxIAZ_8kHxQdMqey44Y6DHg8vD5e-M2N7zsN9tyj5_UjVew" />
                        <div class="absolute top-4 left-4">
                            <span
                                class="px-3 py-1 bg-tertiary text-on-tertiary rounded-full font-label-md text-label-md shadow-sm">Design</span>
                        </div>
                    </div>
                    <div class="p-stack-md flex flex-col flex-1">
                        <h3 class="font-title-lg text-title-lg text-on-surface mb-2">Sustainable Identity Award</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-4">Reimagine
                            branding for the eco-conscious era. Create a visual system that tells a story of global
                            sustainability.</p>
                        <div class="grid grid-cols-2 gap-y-3 mb-6">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">payments</span>
                                <span class="font-label-md text-label-md text-secondary">Fee: Rp 75.000</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">groups</span>
                                <span class="font-label-md text-label-md text-secondary">Quota: 120 Individuals</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">calendar_today</span>
                                <span class="font-label-md text-label-md text-secondary">Deadline: 22 Oct</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">palette</span>
                                <span class="font-label-md text-label-md text-secondary">Visual Arts</span>
                            </div>
                        </div>
                        <div class="mt-auto">
                            <button
                                class="w-full py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md font-bold hover:bg-primary-container active:scale-95 transition-all">Register
                                Competition</button>
                        </div>
                    </div>
                </div>
                <!-- Competition Card 3 -->
                <div
                    class="competition-card bg-white rounded-xl border border-outline-variant flex flex-col overflow-hidden">
                    <div class="h-48 relative overflow-hidden bg-surface-container-highest">
                        <img class="w-full h-full object-cover"
                            data-alt="An elegant, futuristic science laboratory with polished white surfaces and glass-encased equipment. The lighting is ethereal and soft, with subtle blue accents highlighting high-precision measuring instruments and mathematical formulas projected on a glass wall. The atmosphere is quiet and studious, conveying a sense of profound academic inquiry and breakthrough research in a contemporary corporate environment."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBBvOxHGj5rEeO7FZqHVNYodjJRNyoNG2ia6jIo2iajevaf9rQ8uSiz2otkMuijgEexuUGE-Z_KtWmG3W7FTpbZG7bnqhihEPt8_zLcBsR3wTMux4DrVi7m4UrvJOM9mf7_8zDKPdtTOixZec_Q3EXKqDBsMDlerqYefjxsTrDlmmdW9RlJT_QwkqX7sWZxCPkuojWexpk7pjruzJsuHG7SaY3a-hjyYr-_MBuhilI1EBm-lVEgzguY0tKIC4o92B_UgE8zbECVOiY" />
                        <div class="absolute top-4 left-4">
                            <span
                                class="px-3 py-1 bg-secondary text-on-secondary rounded-full font-label-md text-label-md shadow-sm">Academic</span>
                        </div>
                    </div>
                    <div class="p-stack-md flex flex-col flex-1">
                        <h3 class="font-title-lg text-title-lg text-on-surface mb-2">National Science Symposium</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-4">Present your
                            research papers to a panel of distinguished scholars and win institutional recognition.</p>
                        <div class="grid grid-cols-2 gap-y-3 mb-6">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">payments</span>
                                <span class="font-label-md text-label-md text-secondary">Fee: Rp 100.000</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">groups</span>
                                <span class="font-label-md text-label-md text-secondary">Quota: 30 Slots</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">calendar_today</span>
                                <span class="font-label-md text-label-md text-secondary">Deadline: 05 Nov</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">school</span>
                                <span class="font-label-md text-label-md text-secondary">Paper Based</span>
                            </div>
                        </div>
                        <div class="mt-auto">
                            <button
                                class="w-full py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md font-bold hover:bg-primary-container active:scale-95 transition-all">Register
                                Competition</button>
                        </div>
                    </div>
                </div>
                <!-- Competition Card 4 -->
                <div
                    class="competition-card bg-white rounded-xl border border-outline-variant flex flex-col overflow-hidden">
                    <div class="h-48 relative overflow-hidden bg-surface-container-highest">
                        <img class="w-full h-full object-cover"
                            data-alt="A vibrant and dynamic multimedia production studio setup with high-end cameras on gimbals, ring lights, and large displays showing video editing timelines. The aesthetic is clean and modern, using a light-mode layout with pops of primary blue. The scene captures the energy of digital storytelling and professional content creation, illuminated by balanced, diffused studio lighting in a professional corporate setting."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDIHSD6kiPu2DWw8OYXWAIkYC4r8jbb6eSPDTb2IPTOkqy0JUQWZTLHViqauO4vk6XFBvRkiwRoT9mZHy6pdfRXaKeRWJ19G8yulr5t_HvNLw9K49aqjF-AdYqj7JnIubBnmcUsHffJQzKJyaJy5wqy0Cto2v8grOsvoMxpjIOTWUP29rWNAUA5Hr6GgoUfU0Rl3I4TL9fRzECFq-GNmkgYBteX9EL9a-bZNnWZSHw-8zma1AwhB1d2awka8dHxoPLKlPe55wlMYDI" />
                        <div class="absolute top-4 left-4">
                            <span
                                class="px-3 py-1 bg-on-tertiary-fixed-variant text-on-primary rounded-full font-label-md text-label-md shadow-sm">Multimedia</span>
                        </div>
                    </div>
                    <div class="p-stack-md flex flex-col flex-1">
                        <h3 class="font-title-lg text-title-lg text-on-surface mb-2">Short Film Grand Prix</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-4">Tell your story
                            through the lens. This year's theme: 'The Digital Bridge'. Produce a 5-minute masterpiece.
                        </p>
                        <div class="grid grid-cols-2 gap-y-3 mb-6">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">payments</span>
                                <span class="font-label-md text-label-md text-secondary">Fee: Rp 200.000</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">groups</span>
                                <span class="font-label-md text-label-md text-secondary">Quota: 20 Teams</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">calendar_today</span>
                                <span class="font-label-md text-label-md text-secondary">Deadline: 20 Nov</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">movie</span>
                                <span class="font-label-md text-label-md text-secondary">Production</span>
                            </div>
                        </div>
                        <div class="mt-auto">
                            <button
                                class="w-full py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md font-bold hover:bg-primary-container active:scale-95 transition-all">Register
                                Competition</button>
                        </div>
                    </div>
                </div>
                <!-- Competition Card 5 -->
                <div
                    class="competition-card bg-white rounded-xl border border-outline-variant flex flex-col overflow-hidden">
                    <div class="h-48 relative overflow-hidden bg-surface-container-highest">
                        <img class="w-full h-full object-cover"
                            data-alt="A clean, minimalist software development environment featuring a high-performance laptop showing a complex React web application architecture. The desk is white and uncluttered, set in a bright, modern office with soft daylight. The color palette emphasizes corporate blue and neutral grays, reflecting a high-utility, professional coding marathon atmosphere. Every detail is sharp and organized, portraying elite IT talent at work."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAZiB7YyrK2furRIEwLTYAtx5RoqVbyPQr0I9YfSmv0UpM2ykdRUB8OMpXrL_2PeOIriBFLT1iBoIrpED111wAOVxB_ES3DlETVg-HP7WxOKz9YULFV19qAH6m8ObrAKEmk_ljL0vyWolfYKLHtRRdpgnXYVTWOdmZGegvyXmiDrWesh_acXeFeu1Bb0qaPSNYjQJpcbrVDYq-Gxkgw3Rlfv0w-OGDqY-yRZtlliHV-MAOiaj_bz0N2DFh54-KOKCXp9Emsj6Cm-UQ" />
                        <div class="absolute top-4 left-4">
                            <span
                                class="px-3 py-1 bg-primary text-on-primary rounded-full font-label-md text-label-md shadow-sm">IT</span>
                        </div>
                    </div>
                    <div class="p-stack-md flex flex-col flex-1">
                        <h3 class="font-title-lg text-title-lg text-on-surface mb-2">Web3 Innovation Hackathon</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-4">Build
                            decentralized solutions for the future of finance and social networking. 48 hours of
                            non-stop coding.</p>
                        <div class="grid grid-cols-2 gap-y-3 mb-6">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">payments</span>
                                <span class="font-label-md text-label-md text-secondary">Free Entry</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">groups</span>
                                <span class="font-label-md text-label-md text-secondary">Quota: 100 Slots</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">calendar_today</span>
                                <span class="font-label-md text-label-md text-secondary">Deadline: 01 Dec</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">terminal</span>
                                <span class="font-label-md text-label-md text-secondary">Full Stack</span>
                            </div>
                        </div>
                        <div class="mt-auto">
                            <button
                                class="w-full py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md font-bold hover:bg-primary-container active:scale-95 transition-all">Register
                                Competition</button>
                        </div>
                    </div>
                </div>
                <!-- Competition Card 6 -->
                <div
                    class="competition-card bg-white rounded-xl border border-outline-variant flex flex-col overflow-hidden">
                    <div class="h-48 relative overflow-hidden bg-surface-container-highest">
                        <img class="w-full h-full object-cover"
                            data-alt="A beautiful, high-key image of an open book on a wooden lectern in a vast, modern library with soaring white bookshelves. The scene is drenched in soft, warm daylight, creating a peaceful and prestigious academic environment. The focus is on the intricate textures of the paper and the surrounding clean, minimalist architecture. The mood is one of profound intellectual respect and deep learning, perfectly aligned with institutional prestige."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAZL0TosQqYQHvyzqJCkSvK0xgd3tG813d8BJf07WJQtgtkK4oRJKlIXfnrT_A6UPzIy7jtPaSdMROLw-r8rXcZb1qQ09k_kM9E52LdhY-HQiqVPkJxy6KX1fM9aj_7gKUYwIn_-l3liT5hduaSVs-avtooZp01BYmoxz4bXpGrzrEJf7caVza8-lmwsnsiYEBr9Gjaqg-lT35s961W5jcIQOEBGt7K9aMHVd7cOIep5a27dyBNaxKLFr6b-VcbyIVsg2CZ9EJpcfg" />
                        <div class="absolute top-4 left-4">
                            <span
                                class="px-3 py-1 bg-secondary text-on-secondary rounded-full font-label-md text-label-md shadow-sm">Academic</span>
                        </div>
                    </div>
                    <div class="p-stack-md flex flex-col flex-1">
                        <h3 class="font-title-lg text-title-lg text-on-surface mb-2">English Debate Championship</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mb-4">Engage in
                            high-level argumentation on global issues. Follow the British Parliamentary style of
                            debating.</p>
                        <div class="grid grid-cols-2 gap-y-3 mb-6">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">payments</span>
                                <span class="font-label-md text-label-md text-secondary">Fee: Rp 50.000</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">groups</span>
                                <span class="font-label-md text-label-md text-secondary">Quota: 16 Teams</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[18px]">calendar_today</span>
                                <span class="font-label-md text-label-md text-secondary">Deadline: 12 Nov</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="material-symbols-outlined text-primary text-[18px]">record_voice_over</span>
                                <span class="font-label-md text-label-md text-secondary">Oratory</span>
                            </div>
                        </div>
                        <div class="mt-auto">
                            <button
                                class="w-full py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md font-bold hover:bg-primary-container active:scale-95 transition-all">Register
                                Competition</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        // Micro-interactions for Filter Chips
        const filterButtons = document.querySelectorAll('button[class*="rounded-full"]');
        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                filterButtons.forEach(b => {
                    if (b.classList.contains('bg-primary')) {
                        b.classList.remove('bg-primary', 'text-on-primary');
                        b.classList.add('bg-white', 'border', 'border-outline-variant',
                            'text-secondary');
                    }
                });
                btn.classList.remove('bg-white', 'border', 'border-outline-variant', 'text-secondary');
                btn.classList.add('bg-primary', 'text-on-primary');
            });
        });

        // Hover scale effect for cards
        const cards = document.querySelectorAll('.competition-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                // Potential for adding dynamic glowing border or shadow here
            });
        });
    </script>
</body>

</html>
