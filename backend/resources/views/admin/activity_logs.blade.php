@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-10">
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-2">Одит лог</h1>
        <p class="text-slate-600">Последни действия с инструменти: кой какво е направил и върху кой инструмент.</p>
    </div>

    @if($logs->isEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 text-center text-slate-500">
            Все още няма записани действия.
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-md border border-slate-200 overflow-hidden">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Дата / час</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Потребител</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Действие</th>
                        <th class="px-5 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wide">Инструмент</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach($logs as $log)
                        <tr>
                            <td class="px-5 py-4 text-sm text-slate-600 whitespace-nowrap">
                                {{ $log->created_at->format('d.m.Y H:i') }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="font-medium text-slate-900">{{ $log->user?->name ?? '—' }}</span>
                                @if($log->user)
                                    <span class="text-xs text-slate-500 block">{{ $log->user->email }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @php
                                    $badge = match($log->action) {
                                        'created' => 'bg-emerald-100 text-emerald-800',
                                        'updated' => 'bg-blue-100 text-blue-800',
                                        'deleted' => 'bg-red-100 text-red-800',
                                        'approved' => 'bg-green-100 text-green-800',
                                        'rejected' => 'bg-rose-100 text-rose-800',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <span class="inline-flex px-2.5 py-1 text-xs font-semibold rounded-full {{ $badge }}">
                                    {{ $log->action_label }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="text-slate-900 font-medium">{{ $log->subject_name ?? '—' }}</span>
                                @if($log->subject_id && $log->action !== 'deleted')
                                    <a href="{{ route('tools.edit', $log->subject_id) }}" class="text-xs text-indigo-600 hover:text-indigo-700 ml-1">Редактирай</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
