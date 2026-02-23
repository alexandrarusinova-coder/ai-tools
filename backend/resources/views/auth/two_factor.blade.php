@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 p-8">
        <h1 class="text-2xl font-bold text-slate-900 mb-2">Потвърди входа</h1>
        <p class="text-sm text-slate-600 mb-6">
            Изпратихме 6-цифрен код на имейла ви
            <span class="font-semibold text-slate-900">{{ auth()->user()->email ?? '' }}</span>.
            Въведете кода по-долу, за да получите достъп до Dashboard-а.
        </p>

        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('two-factor.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="code" class="block text-sm font-semibold text-slate-700 mb-2">
                    6-цифрен код
                </label>
                <input
                    id="code"
                    type="text"
                    name="code"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    maxlength="6"
                    class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 tracking-[0.4em] text-center text-lg"
                    placeholder="●●●●●●"
                    required
                >
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    class="w-full py-3 px-6 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white text-base font-semibold rounded-xl transition-colors shadow-lg shadow-indigo-600/25 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    Потвърди кода
                </button>
            </div>
        </form>

        <p class="mt-4 text-xs text-slate-500">
            Ако не получавате имейла (например за адреси като <code>ivan@admin.local</code>),
            проверете логовете на пощата или конфигурацията на mail драйвера.
        </p>
    </div>
</div>
@endsection

