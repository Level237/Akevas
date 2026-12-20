<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Core\Services\AdminApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDeliveryController extends Controller
{
    public function __construct(
        private readonly AdminApiService $admin,
    ) {}

    public function index(): View
    {
        return view('modules.admin.deliveries.index', [
            'deliveries' => $this->admin->getDeliveries(),
        ]);
    }

    public function show(string $id): View|RedirectResponse
    {
        $delivery = $this->admin->getDelivery($id);
        if ($delivery === null) {
            return redirect()->route('admin.deliveries.index')
                ->withErrors(['delivery' => 'Livreur introuvable.']);
        }

        return view('modules.admin.deliveries.show', [
            'delivery' => $delivery,
            'vehicle' => is_array($delivery['vehicle'] ?? null) ? $delivery['vehicle'] : [],
        ]);
    }

    public function confirm(Request $request, string $id): RedirectResponse
    {
        $action = (string) $request->input('action', 'approve');

        if ($action === 'reject') {
            $validated = $request->validate([
                'message' => ['required', 'string', 'max:1000'],
            ], [
                'message.required' => 'Veuillez saisir le motif du rejet.',
            ]);

            $response = $this->admin->confirmOrNotDelivery($id, [
                'isDelivery' => 0,
                'message' => $validated['message'],
            ]);

            if ($response->failed()) {
                return back()->withErrors(['delivery' => $response->firstError() ?? 'Impossible de rejeter ce livreur.']);
            }

            return redirect()->route('admin.deliveries.index')
                ->with('success', 'Livreur rejeté avec succès.');
        }

        $response = $this->admin->confirmOrNotDelivery($id, [
            'isDelivery' => 1,
            'message' => (string) $request->input('message', ''),
        ]);

        if ($response->failed()) {
            return back()->withErrors(['delivery' => $response->firstError() ?? 'Impossible d\'approuver ce livreur.']);
        }

        return redirect()->route('admin.deliveries.index')
            ->with('success', 'Livreur approuvé avec succès.');
    }
}
