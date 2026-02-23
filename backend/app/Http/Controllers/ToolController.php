<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Tag;
use App\Models\Tool;
use App\Services\AppCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ToolController extends Controller
{
    // 1. Връща само одобрени инструменти (за публичната страница и API)
    public function index(Request $request)
    {
        $query = Tool::approved()
            ->with(['categories', 'roles', 'tags'])
            ->withAvg('comments', 'rating');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('tags', fn ($q) => $q->where('tags.name', 'like', "%{$search}%"));
            });
        }
        if ($request->filled('category')) {
            $query->whereHas('categories', fn ($q) => $q->where('categories.id', $request->category));
        }
        if ($request->filled('role')) {
            $query->whereHas('roles', fn ($q) => $q->where('roles.id', $request->role));
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Един инструмент по ID (само одобрени, включва коментари и среден рейтинг).
     */
    public function show(Tool $tool)
    {
        if ($tool->status !== 'approved') {
            abort(404);
        }

        $tool->load(['categories', 'roles', 'tags', 'comments' => fn ($q) => $q->with('user:id,name')->orderBy('created_at', 'desc')]);
        $tool->loadCount('comments');
        $tool->average_rating = round((float) $tool->comments()->avg('rating'), 1);

        return response()->json($tool);
    }

    // 2. Записва нов инструмент в базата данни
    public function store(Request $request)
    {
        // Валидация - проверяваме данните
        $validated = $request->validate([
            'name' => 'required|string',
            'link' => 'required|url',
            'documentation_link' => 'nullable|url',
            'description' => 'required|string',
            'how_to_use' => 'required|string',
            'real_examples' => 'nullable|string',
            'categories' => 'nullable|array',
            'roles' => 'nullable|array',
            'tags' => 'nullable|string',
        ]);

        // Създаваме инструмента (Laravel автоматично взима само разрешените полета)
        $tool = Tool::create($request->only([
            'name', 
            'link', 
            'documentation_link', 
            'description', 
            'how_to_use', 
            'real_examples'
        ]));

        // Свързваме категориите (само ако са подадени)
        if ($request->has('categories')) {
            $tool->categories()->attach($request->categories);
        }

        // Свързваме ролите (само ако са подадени)
        if ($request->has('roles')) {
            $tool->roles()->attach($request->roles);
        }
        $this->syncTags($tool, $request->input('tags', ''));

        ActivityLog::log('created', $tool->id, $tool->name);
        AppCache::clearForToolsChange();

        return response()->json([
            'message' => 'Инструментът е добавен успешно!',
            'tool' => $tool->load(['categories', 'roles', 'tags'])
        ]);
    }

    // Запис от web формата (POST) – записва и пренасочва към /home
    public function storeFromWeb(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'link' => 'required|url',
            'documentation_link' => 'nullable|url',
            'description' => 'required|string',
            'how_to_use' => 'required|string',
            'real_examples' => 'nullable|string',
            'categories' => 'nullable|array',
            'categories.*' => 'integer',
            'roles' => 'nullable|array',
            'roles.*' => 'integer',
            'tags' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480',
        ]);

        $data = $request->only([
            'name', 'link', 'documentation_link', 'description', 'how_to_use', 'real_examples'
        ]);
        // Всички нови инструменти (от който и да е потребител) са pending – виждат се в Модерация, не на /home
        $data['status'] = 'pending';

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('tools', 'public');
            $data['image'] = $path;
        }

        $tool = Tool::create($data);

        if ($request->filled('categories')) {
            $tool->categories()->attach(array_filter($request->categories));
        }
        if ($request->filled('roles')) {
            $tool->roles()->attach(array_filter($request->roles));
        }
        $this->syncTags($tool, $request->input('tags', ''));

        ActivityLog::log('created', $tool->id, $tool->name);
        AppCache::clearForToolsChange();

        return redirect()->route('tool.submitted');
    }

    private function syncTags(Tool $tool, string|array $tagsInput): void
    {
        $names = is_array($tagsInput)
            ? array_filter(array_map('trim', $tagsInput))
            : array_filter(array_map('trim', explode(',', $tagsInput ?? '')));
        $ids = [];
        foreach ($names as $name) {
            if ($name === '') continue;
            $tag = Tag::firstOrCreate(['name' => $name]);
            $ids[] = $tag->id;
        }
        $tool->tags()->sync($ids);
    }

    public function edit(Tool $tool)
    {
        if (Auth::user()->role !== 'owner' && Auth::user()->role !== 'admin') {
            abort(403, 'Нямате право да редактирате инструменти.');
        }
        $tool->load(['categories', 'roles', 'tags']);
        $categories = \App\Models\Category::orderBy('name')->get();
        $roles = \App\Models\Role::orderBy('name')->get();
        return view('edit_tool', compact('tool', 'categories', 'roles'));
    }

    public function update(Request $request, Tool $tool)
    {
        if (Auth::user()->role !== 'owner' && Auth::user()->role !== 'admin') {
            abort(403, 'Нямате право да редактирате инструменти.');
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'link' => 'required|url',
            'documentation_link' => 'nullable|url',
            'description' => 'required|string',
            'how_to_use' => 'required|string',
            'real_examples' => 'nullable|string',
            'categories' => 'nullable|array',
            'categories.*' => 'integer',
            'roles' => 'nullable|array',
            'roles.*' => 'integer',
            'tags' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480',
        ]);

        $data = $request->only([
            'name', 'link', 'documentation_link', 'description', 'how_to_use', 'real_examples'
        ]);

        if ($request->hasFile('image')) {
            if ($tool->image) {
                Storage::disk('public')->delete($tool->image);
            }
            $data['image'] = $request->file('image')->store('tools', 'public');
        }

        $tool->update($data);

        if ($request->has('categories')) {
            $tool->categories()->sync(array_filter($request->categories));
        }
        if ($request->has('roles')) {
            $tool->roles()->sync(array_filter($request->roles));
        }
        $this->syncTags($tool, $request->input('tags', ''));

        ActivityLog::log('updated', $tool->id, $tool->name);
        AppCache::clearForToolsChange();

        return redirect()->route('home')->with('status', 'Успешно запазено!');
    }

    // Изтриване – само за потребители с роля owner
    public function destroy(Tool $tool)
    {
        if (Auth::user()->role !== 'owner') {
            abort(403, 'Само собственикът (Owner) може да изтрива инструменти.');
        }
        ActivityLog::log('deleted', $tool->id, $tool->name);
        $tool->delete();

        AppCache::clearForToolsChange();

        return redirect()->route('home')->with('status', 'Успешно изтрито!');
    }
}