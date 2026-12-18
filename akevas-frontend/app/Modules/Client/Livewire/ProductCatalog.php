<?php

namespace App\Modules\Client\Livewire;

use App\Core\Services\CatalogApiService;
use Illuminate\View\View;
use Livewire\Component;

class ProductCatalog extends Component
{
    /** @var list<array<string, mixed>> */
    public array $products = [];

    /** @var array<string, mixed> */
    public array $filters = [];

    /** @var list<array<string, mixed>> */
    public array $genders = [];

    /** @var list<array<string, mixed>> */
    public array $categories = [];

    public int $currentPage = 1;

    public int $lastPage = 1;

    public bool $isLoadingMore = false;

    /**
     * @param  list<array<string, mixed>>  $products
     * @param  array<string, mixed>  $meta
     * @param  array<string, mixed>  $filters
     * @param  list<array<string, mixed>>  $genders
     * @param  list<array<string, mixed>>  $categories
     */
    public function mount(
        array $products,
        array $meta,
        array $filters,
        array $genders = [],
        array $categories = [],
    ): void {
        $this->products = $products;
        $this->currentPage = max(1, (int) ($meta['current_page'] ?? 1));
        $this->lastPage = max($this->currentPage, (int) ($meta['last_page'] ?? 1));
        $this->filters = $filters;
        $this->genders = $genders;
        $this->categories = $categories;
    }

    public function loadMore(CatalogApiService $catalog): void
    {
        if ($this->isLoadingMore || $this->currentPage >= $this->lastPage) {
            return;
        }

        $this->isLoadingMore = true;
        $nextPage = $this->currentPage + 1;

        $selectedCategories = is_array($this->filters['categories'] ?? null) ? $this->filters['categories'] : [];
        $selectedColors = is_array($this->filters['colors'] ?? null) ? $this->filters['colors'] : [];
        $sellerMode = ($this->filters['mode'] ?? 'normal') === 'wholesale';

        $apiFilters = [
            'min_price' => $this->filters['min_price'] ?? null,
            'max_price' => $this->filters['max_price'] ?? null,
            'gender' => $this->filters['gender'] ?? null,
            'categories' => !empty($selectedCategories) ? implode(',', $selectedCategories) : null,
            'colors' => !empty($selectedColors) ? implode(',', $selectedColors) : null,
            'seller_mode' => $sellerMode ? 1 : null,
            'page' => $nextPage,
        ];

        $result = $catalog->getAllProducts($apiFilters);
        $newItems = $result['items'];

        // Dédupliquer par ID pour éviter tout doublon (l'API mélange parfois les pages)
        $existingIds = array_flip(array_map(fn ($p) => (string) ($p['id'] ?? ''), $this->products));
        foreach ($newItems as $item) {
            $id = (string) ($item['id'] ?? '');
            if ($id === '' || !isset($existingIds[$id])) {
                $this->products[] = $item;
                $existingIds[$id] = true;
            }
        }

        $this->currentPage = (int) ($result['meta']['current_page'] ?? $nextPage);
        $this->lastPage = max($this->currentPage, (int) ($result['meta']['last_page'] ?? $this->lastPage));
        $this->isLoadingMore = false;
    }

    public function render(): View
    {
        return view('modules.client.livewire.product-catalog', [
            'hasMorePages' => $this->currentPage < $this->lastPage,
        ]);
    }
}
