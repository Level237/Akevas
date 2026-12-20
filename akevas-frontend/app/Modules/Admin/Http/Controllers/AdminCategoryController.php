<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Core\Services\AdminApiService;
use App\Core\Services\CatalogApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminCategoryController extends Controller
{
    public function __construct(
        private readonly AdminApiService $admin,
        private readonly CatalogApiService $catalog,
    ) {}

    public function index(): View
    {
        return view('modules.admin.categories.index', [
            'categories' => $this->admin->getAllCategories(),
        ]);
    }

    public function create(): View
    {
        return view('modules.admin.categories.create', [
            'genders' => $this->catalog->getGenders(),
            'parentCategories' => $this->admin->getParentCategories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_name' => ['required', 'string', 'max:180'],
            'gender_id' => ['required', 'array', 'min:1'],
            'gender_id.*' => ['string'],
            'parent_id' => ['nullable', 'string'],
            'category_profile' => ['nullable', 'image', 'max:5120'],
        ], [
            'category_name.required' => 'Le nom de la catégorie est obligatoire.',
            'gender_id.required' => 'Veuillez sélectionner au moins un genre.',
        ]);

        $fields = [
            'category_name' => $validated['category_name'],
            'gender_id' => $validated['gender_id'],
            'parent_id' => !empty($validated['parent_id']) ? $validated['parent_id'] : null,
        ];

        $files = array_filter([
            'category_profile' => $request->file('category_profile'),
        ]);

        $response = $this->admin->addCategory($fields, $files);
        if ($response->failed()) {
            return back()
                ->withInput()
                ->withErrors(['category' => $response->firstError() ?? 'Erreur lors de la création de la catégorie.']);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    public function edit(string $id): View|RedirectResponse
    {
        $category = $this->admin->getCategory($id);
        if ($category === null) {
            return redirect()->route('admin.categories.index')
                ->withErrors(['category' => 'Catégorie introuvable.']);
        }

        return view('modules.admin.categories.edit', [
            'category' => $category,
            'genders' => $this->catalog->getGenders(),
            'parentCategories' => $this->admin->getParentCategories(),
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'category_name' => ['required', 'string', 'max:180'],
            'gender_id' => ['required', 'string'],
            'parent_id' => ['nullable', 'string'],
            'category_profile' => ['nullable', 'image', 'max:5120'],
        ]);

        $fields = [
            'category_name' => $validated['category_name'],
            'gender_id' => $validated['gender_id'],
            'parent_id' => !empty($validated['parent_id']) ? $validated['parent_id'] : null,
        ];

        $files = array_filter([
            'category_profile' => $request->file('category_profile'),
        ]);

        $response = $this->admin->updateCategory($id, $fields, $files);
        if ($response->failed()) {
            return back()
                ->withInput()
                ->withErrors(['category' => $response->firstError() ?? 'Erreur lors de la mise à jour de la catégorie.']);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie mise à jour avec succès.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $response = $this->admin->deleteCategory($id);
        if ($response->failed()) {
            return back()->withErrors(['category' => $response->firstError() ?? 'Impossible de supprimer la catégorie.']);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }
}
