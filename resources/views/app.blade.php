<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        // Resolve the active theme (from the admin "Theme" page) to CSS
        // variables so every page renders with the chosen colors before
        // any JavaScript runs. Falls back to the Ember defaults.
        use App\Models\Theme;
        use Illuminate\Support\Facades\Schema;

        $theme = Schema::hasTable('themes') ? Theme::active() : null;
        $themeVars = $theme?->cssVariables() ?? [
            '--ink' => '5 5 5',
            '--ink-soft' => '17 17 17',
            '--ink-card' => '23 23 23',
            '--ink-border' => '38 38 38',
            '--accent-300' => '253 186 116',
            '--accent-400' => '251 146 60',
            '--accent-500' => '249 115 22',
            '--accent-600' => '234 88 12',
        ];
        $accentHex = $theme?->accent_500 ?? '#f97316';
        $accentHexEncoded = str_replace('#', '%23', $accentHex);
        $inkHex = $theme?->ink ?? '#050505';
        $inkHexEncoded = str_replace('#', '%23', $inkHex);
    @endphp

    <!-- Primary SEO -->
    <title inertia>John Lee Calulut — Frontend / Backend Developer</title>
    <meta name="description" content="John Lee Calulut — Frontend and Backend Developer specializing in Laravel, Vue.js and modern responsive web applications.">
    <meta name="keywords" content="John Lee Calulut, Laravel Developer, Vue.js Developer, PHP, JavaScript, Tailwind CSS, MySQL, Full-Stack Developer, Web Developer, Portfolio">
    <meta name="author" content="John Lee Liberato Calulut">
    <meta name="theme-color" content="{{ $accentHex }}">
    <link rel="canonical" href="{{ url('/') }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="John Lee Calulut — Portfolio">
    <meta property="og:title" content="John Lee Calulut — Frontend / Backend Developer">
    <meta property="og:description" content="Frontend and Backend Developer specializing in Laravel, Vue.js and modern responsive web applications.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:locale" content="en_US">
    <meta property="og:image" content="{{ url('/images/og-image.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="John Lee Calulut — Frontend / Backend Developer">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="John Lee Calulut — Frontend / Backend Developer">
    <meta name="twitter:description" content="Frontend and Backend Developer specializing in Laravel, Vue.js and modern responsive web applications.">
    <meta name="twitter:image" content="{{ url('/images/og-image.png') }}">
    <meta name="twitter:image:alt" content="John Lee Calulut — Frontend / Backend Developer">

    <!-- Structured data -->
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => 'John Lee Liberato Calulut',
            'jobTitle' => 'Frontend / Backend Developer',
            'url' => url('/'),
            'email' => 'mailto:calulut.jlee@gmail.com',
            'image' => url('/images/og-image.png'),
            'sameAs' => [
                'https://github.com/JLee-Calulut',
                'https://www.linkedin.com/in/john-lee-calulut-7b7222437/',
            ],
            'knowsAbout' => ['Laravel', 'Vue.js', 'PHP', 'JavaScript', 'Tailwind CSS', 'MySQL', 'REST APIs'],
        ], JSON_UNESCAPED_SLASHES) !!}
    </script>

    <!-- Favicon: "JC" monogram in the active accent color -->
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='{{ $accentHexEncoded }}'/%3E%3Ctext x='32' y='42' font-family='monospace' font-size='26' font-weight='700' text-anchor='middle' fill='{{ $inkHexEncoded }}'%3EJC%3C/text%3E%3C/svg%3E">

    <!-- Fonts (graceful fallback to system stack when offline) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead

    {{-- Active theme colors. Uses `html:root` so it always wins over the
         static `:root` fallback compiled into app.css. --}}
    <style id="portfolio-theme">
        html:root {
            @foreach ($themeVars as $name => $value)
                {{ $name }}: {{ $value }};
            @endforeach
        }
    </style>
</head>
<body class="font-sans antialiased">
    @inertia
</body>
</html>
