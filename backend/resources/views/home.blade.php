@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Welcome --}}
    <div class="mb-8 py-6 px-6 bg-slate-800 rounded-2xl shadow-lg text-white">
        @php
            $userName = Auth::user()->name;
            $lastChar = mb_substr($userName, -1);
            $greeting = ($lastChar === 'а' || $lastChar === 'я') ? 'Добре дошла' : 'Добре дошъл';
        @endphp
        <h1 class="text-2xl sm:text-3xl font-bold mb-1">{{ $greeting }}, {{ $userName }}!</h1>
        <p class="text-slate-300">Роля: <span class="font-semibold text-indigo-400">{{ Auth::user()->role }}</span></p>
        @if(Auth::user()->role === 'owner' || Auth::user()->role === 'admin')
            <a href="{{ url('/add-tool') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg shadow-indigo-500/30 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2 focus:ring-offset-slate-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Добави AI инструмент
            </a>
        @endif
    </div>

    {{-- Stats Cards (admin only) --}}
    @if((Auth::user()->role === 'owner' || Auth::user()->role === 'admin') && isset($stats))
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-2xl overflow-hidden shadow-xl border-t-2 border-blue-500">
            <div class="p-6 flex items-center gap-4">
                <div class="p-3 rounded-xl bg-blue-100 text-blue-600">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Инструменти</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $stats['tools_count'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl overflow-hidden shadow-xl border-t-2 border-violet-500">
            <div class="p-6 flex items-center gap-4">
                <div class="p-3 rounded-xl bg-violet-100 text-violet-600">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Категории</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $stats['categories_count'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl overflow-hidden shadow-xl border-t-2 border-emerald-500">
            <div class="p-6 flex items-center gap-4">
                <div class="p-3 rounded-xl bg-emerald-100 text-emerald-600">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Потребители</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $stats['users_count'] }}</p>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Pie Chart: Инструменти по категории --}}
    @if(isset($categoryToolsCount) && count($categoryToolsCount) > 0 && collect($categoryToolsCount)->sum('count') > 0)
    <section class="mb-8">
        <div class="max-w-xs mx-auto">
            <h2 class="text-base font-semibold text-slate-700 mb-3 text-center">Инструменти по категории</h2>
            <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-4">
                <canvas id="categoryChart" class="w-full" style="max-height: 240px;" aria-label="Графика на разпределението на инструменти по категории"></canvas>
            </div>
        </div>
    </section>
    @endif

    {{-- Filters --}}
    <section class="mb-6">
        <form id="tools-filter-form" method="GET" action="{{ route('home') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="lg:col-span-2">
                <input type="text" id="search-input" name="search" value="{{ request('search') }}" placeholder="Търси по име, описание или таг..."
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    autocomplete="off">
            </div>
            <div>
                <select name="category" id="filter-category" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Всички категории</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="role" id="filter-role" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">Всички роли</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->id }}" {{ request('role') == $r->id ? 'selected' : '' }}>{{ $r->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-stretch">
                <button type="submit" class="w-full px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Филтрирай
                </button>
            </div>
        </form>
    </section>

    {{-- Tool Grid --}}
    <h2 class="text-xl font-bold text-slate-900 mb-4">AI Инструменти</h2>
    @if($tools->isEmpty())
        <p class="text-slate-600 py-12 text-center bg-white rounded-2xl shadow-lg border border-slate-200/80">Все още няма добавени инструменти.</p>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            @foreach($tools as $tool)
                <article class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden flex flex-col transition-all duration-300 hover:scale-105 hover:border-indigo-400 hover:shadow-2xl">
                    {{-- Снимка или placeholder – кликаема, отваря страницата на инструмента --}}
                    <a href="{{ $tool->link }}" target="_blank" rel="noopener noreferrer" class="block aspect-video bg-slate-100 overflow-hidden rounded-t-2xl group">
                        @if($tool->image_url)
                            <img src="{{ $tool->image_url }}" alt="{{ $tool->name }}" loading="lazy" decoding="async" class="w-full h-full object-cover transition-all duration-300 group-hover:scale-105 group-hover:opacity-90">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 transition-all duration-300 group-hover:bg-slate-200">
                                <svg class="w-20 h-20 text-slate-400 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </a>
                    <div class="p-5 flex flex-col">
                        <h3 class="text-lg font-bold text-slate-900 mb-2 line-clamp-2">{{ $tool->name }}</h3>
                        <p class="text-sm text-slate-600 mb-3 line-clamp-2">{{ Str::limit($tool->description, 120) }}</p>
                        <div class="flex items-center gap-1.5 mb-3 text-amber-500 text-sm font-medium">
                            <span aria-hidden="true">⭐</span>
                            <span>{{ $tool->average_rating > 0 ? number_format($tool->average_rating, 1) : '—' }}</span>
                        </div>
                        {{-- Badges за категории --}}
                        @if($tool->categories->isNotEmpty())
                            <div class="flex flex-wrap gap-2 mb-3">
                                @foreach($tool->categories as $cat)
                                    <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-700">{{ $cat->name }}</span>
                                @endforeach
                            </div>
                        @endif
                        @if($tool->tags->isNotEmpty())
                            <div class="flex flex-wrap gap-1.5 mb-3">
                                @foreach($tool->tags->take(3) as $tag)
                                    <span class="px-2 py-0.5 text-xs font-medium rounded-full bg-slate-100 text-slate-600">{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        @endif
                        @if(Auth::user()->role === 'owner' || Auth::user()->role === 'admin')
                        <div class="flex flex-wrap items-center gap-2 pt-4 border-t border-slate-100">
                                <a href="{{ route('tools.edit', $tool) }}" class="inline-flex items-center gap-2 px-3 py-2.5 text-slate-700 hover:bg-slate-100 hover:text-slate-900 font-medium rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Редактирай
                                </a>
                                <form id="delete-form-{{ $tool->id }}" action="{{ route('tools.destroy', $tool) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <button type="button" data-delete-tool="{{ $tool->id }}" data-tool-name="{{ e($tool->name) }}" class="delete-tool-btn inline-flex items-center gap-2 px-3 py-2.5 text-red-600 hover:bg-red-50 hover:text-red-700 font-medium rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Изтрий
                                </button>
                        </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>

{{-- Chart.js: Pie chart за категории --}}
@if(isset($categoryToolsCount) && count($categoryToolsCount) > 0 && collect($categoryToolsCount)->sum('count') > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function() {
    const data = @json($categoryToolsCount);
    const labels = data.map(d => d.name);
    const counts = data.map(d => d.count);
    const colors = [
        '#6366f1', '#8b5cf6', '#a855f7', '#d946ef', '#ec4899',
        '#f43f5e', '#f97316', '#eab308', '#22c55e', '#14b8a6', '#06b6d4', '#3b82f6'
    ];
    const ctx = document.getElementById('categoryChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: counts,
                    backgroundColor: colors.slice(0, data.length),
                    borderColor: '#ffffff',
                    borderWidth: 2,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                aspectRatio: 1.2,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 12, usePointStyle: true }
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ctx.label + ': ' + ctx.raw + ' инструмента'
                        }
                    }
                }
            }
        });
    }
})();
</script>
@endif

{{-- Live search: автоматично филтриране при въвеждане --}}
<script>
(function() {
    const form = document.getElementById('tools-filter-form');
    const searchInput = document.getElementById('search-input');
    const categorySelect = document.getElementById('filter-category');
    const roleSelect = document.getElementById('filter-role');

    if (!form || !searchInput) return;

    let debounceTimer = null;
    const DEBOUNCE_MS = 320;

    function submitForm() {
        form.submit();
    }

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(submitForm, DEBOUNCE_MS);
    });

    if (categorySelect) categorySelect.addEventListener('change', submitForm);
    if (roleSelect) roleSelect.addEventListener('change', submitForm);
})();
</script>

{{-- Delete confirmation Modal --}}
@if((Auth::user()->role === 'owner' || Auth::user()->role === 'admin') && !$tools->isEmpty())
<div id="delete-modal" class="fixed inset-0 z-[90] hidden" aria-modal="true" role="dialog" aria-labelledby="delete-modal-title">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" id="delete-modal-backdrop"></div>
    <div class="fixed inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md p-6 transform transition-all" id="delete-modal-content">
            <h2 id="delete-modal-title" class="text-lg font-bold text-slate-900 mb-4">Сигурни ли сте?</h2>
            <div class="flex gap-3 justify-end">
                <button type="button" id="delete-modal-cancel" class="px-4 py-2.5 rounded-xl font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">Отказ</button>
                <button type="button" id="delete-modal-confirm" class="px-4 py-2.5 rounded-xl font-semibold text-white bg-red-600 hover:bg-red-700 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">Да, изтрий</button>
            </div>
        </div>
    </div>
</div>
<script>
(function() {
    const modal = document.getElementById('delete-modal');
    const backdrop = document.getElementById('delete-modal-backdrop');
    const cancelBtn = document.getElementById('delete-modal-cancel');
    const confirmBtn = document.getElementById('delete-modal-confirm');
    let pendingFormId = null;

    function openModal(formId) {
        pendingFormId = formId;
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            cancelBtn?.focus();
        }
    }

    function closeModal() {
        pendingFormId = null;
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
    }

    function confirmDelete() {
        if (pendingFormId) {
            const form = document.getElementById('delete-form-' + pendingFormId);
            if (form) form.submit();
        }
        closeModal();
    }

    document.querySelectorAll('.delete-tool-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            openModal(this.getAttribute('data-delete-tool'));
        });
    });
    cancelBtn?.addEventListener('click', closeModal);
    backdrop?.addEventListener('click', closeModal);
    confirmBtn?.addEventListener('click', confirmDelete);
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeModal();
    });
})();
</script>
@endif
@endsection
