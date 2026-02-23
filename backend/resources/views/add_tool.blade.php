@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-100 bg-slate-50">
            <h1 class="text-2xl font-bold text-slate-900">🚀 Добави нов AI инструмент</h1>
        </div>

        <form id="addToolForm" method="POST" action="{{ url('/add-tool') }}" enctype="multipart/form-data" class="p-8">
            @csrf

            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Име на инструмента</label>
                    <input type="text" name="name" id="name" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                </div>

                <div>
                    <label for="link" class="block text-sm font-semibold text-slate-700 mb-2">Линк към сайта</label>
                    <input type="url" name="link" id="link" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                </div>

                <div>
                    <label for="documentation_link" class="block text-sm font-semibold text-slate-700 mb-2">Линк към документация <span class="text-slate-400 font-normal">(Опционално)</span></label>
                    <input type="url" name="documentation_link" id="documentation_link"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                </div>

                <div>
                    <label for="image" class="block text-sm font-semibold text-slate-700 mb-2">Изображение / Screenshot <span class="text-slate-400 font-normal">(Опционално)</span></label>
                    <input type="file" name="image" id="image" accept="image/*"
                        class="w-full px-4 py-3 rounded-xl border border-dashed border-slate-300 bg-slate-50 text-slate-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-600 file:text-white file:font-semibold hover:file:bg-indigo-500 file:cursor-pointer focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors">
                    <p class="mt-1.5 text-sm text-slate-500">PNG, JPG, WebP до 20MB</p>
                </div>

                <div>
                    <label for="categorySelect" class="block text-sm font-semibold text-slate-700 mb-2">Категория</label>
                    <select id="categorySelect" name="categories[]" multiple
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                        <option value="">Зареждане...</option>
                    </select>
                    <p class="mt-1.5 text-sm text-slate-500">Задръж Ctrl за да избереш повече от една.</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-3">Подходящи Роли</label>
                    <div id="rolesContainer" class="p-4 rounded-xl border border-slate-300 bg-slate-50 space-y-2">
                        <span class="text-slate-500">Зареждане...</span>
                    </div>
                </div>

                <div>
                    <label for="tags" class="block text-sm font-semibold text-slate-700 mb-2">Тагове</label>
                    <input type="text" name="tags" id="tags" placeholder="chatgpt, llm, openai (разделени със запетая)"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                    <p class="mt-1.5 text-sm text-slate-500">Въведете тагове, разделени със запетая.</p>
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">Описание</label>
                    <textarea name="description" id="description" rows="3" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors resize-none"></textarea>
                </div>

                <div>
                    <label for="how_to_use" class="block text-sm font-semibold text-slate-700 mb-2">Как се използва?</label>
                    <textarea name="how_to_use" id="how_to_use" rows="3" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors resize-none"></textarea>
                </div>

                <div>
                    <label for="real_examples" class="block text-sm font-semibold text-slate-700 mb-2">Реални примери <span class="text-slate-400 font-normal">(Опционално)</span></label>
                    <textarea name="real_examples" id="real_examples" rows="2"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors resize-none"></textarea>
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full py-4 px-6 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white text-lg font-bold rounded-xl transition-colors shadow-lg shadow-indigo-600/25 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Запази Инструмента
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const baseUrl = '{{ url("") }}';

    async function loadData() {
        try {
            const catRes = await fetch(baseUrl + '/api/categories');
            const categories = await catRes.json();
            const catSelect = document.getElementById('categorySelect');
            catSelect.innerHTML = '';
            categories.forEach(cat => {
                const opt = document.createElement('option');
                opt.value = cat.id;
                opt.textContent = cat.name;
                catSelect.appendChild(opt);
            });

            const roleRes = await fetch(baseUrl + '/api/roles');
            const roles = await roleRes.json();
            const rolesDiv = document.getElementById('rolesContainer');
            rolesDiv.innerHTML = '';
            roles.forEach(role => {
                const label = document.createElement('label');
                label.className = 'flex items-center gap-2 cursor-pointer p-2 rounded-lg hover:bg-slate-100 transition-colors';
                label.innerHTML = `<input type="checkbox" name="roles[]" value="${role.id}" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"> <span class="text-slate-700">${role.name}</span>`;
                rolesDiv.appendChild(label);
            });
        } catch (err) {
            console.error(err);
            alert('Грешка при зареждане на категориите и ролите.');
        }
    }

    loadData();
</script>
@endsection
