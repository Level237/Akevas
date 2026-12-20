<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Core\Services\AdminApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminLocationController extends Controller
{
    public function __construct(
        private readonly AdminApiService $admin,
    ) {}

    // === Villes ===

    public function towns(): View
    {
        return view('modules.admin.towns.index', [
            'towns' => $this->admin->getTowns(),
        ]);
    }

    public function createTown(): View
    {
        return view('modules.admin.towns.create');
    }

    public function storeTown(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'town_name' => ['required', 'string', 'max:150'],
        ], [
            'town_name.required' => 'Le nom de la ville est obligatoire.',
        ]);

        $response = $this->admin->addTown([
            'town_name' => $validated['town_name'],
            'code' => mb_strtoupper(mb_substr($validated['town_name'], 0, 3)),
        ]);

        if ($response->failed()) {
            return back()->withInput()->withErrors(['town' => $response->firstError() ?? 'Erreur lors de la création de la ville.']);
        }

        return redirect()->route('admin.towns.index')
            ->with('success', 'Ville créée avec succès.');
    }

    public function editTown(string $id): View|RedirectResponse
    {
        $town = $this->admin->getTown($id);
        if ($town === null) {
            return redirect()->route('admin.towns.index')
                ->withErrors(['town' => 'Ville introuvable.']);
        }

        return view('modules.admin.towns.edit', [
            'town' => $town,
        ]);
    }

    public function updateTown(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'town_name' => ['required', 'string', 'max:150'],
        ]);

        $response = $this->admin->updateTown($id, [
            'town_name' => $validated['town_name'],
        ]);

        if ($response->failed()) {
            return back()->withInput()->withErrors(['town' => $response->firstError() ?? 'Erreur lors de la mise à jour de la ville.']);
        }

        return redirect()->route('admin.towns.index')
            ->with('success', 'Ville mise à jour avec succès.');
    }

    public function destroyTown(string $id): RedirectResponse
    {
        $response = $this->admin->deleteTown($id);
        if ($response->failed()) {
            return back()->withErrors(['town' => $response->firstError() ?? 'Impossible de supprimer cette ville.']);
        }

        return redirect()->route('admin.towns.index')
            ->with('success', 'Ville supprimée avec succès.');
    }

    // === Quartiers ===

    public function quarters(): View
    {
        return view('modules.admin.quarters.index', [
            'quarters' => $this->admin->getQuarters(),
        ]);
    }

    public function createQuarter(): View
    {
        return view('modules.admin.quarters.create', [
            'towns' => $this->admin->getTowns(),
        ]);
    }

    public function storeQuarter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'quarter_name' => ['required', 'string', 'max:150'],
            'town_id' => ['required', 'integer'],
        ], [
            'town_id.required' => 'Veuillez sélectionner une ville.',
        ]);

        $response = $this->admin->addQuarter([
            'quarter_name' => $validated['quarter_name'],
            'town_id' => (int) $validated['town_id'],
        ]);

        if ($response->failed()) {
            return back()->withInput()->withErrors(['quarter' => $response->firstError() ?? 'Erreur lors de la création du quartier.']);
        }

        return redirect()->route('admin.quarters.index')
            ->with('success', 'Quartier créé avec succès.');
    }

    public function editQuarter(string $id): View|RedirectResponse
    {
        $quarter = $this->admin->getQuarter($id);
        if ($quarter === null) {
            return redirect()->route('admin.quarters.index')
                ->withErrors(['quarter' => 'Quartier introuvable.']);
        }

        return view('modules.admin.quarters.edit', [
            'quarter' => $quarter,
            'towns' => $this->admin->getTowns(),
        ]);
    }

    public function updateQuarter(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'quarter_name' => ['required', 'string', 'max:150'],
            'town_id' => ['required', 'integer'],
        ]);

        $response = $this->admin->updateQuarter($id, [
            'quarter_name' => $validated['quarter_name'],
            'town_id' => (int) $validated['town_id'],
        ]);

        if ($response->failed()) {
            return back()->withInput()->withErrors(['quarter' => $response->firstError() ?? 'Erreur lors de la mise à jour du quartier.']);
        }

        return redirect()->route('admin.quarters.index')
            ->with('success', 'Quartier mis à jour avec succès.');
    }

    public function destroyQuarter(string $id): RedirectResponse
    {
        $response = $this->admin->deleteQuarter($id);
        if ($response->failed()) {
            return back()->withErrors(['quarter' => $response->firstError() ?? 'Impossible de supprimer ce quartier.']);
        }

        return redirect()->route('admin.quarters.index')
            ->with('success', 'Quartier supprimé avec succès.');
    }
}
