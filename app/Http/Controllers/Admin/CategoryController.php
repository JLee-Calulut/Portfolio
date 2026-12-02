<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Categories/Index', [
            'projectCategories' => $this->group('project'),
            'skillCategories' => $this->group('skill'),
        ]);
    }

    public function create(Request $request): Response
    {
        $type = $request->query('type');

        return Inertia::render('Admin/Categories/Form', [
            'category' => null,
            'types' => Category::TYPES,
            'defaultType' => in_array($type, Category::TYPES, true) ? $type : 'project',
            'nextSortOrder' => (int) Category::max('sort_order') + 1,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['key'] = $this->uniqueKey($data['name'], $data['type']);

        if (! isset($data['sort_order'])) {
            $data['sort_order'] = (int) Category::max('sort_order') + 1;
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created.');
    }

    public function edit(Category $category): Response
    {
        return Inertia::render('Admin/Categories/Form', [
            'category' => [
                'id' => $category->id,
                'type' => $category->type,
                'name' => $category->name,
                'key' => $category->key,
                'sort_order' => $category->sort_order,
            ],
            'types' => Category::TYPES,
            'defaultType' => $category->type,
            'nextSortOrder' => null,
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'type' => ['nullable', Rule::in(Category::TYPES)],
        ]);

        $data['type'] = $category->type; // type is fixed after creation
        $data['key'] = $this->uniqueKey($data['name'], $category->type, $category->id);

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $inUse = $category->projects()->count() + $category->skills()->count();

        if ($inUse > 0) {
            return back()->with('error', "Can't delete “{$category->name}” — it still has {$inUse} item(s). Move or delete them first.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted.');
    }

    /**
     * Category rows for the admin listing, one type per call.
     *
     * @return list<array<string, mixed>>
     */
    private function group(string $type): array
    {
        return Category::query()
            ->where('type', $type)
            ->withCount(['projects', 'skills'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Category $category) => [
                'id' => $category->id,
                'type' => $category->type,
                'name' => $category->name,
                'key' => $category->key,
                'sort_order' => $category->sort_order,
                'project_count' => $category->projects_count,
                'skill_count' => $category->skills_count,
                'edit_url' => route('admin.categories.edit', $category),
            ])
            ->all();
    }

    /**
     * @return array<string, list<mixed>>
     */
    private function rules(): array
    {
        return [
            'type' => ['required', Rule::in(Category::TYPES)],
            'name' => ['required', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * Sluggify a category name into a unique key within its type.
     */
    private function uniqueKey(string $name, string $type, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) !== '' ? Str::slug($name) : 'category';
        $candidate = $base;
        $i = 2;

        while (Category::where('type', $type)
            ->where('key', $candidate)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $candidate = $base.'-'.$i++;
        }

        return $candidate;
    }
}
