<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <!-- Basic Meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portfolio & Digital Store</title>

    <!-- 1. Google Sans Font Preload -->
    <link rel="preload" href="{{ Vite::asset('resources/fonts/google-sans-multilingual.woff2') }}" as="font"
        type="font/woff2" crossorigin>

    <!-- 2. Optimized Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans bg-gray-50 text-gray-900 antialiased p-6 md:p-12 space-y-12">

    <!-- Header Section -->
    <header class="max-w-5xl mx-auto border-b border-gray-200 pb-6">
        <h1 class="text-3xl font-bold text-gray-900">Google Sans Typography Test Showcase</h1>
        <p class="text-sm text-gray-500 mt-1">Laravel + Vite + Tailwind v4 Font Rendering & Axis Tester</p>
    </header>

    <main class="max-w-5xl mx-auto space-y-12">

        <!-- 1. Font Weights Range Test (Variable Axes) -->
        <section class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 space-y-4">
            <h2 class="text-xl font-bold text-blue-600 border-b pb-2">1. Font Weights Test (100 to 900)</h2>
            <div class="space-y-3">
                <p class="font-thin text-lg">font-thin (100): The quick brown fox jumps over the lazy dog.</p>
                <p class="font-extralight text-lg">font-extralight (200): The quick brown fox jumps over the lazy dog.
                </p>
                <p class="font-light text-lg">font-light (300): The quick brown fox jumps over the lazy dog.</p>
                <p class="font-normal text-lg">font-normal (400): The quick brown fox jumps over the lazy dog.</p>
                <p class="font-medium text-lg">font-medium (500): The quick brown fox jumps over the lazy dog.</p>
                <p class="font-semibold text-lg">font-semibold (600): The quick brown fox jumps over the lazy dog.</p>
                <p class="font-bold text-lg">font-bold (700): The quick brown fox jumps over the lazy dog.</p>
                <p class="font-extrabold text-lg">font-extrabold (800): The quick brown fox jumps over the lazy dog.</p>
                <p class="font-black text-lg">font-black (900): The quick brown fox jumps over the lazy dog.</p>
            </div>
        </section>

        <!-- 2. Custom Fractional Variable Weights (Testing Variable Capability) -->
        <section class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 space-y-4">
            <h2 class="text-xl font-bold text-blue-600 border-b pb-2">2. Precision Variable Weights (Inline Custom CSS)
            </h2>
            <div class="space-y-3">
                <p style="font-weight: 250;" class="text-lg">Weight 250: Custom Variable Weight Precision Test</p>
                <p style="font-weight: 450;" class="text-lg">Weight 450: Custom Variable Weight Precision Test</p>
                <p style="font-weight: 550;" class="text-lg">Weight 550: Custom Variable Weight Precision Test</p>
                <p style="font-weight: 650;" class="text-lg">Weight 650: Custom Variable Weight Precision Test</p>
                <p style="font-weight: 850;" class="text-lg">Weight 850: Custom Variable Weight Precision Test</p>
            </div>
        </section>

        <!-- 3. Tailwind Font Sizes Test -->
        <section class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 space-y-4">
            <h2 class="text-xl font-bold text-blue-600 border-b pb-2">3. Font Sizes Scale Test</h2>
            <div class="space-y-3 overflow-x-auto">
                <p class="text-xs">text-xs (12px) - Google Sans Type Scale Test</p>
                <p class="text-sm">text-sm (14px) - Google Sans Type Scale Test</p>
                <p class="text-base">text-base (16px) - Google Sans Type Scale Test</p>
                <p class="text-lg">text-lg (18px) - Google Sans Type Scale Test</p>
                <p class="text-xl">text-xl (20px) - Google Sans Type Scale Test</p>
                <p class="text-2xl font-semibold">text-2xl (24px) - Google Sans Type Scale Test</p>
                <p class="text-3xl font-semibold">text-3xl (30px) - Google Sans Type Scale Test</p>
                <p class="text-4xl font-bold">text-4xl (36px) - Google Sans</p>
                <p class="text-5xl font-extrabold">text-5xl (48px) - Google Sans</p>
            </div>
        </section>

        <!-- 4. Normal vs Italic Test -->
        <section class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 space-y-4">
            <h2 class="text-xl font-bold text-blue-600 border-b pb-2">4. Regular vs Italic Comparison</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <h3 class="font-bold text-sm text-gray-400 uppercase">Regular Style</h3>
                    <p class="font-normal text-base">Regular Text: Built for performance and modern web standards.</p>
                    <p class="font-medium text-base">Medium Text: Perfect for subheadings and card titles.</p>
                    <p class="font-bold text-base">Bold Text: Strong and impactful visual representation.</p>
                </div>
                <div class="space-y-2">
                    <h3 class="font-bold text-sm text-gray-400 uppercase">Italic Style</h3>
                    <p class="font-normal italic text-base">Italic Text: Built for performance and modern web standards.
                    </p>
                    <p class="font-medium italic text-base">Italic Medium: Perfect for subheadings and card titles.</p>
                    <p class="font-bold italic text-base">Italic Bold: Strong and impactful visual representation.</p>
                </div>
            </div>
        </section>

        <!-- 5. Multilingual Character & Currency Test -->
        <section class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 space-y-4">
            <h2 class="text-xl font-bold text-blue-600 border-b pb-2">5. Multilingual & Currency Glyph Support</h2>

            <div class="space-y-4">
                <div>
                    <span
                        class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded mb-1">English</span>
                    <p class="text-base">The quick brown fox jumps over the lazy dog. 1234567890</p>
                </div>

                <div>
                    <span
                        class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded mb-1">Spanish
                        (Español)</span>
                    <p class="text-base">El veloz murciélago hindú comía feliz cardo y escabche. ¡Hola! ¿Cómo estás? Año
                        2026.</p>
                </div>

                <div>
                    <span
                        class="inline-block px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded mb-1">French
                        (Français)</span>
                    <p class="text-base">Voix ambiguë d'un cœur qui au zéphyr préfère les jattes de kiwi. C'est l'été à
                        Paris, où est le cœur ?</p>
                </div>

                <div>
                    <span
                        class="inline-block px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded mb-1">Currencies
                        & Symbols</span>
                    <p class="text-xl font-semibold">$99.99 (USD/CAD/MXN) &nbsp;&bull;&nbsp; €49.50 (EUR)
                        &nbsp;&bull;&nbsp; £85.00 (GBP) &nbsp;&bull;&nbsp; 120 CHF &nbsp;&bull;&nbsp; 150 SEK</p>
                </div>
            </div>
        </section>

        <div x-data x-init="const animate = () => gsap.from($el, {
            opacity: 0,
            y: 50,
            duration: 1,
            scrollTrigger: {
                trigger: $el,
                start: 'top 80%'
            }
        });
        
        window.gsap ? animate() : window.addEventListener('gsap-ready', animate, { once: true });" class="p-6 bg-white rounded-xl shadow-md">
            <div class="flex items-center gap-3">
                <x-lucide-sparkles class="w-6 h-6 text-yellow-500" />
                <h3 class="text-lg font-bold">Optimized Card Title</h3>
            </div>
            <p class="text-gray-600 mt-2">Smooth GSAP animation synced with Lenis scroll!</p>
        </div>


    </main>

    <footer class="max-w-5xl mx-auto text-center text-xs text-gray-400 pt-6">
        Font file loaded: Google Sans Variable Multilingual WOFF2 (~57KB)
    </footer>

</body>

</html>
