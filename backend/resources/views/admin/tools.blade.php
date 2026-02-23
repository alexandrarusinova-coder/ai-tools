@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-10">
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-2">Модерация на инструменти</h1>
        <p class="text-slate-600">Тук виждаш всички инструменти, които чакат одобрение (<span class="font-semibold">pending</span>).</p>
    </div>

    @if(session('status'))
        <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if($tools->isEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 text-center text-slate-500">
            Няма инструменти за модерация в момента.
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Инструмент</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide hidden sm:table-cell">Категории</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide hidden md:table-cell">Тагове</th>
                        <th class="px-5 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wide">Действия</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach($tools as $tool)
                        <tr>
                            <td class="px-5 py-4 align-top">
                                <div class="flex flex-col">
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-slate-900">{{ $tool->name }}</span>
                                        @if($tool->link)
                                            <a href="{{ $tool->link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center text-xs text-indigo-600 hover:text-indigo-700">
                                                отвори
                                                <svg class="w-3 h-3 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 3h7m0 0v7m0-7L10 14"/></svg>
                                            </a>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-xs text-slate-500 line-clamp-2">{{ $tool->description }}</p>
                                </div>
                            </td>
                            <td class="px-5 py-4 align-top hidden sm:table-cell">
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($tool->categories as $cat)
                                        <span class="inline-flex px-2 py-0.5 text-xs rounded-full bg-slate-100 text-slate-700">{{ $cat->name }}</span>
                                    @empty
                                        <span class="text-xs text-slate-400">Без категория</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-5 py-4 align-top hidden md:table-cell">
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($tool->tags as $tag)
                                        <span class="inline-flex px-2 py-0.5 text-xs rounded-full bg-slate-50 text-slate-600">#{{ $tag->name }}</span>
                                    @empty
                                        <span class="text-xs text-slate-400">Без тагове</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-5 py-4 align-top">
                                <div class="flex flex-row flex-wrap justify-end items-center gap-2">
                                    <form method="POST" action="{{ route('admin.tools.approve', $tool) }}" class="inline-block">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white transition-colors">
                                            Одобри
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.tools.reject', $tool) }}" class="inline-block ml-2">
                                        @csrf
                                        <button type="submit" class="bg-rose-600 text-white px-4 py-2 rounded-lg ml-2 font-semibold" style="background-color: #e11d48 !important; color: #ffffff !important;">
                                            Откажи
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

