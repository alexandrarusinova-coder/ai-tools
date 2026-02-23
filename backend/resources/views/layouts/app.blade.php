<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Plus+Jakarta+Sans:400,500,600,700" rel="stylesheet">
    @php
        $css = $js = null;
        $manifestPath = public_path('build/manifest.json');
        if (file_exists($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            $css = $manifest['resources/css/app.css']['file'] ?? null;
            $js = $manifest['resources/js/app.js']['file'] ?? null;
        }
    @endphp
    @if(!empty($css))
        <link rel="stylesheet" href="{{ asset('build/' . $css) }}">
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    @if(!empty($js))
        <script type="module" src="{{ asset('build/' . $js) }}"></script>
    @endif
</head>
<body class="bg-slate-100 text-slate-900 font-sans antialiased" style="font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;">
    {{-- Toast container (top-right) --}}
    <div id="toast-container" class="fixed top-4 right-4 z-[100] flex flex-col gap-2 pointer-events-none max-w-sm w-full" aria-live="polite"></div>

    <div class="flex min-h-screen">
        @php
            $isAdmin = Auth::check() && in_array(Auth::user()->role ?? '', ['owner', 'admin']);
            $navLink = 'flex items-center gap-4 px-4 py-3 rounded-lg text-slate-400 hover:bg-white/5 hover:text-white transition-all duration-200 [&_svg]:text-indigo-400';
            $navLinkActive = 'flex items-center gap-4 px-4 py-3 rounded-lg bg-indigo-600 text-white font-medium border-l-4 border-violet-400 transition-all duration-200 [&_svg]:text-white';
        @endphp
        {{-- Sidebar – наситено тъмен фон (!important), без граници --}}
        <aside class="sidebar-dark hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 shadow-2xl" style="background-color: #0f172a !important;" aria-label="Странично меню">
            <div class="flex items-center h-16 px-6">
                <a href="{{ route('home') }}" class="text-xl font-bold text-white tracking-tight hover:text-indigo-300 transition-colors">{{ config('app.name', 'Laravel') }}</a>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
                @auth
                    @if($isAdmin)
                        {{-- Admin: Dashboard, Tools, Add Tool, Users --}}
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? $navLinkActive : $navLink }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            Dashboard
                        </a>
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? $navLinkActive : $navLink }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Tools
                        </a>
                        <a href="{{ url('/add-tool') }}" class="{{ request()->is('add-tool') ? $navLinkActive : $navLink }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add Tool
                        </a>
                        @if(Auth::user()->role === 'owner')
                        <a href="{{ route('admin.tools') }}" class="{{ request()->routeIs('admin.tools*') ? $navLinkActive : $navLink }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/></svg>
                            Модерация
                        </a>
                        <a href="{{ route('admin.activity_logs') }}" class="{{ request()->routeIs('admin.activity_logs') ? $navLinkActive : $navLink }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            Одит лог
                        </a>
                        @endif
                        <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? $navLinkActive : $navLink }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            Users
                        </a>
                    @else
                        {{-- Regular user: Tools, Add Tool, Profile --}}
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? $navLinkActive : $navLink }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Tools
                        </a>
                        <a href="{{ url('/add-tool') }}" class="{{ request()->is('add-tool*') ? $navLinkActive : $navLink }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add Tool
                        </a>
                        <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? $navLinkActive : $navLink }}">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profile
                        </a>
                    @endif
                @endauth
                @guest
                    <a href="{{ route('login') }}" class="flex items-center gap-4 px-4 py-3 rounded-lg text-slate-400 hover:bg-white/5 hover:text-white transition-all duration-200">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        Вход
                    </a>
                    <a href="{{ route('register') }}" class="flex items-center gap-4 px-4 py-3 rounded-lg text-slate-400 hover:bg-white/5 hover:text-white transition-all duration-200">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        Регистрация
                    </a>
                @endguest
            </nav>
            @auth
            <div class="p-4 relative" id="user-dropdown-sidebar">
                <button type="button" id="user-dropdown-sidebar-btn" class="w-full flex items-center gap-3 px-4 py-2 rounded-xl text-left hover:bg-slate-700/60 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-slate-800" aria-expanded="false" aria-haspopup="true" aria-controls="user-dropdown-sidebar-menu">
                    <div class="w-9 h-9 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold flex-shrink-0">{{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</div>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ Auth::user()->role }}</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-400 flex-shrink-0 transition-transform" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" d="M6 9l6 6 6-6"/></svg>
                </button>
                <div id="user-dropdown-sidebar-menu" class="hidden absolute bottom-full left-4 right-4 mb-2 py-1 bg-slate-700 rounded-xl shadow-xl border border-slate-600/50" onclick="event.stopPropagation()">
                    <a href="{{ route('profile') }}" class="flex items-center gap-2 px-4 py-2.5 text-slate-300 hover:bg-slate-600 hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Профил
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2 px-4 py-2.5 text-slate-300 hover:bg-red-600/20 hover:text-red-300 transition-colors text-left">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            Изход
                        </button>
                    </form>
                </div>
            </div>
            @endauth
        </aside>

        {{-- Main content + Top bar --}}
        <div class="flex-1 flex flex-col lg:pl-64 min-w-0 pt-14 sm:pt-16">
            {{-- Top bar: glassmorphism, фиксирана най-отгоре --}}
            <header class="fixed top-0 right-0 left-0 lg:left-64 z-40 flex h-14 sm:h-16 items-center gap-3 sm:gap-4 px-4 sm:px-6 lg:px-8 bg-white/70 backdrop-blur-md">
                <button id="mobile-menu-btn" type="button" class="lg:hidden flex-shrink-0 flex items-center justify-center w-10 h-10 rounded-xl text-slate-600 hover:bg-slate-100 hover:text-indigo-600 transition-colors -ml-1" aria-label="Отвори меню" aria-expanded="false" aria-controls="mobile-menu">
                    {{-- Lucide Menu icon (3 lines) --}}
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                </button>
                <a href="{{ route('home') }}" class="lg:hidden text-lg sm:text-xl font-bold text-slate-900 truncate hover:text-indigo-600 transition-colors">{{ config('app.name', 'Laravel') }}</a>
                <div class="flex-1 min-w-0"></div>
                @guest
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center justify-center px-4 sm:px-5 py-2.5 border-2 border-indigo-600 text-indigo-600 hover:bg-indigo-600 hover:text-white font-semibold rounded-2xl transition-all duration-200">Вход</a>
                    <a href="{{ route('register') }}" class="flex-shrink-0 px-4 sm:px-5 py-2.5 border-2 border-indigo-600 text-indigo-600 hover:bg-indigo-600 hover:text-white font-semibold rounded-2xl transition-all duration-200">Регистрация</a>
                @endguest
            </header>

            {{-- Mobile menu overlay - slide from left --}}
            <div id="mobile-menu" class="fixed inset-0 z-50 lg:hidden pointer-events-none opacity-0 transition-opacity duration-300 ease-out" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Навигационно меню">
                <div id="mobile-menu-backdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" aria-hidden="true"></div>
                <div id="mobile-menu-panel" class="fixed inset-y-0 left-0 w-72 max-w-[85vw] bg-slate-800 shadow-2xl border-r border-slate-700/80 transform -translate-x-full transition-transform duration-300 ease-out will-change-transform">
                    <div class="flex items-center justify-between h-14 sm:h-16 px-4 sm:px-6 border-b border-slate-700/80">
                        <span class="font-bold text-white text-base sm:text-lg">Меню</span>
                        <button id="mobile-menu-close" type="button" class="flex items-center justify-center w-10 h-10 rounded-xl text-slate-400 hover:text-white hover:bg-slate-700 transition-colors" aria-label="Затвори меню">
                            {{-- Lucide X icon --}}
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        </button>
                    </div>
                    <nav class="p-4 space-y-0.5" data-mobile-menu-nav>
                        @auth
                            @if($isAdmin)
                                <a href="{{ route('home') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-700 hover:text-white transition-all">Dashboard</a>
                                <a href="{{ route('home') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-700 hover:text-white transition-all">Tools</a>
                                <a href="{{ url('/add-tool') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-700 hover:text-white transition-all">Add Tool</a>
                                @if(Auth::user()->role === 'owner')
                                    <a href="{{ route('admin.tools') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-700 hover:text-white transition-all">Модерация</a>
                                    <a href="{{ route('admin.activity_logs') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-700 hover:text-white transition-all">Одит лог</a>
                                @endif
                                <a href="{{ route('users.index') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-700 hover:text-white transition-all">Users</a>
                            @else
                                <a href="{{ route('home') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-700 hover:text-white transition-all">Tools</a>
                                <a href="{{ url('/add-tool') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-700 hover:text-white transition-all">Add Tool</a>
                                <a href="{{ route('profile') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-700 hover:text-white transition-all">Profile</a>
                            @endif
                            <div class="pt-4 mt-4 border-t border-slate-700">
                                <p class="px-4 py-2 text-xs font-medium text-slate-500 uppercase">Акаунт</p>
                                <a href="{{ route('profile') }}" class="flex items-center gap-2 px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-700 hover:text-white transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    Профил
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-4 py-3 rounded-xl text-slate-300 hover:bg-red-600/20 hover:text-red-300 transition-colors text-left">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Изход
                                    </button>
                                </form>
                            </div>
                        @endauth
                        @guest
                            <a href="{{ route('login') }}" class="block px-4 py-3 rounded-xl text-slate-300 hover:bg-slate-700 hover:text-white transition-all">Вход</a>
                            <a href="{{ route('register') }}" class="block px-4 py-3 rounded-xl text-indigo-400 hover:bg-indigo-600/20 hover:text-white transition-all">Регистрация</a>
                        @endguest
                    </nav>
                </div>
            </div>

            <main class="flex-1 p-4 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (function() {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const panel = document.getElementById('mobile-menu-panel');
            const close = document.getElementById('mobile-menu-close');
            const backdrop = document.getElementById('mobile-menu-backdrop');

            function openMenu() {
                if (!menu) return;
                menu.classList.remove('opacity-0', 'pointer-events-none');
                menu.classList.add('opacity-100', 'pointer-events-auto');
                menu.setAttribute('aria-hidden', 'false');
                if (panel) panel.classList.remove('-translate-x-full');
                if (btn) btn.setAttribute('aria-expanded', 'true');
                document.body.style.overflow = 'hidden';
            }

            function closeMenu() {
                if (!menu) return;
                if (panel) panel.classList.add('-translate-x-full');
                menu.classList.remove('opacity-100', 'pointer-events-auto');
                menu.classList.add('opacity-0', 'pointer-events-none');
                menu.setAttribute('aria-hidden', 'true');
                if (btn) btn.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }

            btn?.addEventListener('click', function(e) { e.preventDefault(); openMenu(); });
            close?.addEventListener('click', closeMenu);
            backdrop?.addEventListener('click', closeMenu);

            document.querySelectorAll('[data-mobile-menu-nav] a').forEach(function(link) {
                link.addEventListener('click', closeMenu);
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && menu && menu.classList.contains('opacity-100')) closeMenu();
            });

            // User dropdown (sidebar)
            const userBtn = document.getElementById('user-dropdown-sidebar-btn');
            const userMenu = document.getElementById('user-dropdown-sidebar-menu');
            if (userBtn && userMenu) {
                userBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const open = userMenu.classList.toggle('hidden');
                    userBtn.setAttribute('aria-expanded', !open);
                });
                document.addEventListener('click', function() {
                    userMenu.classList.add('hidden');
                    userBtn?.setAttribute('aria-expanded', 'false');
                });
            }
        })();

        // Toast (green success)
        window.showToast = function(message) {
            const container = document.getElementById('toast-container');
            if (!container) return;
            const toast = document.createElement('div');
            toast.className = 'pointer-events-auto px-4 py-3 bg-emerald-600 text-white font-medium rounded-xl shadow-lg border border-emerald-500/50 animate-[slideIn_0.3s_ease-out]';
            toast.textContent = message;
            container.appendChild(toast);
            setTimeout(function() {
                toast.classList.add('opacity-0', 'transition-opacity', 'duration-300');
                setTimeout(function() { toast.remove(); }, 300);
            }, 4000);
        };
        @if(session('status'))
        document.addEventListener('DOMContentLoaded', function() { showToast('{{ addslashes(session('status')) }}'); });
        @endif
    </script>
    <style>
        @keyframes slideIn { from { opacity: 0; transform: translateX(1rem); } to { opacity: 1; transform: translateX(0); } }
    </style>
</body>
</html>
