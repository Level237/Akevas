<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Core\Services\AdminApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminModerationController extends Controller
{
    public function __construct(
        private readonly AdminApiService $admin,
    ) {}

    public function customers(): View
    {
        return view('modules.admin.customers.index', [
            'customers' => $this->admin->getCustomers(),
        ]);
    }

    public function productReviews(): View
    {
        return view('modules.admin.reviews.products', [
            'reviews' => $this->admin->getProductReviews(),
        ]);
    }

    public function moderateProductReview(string $id, int $status): RedirectResponse
    {
        $normalized = $status === 1 ? 1 : 0;
        $response = $this->admin->moderateProductReview($id, $normalized);
        if ($response->failed()) {
            return back()->withErrors(['review' => $response->firstError() ?? 'Action impossible sur cet avis.']);
        }

        return redirect()->route('admin.reviews.products')
            ->with('success', $normalized === 1 ? 'Avis approuvé et mis en ligne.' : 'Avis rejeté.');
    }

    public function shopReviews(): View
    {
        return view('modules.admin.reviews.shops', [
            'reviews' => $this->admin->getShopReviews(),
        ]);
    }

    public function moderateShopReview(string $id, int $status): RedirectResponse
    {
        $normalized = $status === 1 ? 1 : 0;
        $response = $this->admin->moderateShopReview($id, $normalized);
        if ($response->failed()) {
            return back()->withErrors(['review' => $response->firstError() ?? 'Action impossible sur cet avis.']);
        }

        return redirect()->route('admin.reviews.shops')
            ->with('success', $normalized === 1 ? 'Avis boutique approuvé.' : 'Avis boutique rejeté.');
    }

    public function feedbacks(): View
    {
        return view('modules.admin.feedbacks.index', [
            'feedbacks' => $this->admin->getFeedbacks(),
        ]);
    }
}
