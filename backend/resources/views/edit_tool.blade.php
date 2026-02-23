@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-100 bg-slate-50">
            <h1 class="text-2xl font-bold text-slate-900">✏️ Редактирай инструмент</h1>
        </div>

        <form method="POST" action="{{ route('tools.update', $tool) }}" enctype="multipart/form-data" class="p-8">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Име на инструмента</label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $tool->name) }}"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                </div>

                <div>
                    <label for="link" class="block text-sm font-semibold text-slate-700 mb-2">Линк към сайта</label>
                    <input type="url" name="link" id="link" required value="{{ old('link', $tool->link) }}"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                </div>

                <div>
                    <label for="documentation_link" class="block text-sm font-semibold text-slate-700 mb-2">Линк към документация <span class="text-slate-400 font-normal">(Опционално)</span></label>
                    <input type="url" name="documentation_link" id="documentation_link" value="{{ old('documentation_link', $tool->documentation_link) }}"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                </div>

                <div>
                    <label for="image" class="block text-sm font-semibold text-slate-700 mb-2">Снимка</label>
                    @if($tool->image_url)
                        <div class="mb-3 p-3 rounded-xl border border-slate-200 bg-slate-50 inline-block">
                            <img src="{{ $tool->image_url }}" alt="{{ $tool->name }}" class="h-24 object-cover rounded-lg">
                            <p class="mt-1 text-xs text-slate-500">Текуща снимка. Изберете нова по-долу, за да я замените.</p>
                        </div>
                    @endif
                    <input type="file" name="image" id="image" accept="image/*"
                        class="w-full px-4 py-3 rounded-xl border border-dashed border-slate-300 bg-slate-50 text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-600 file:text-white file:font-semibold hover:file:bg-indigo-500 file:cursor-pointer focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors">
                    <p class="mt-1.5 text-sm text-slate-500">PNG, JPG, WebP до 20MB. Оставете празно, за да запазите текущата.</p>
                </div>

                <div>
                    <label for="categorySelect" class="block text-sm font-semibold text-slate-700 mb-2">Категория</label>
                    <select id="categorySelect" name="categories[]" multiple
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $tool->categories->contains('id', $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1.5 text-sm text-slate-500">Задръж Ctrl за да избереш повече от една.</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-3">Подходящи Роли</label>
                    <div id="rolesContainer" class="p-4 rounded-xl border border-slate-300 bg-slate-50 space-y-2">
                        @foreach($roles as $role)
                            <label class="flex items-center gap-2 cursor-pointer p-2 rounded-lg hover:bg-slate-100 transition-colors">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" {{ $tool->roles->contains('id', $role->id) ? 'checked' : '' }}>
                                <span class="text-slate-700">{{ $role->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="tags" class="block text-sm font-semibold text-slate-700 mb-2">Тагове</label>
                    <input type="text" name="tags" id="tags" placeholder="chatgpt, llm, openai (разделени със запетая)" value="{{ old('tags', $tool->tags->pluck('name')->join(', ')) }}"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">Описание</label>
                    <textarea name="description" id="description" rows="3" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors resize-none">{{ old('description', $tool->description) }}</textarea>
                </div>

                <div>
                    <label for="how_to_use" class="block text-sm font-semibold text-slate-700 mb-2">Как се използва?</label>
                    <textarea name="how_to_use" id="how_to_use" rows="3" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors resize-none">{{ old('how_to_use', $tool->how_to_use) }}</textarea>
                </div>

                <div>
                    <label for="real_examples" class="block text-sm font-semibold text-slate-700 mb-2">Реални примери <span class="text-slate-400 font-normal">(Опционално)</span></label>
                    <textarea name="real_examples" id="real_examples" rows="2"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors resize-none">{{ old('real_examples', $tool->real_examples) }}</textarea>
                </div>

                <div class="pt-4 flex gap-3">
                    <a href="{{ route('home') }}" class="flex-1 py-3 px-6 border border-slate-300 text-slate-700 font-semibold rounded-xl hover:bg-slate-50 transition-colors text-center focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2">
                        Отказ
                    </a>
                    <button type="submit"
                        class="flex-1 py-4 px-6 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white text-lg font-bold rounded-xl transition-colors shadow-lg shadow-indigo-600/25 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Запази промените
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
