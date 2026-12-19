<?php

namespace App\Modules\Client\Livewire;

use App\Core\Services\CatalogApiService;
use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class CategoryMenuDrawer extends Component
{
    public bool $open = false;

    public int $activeGenderId = 1;

    /** @var array<int, list<array<string, mixed>>> */
    public array $categoriesByGender = [];

    #[On('open-category-menu')]
    public function openMenu(CatalogApiService $catalog, ?int $genderId = null): void
    {
        if ($genderId !== null && in_array($genderId, [1, 2, 3], true)) {
            $this->activeGenderId = $genderId;
        }

        $this->open = true;
        $this->loadGenderCategories($this->activeGenderId, $catalog);
    }

    public function ensureLoaded(CatalogApiService $catalog): void
    {
        $this->open = true;
        $this->loadGenderCategories($this->activeGenderId, $catalog);
    }

    public function selectGender(int $genderId, CatalogApiService $catalog): void
    {
        $this->activeGenderId = $genderId;
        $this->loadGenderCategories($genderId, $catalog);
    }

    public function close(): void
    {
        $this->open = false;
    }

    private function loadGenderCategories(int $genderId, CatalogApiService $catalog): void
    {
        if (isset($this->categoriesByGender[$genderId])) {
            return;
        }

        // Endpoint léger dédié aux catégories (sans charger boutiques ni produits)
        $genderData = $catalog->getGenderWithCategories($genderId);
        $categories = is_array($genderData['categories'] ?? null)
            ? array_values($genderData['categories'])
            : [];

        if (empty($categories)) {
            $fallback = $catalog->getCurrentGender($genderId);
            $categories = is_array($fallback['categories'] ?? null)
                ? array_values($fallback['categories'])
                : [];
        }

        $this->categoriesByGender[$genderId] = $categories;
    }

    public function render(): View
    {
        return view('modules.client.livewire.category-menu-drawer', [
            'isLoaded' => array_key_exists($this->activeGenderId, $this->categoriesByGender),
            'categories' => $this->categoriesByGender[$this->activeGenderId] ?? [],
        ]);
    }
}
