<?php

namespace App\Modules\Client\Livewire;

use App\Core\Services\CatalogApiService;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class MobileSearchModal extends Component
{
    private const HISTORY_KEY = 'akevas_recent_searches';

    public bool $open = false;

    public string $query = '';

    /** @var list<array<string, mixed>> */
    public array $products = [];

    /** @var list<array<string, mixed>> */
    public array $shops = [];

    /** @var list<string> */
    public array $recentSearches = [];

    public bool $hasSearched = false;

    #[On('open-mobile-search')]
    public function openModal(): void
    {
        $this->open = true;
        $this->recentSearches = $this->loadRecentSearches();
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function updatedQuery(CatalogApiService $catalog): void
    {
        $this->performSearch($catalog);
    }

    public function selectRecent(string $term, CatalogApiService $catalog): void
    {
        $this->query = $term;
        $this->performSearch($catalog);
    }

    public function clearQuery(): void
    {
        $this->query = '';
        $this->products = [];
        $this->shops = [];
        $this->hasSearched = false;
    }

    private function performSearch(CatalogApiService $catalog): void
    {
        $clean = trim($this->query);

        if (mb_strlen($clean) < 2) {
            $this->products = [];
            $this->shops = [];
            $this->hasSearched = false;

            return;
        }

        $results = $catalog->search($clean);
        $this->products = $results['products'];
        $this->shops = $results['shops'];
        $this->hasSearched = true;

        $this->rememberSearch($clean);
    }

    /**
     * @return list<string>
     */
    private function loadRecentSearches(): array
    {
        $history = Session::get(self::HISTORY_KEY, []);

        return is_array($history) ? array_values(array_filter($history, 'is_string')) : [];
    }

    private function rememberSearch(string $term): void
    {
        $history = array_values(array_filter(
            $this->loadRecentSearches(),
            fn (string $item): bool => mb_strtolower($item) !== mb_strtolower($term),
        ));

        array_unshift($history, $term);
        $history = array_slice($history, 0, 8);

        Session::put(self::HISTORY_KEY, $history);
        $this->recentSearches = $history;
    }

    public function render(): View
    {
        return view('modules.client.livewire.mobile-search-modal');
    }
}
