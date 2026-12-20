<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Core\Auth\Portal;
use App\Core\Auth\PortalSessionManager;
use App\Core\Services\AdminApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAccountController extends Controller
{
    public function __construct(
        private readonly AdminApiService $admin,
        private readonly PortalSessionManager $sessions,
    ) {}

    public function index(): View
    {
        $user = $this->admin->getCurrentUser() ?? ($this->sessions->user(Portal::Admin) ?? []);

        return view('modules.admin.account.index', [
            'adminUser' => $user,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'userName' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:190'],
            'phone_number' => ['required', 'string', 'max:30'],
        ]);

        $response = $this->admin->updateUser([
            'userName' => $validated['userName'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
        ]);

        if ($response->failed()) {
            return back()
                ->withInput()
                ->withErrors(['account' => $response->firstError() ?? 'Erreur lors de la mise à jour du profil.']);
        }

        $this->sessions->updateUser(Portal::Admin, [
            'userName' => $validated['userName'],
            'name' => $validated['userName'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
        ]);

        return redirect()->route('admin.account.index')
            ->with('success', 'Profil mis à jour avec succès !');
    }
}
