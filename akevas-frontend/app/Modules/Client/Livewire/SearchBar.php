<?php

namespace App\Modules\Client\Livewire;

use App\Core\Services\CatalogApiService;
use Illuminate\View\View;
use Livewire\Component;

class SearchBar extends Component
{
    public string $query = '';

    /** @var list<array<string, mixed>> */
    public array $products = [];

    /** @var list<array<string, mixed>> */
    public array $shops = [];

    public bool $open = false;

    public function updatedQuery(CatalogApiService $catalog): void
    {
        $clean = trim($this->query);

        if (mb_strlen($clean) < 2) {
            $this->products = [];
            $this->shops = [];
            $this->open = false;

            return;
        }

        $results = $catalog->search($clean);
        $this->products = $results['products'];
        $this->shops = $results['shops'];
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function render(): View
    {
        return view('modules.client.livewire.search-bar');
    }
}
