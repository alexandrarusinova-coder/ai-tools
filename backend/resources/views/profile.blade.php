@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-8 text-center">
        {{-- Аватар w-24 h-24 --}}
        <div class="flex justify-center mb-6">
            <div class="w-24 h-24 rounded-full bg-slate-200 text-slate-600 text-2xl font-bold flex items-center justify-center border-2 border-slate-300" aria-hidden="true">
                {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
            </div>
        </div>

        <h1 class="text-xl font-bold text-slate-900 mb-6 sr-only">Потребителски профил</h1>

        {{-- Информация в една чиста карта --}}
        <div class="space-y-4 text-left max-w-sm mx-auto">
            <div class="flex items-center gap-3 py-2 border-b border-slate-100">
                <svg class="w-5 h-5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <div>
                    <p class="text-xs font-medium text-slate-500">Име</p>
                    <p class="text-base font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 py-2 border-b border-slate-100">
                <svg class="w-5 h-5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <div>
                    <p class="text-xs font-medium text-slate-500">Емейл</p>
                    <p class="text-base font-semibold text-slate-900">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 py-2">
                <svg class="w-5 h-5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <div>
                    <p class="text-xs font-medium text-slate-500">Роля</p>
                    <p class="text-base font-semibold text-indigo-600">{{ Auth::user()->role }}</p>
                </div>
            </div>
        </div>

        {{-- Бутони --}}
        <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('password.request') }}"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-slate-700 hover:bg-slate-600 active:bg-slate-500 text-white font-semibold rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
                Промяна на парола
            </a>
            <a href="{{ route('home') }}"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Към Табло
            </a>
        </div>
    </div>
</div>
@endsection
