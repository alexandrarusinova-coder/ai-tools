<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AI Tool Share</title>
    @php
        $css = null;
        $manifestPath = public_path('build/manifest.json');
        if (file_exists($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            $css = $manifest['resources/css/app.css']['file'] ?? null;
        }
    @endphp
    @if(!empty($css))
        <link rel="stylesheet" href="{{ asset('build/' . $css) }}">
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-slate-100 font-sans antialiased">
    <header class="bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-4xl mx-auto px-4 py-4 flex justify-end items-center gap-3">
            <a href="{{ route('login') }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl transition-colors">Влизане</a>
            <a href="{{ route('register') }}" class="px-4 py-2.5 border-2 border-indigo-600 text-indigo-600 hover:bg-indigo-600 hover:text-white font-semibold rounded-xl transition-colors">Регистрация</a>
        </div>
    </header>
    <main class="max-w-2xl mx-auto px-4 py-16 text-center">
        <h1 class="text-3xl font-bold text-slate-900 mb-4">AI Tool Share</h1>
        <p class="text-slate-600 mb-8">Платформа за споделяне на AI инструменти в екипа. Влезте или се регистрирайте, за да добавяте инструменти.</p>
        <div class="flex justify-center gap-4">
            <a href="{{ route('login') }}" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl transition-colors">Влизане</a>
            <a href="{{ route('register') }}" class="px-6 py-3 border-2 border-indigo-600 text-indigo-600 hover:bg-indigo-600 hover:text-white font-semibold rounded-xl transition-colors">Регистрация</a>
        </div>
    </main>
</body>
</html>