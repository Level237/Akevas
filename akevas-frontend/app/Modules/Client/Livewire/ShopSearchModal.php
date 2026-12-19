<?php

namespace App\Modules\Client\Livewire;

use App\Core\Services\CatalogApiService;
use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class ShopSearchModal extends Component
{
    public bool $open = false;

    public string $query = '';

    /** @var list<array<string, mixed>> */
    public array $shops = [];

    public bool $hasSearched = false;

    #[On('open-shop-search')]
    public function openModal(): void
    {
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function updatedQuery(CatalogApiService $catalog): void
    {
        $clean = trim($this->query);

        if (mb_strlen($clean) < 2) {
            $this->shops = [];
            $this->hasSearched = false;

            return;
        }

        $results = $catalog->search($clean);
        $this->shops = $results['shops'];
        $this->hasSearched = true;
    }

    public function clearQuery(): void
    {
        $this->query = '';
        $this->shops = [];
        $this->hasSearched = false;
    }

    public function render(): View
    {
        return view('modules.client.livewire.shop-search-modal');
    }
}
