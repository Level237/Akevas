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

        $genderData = $catalog->getCurrentGender($genderId);
        $categories = is_array($genderData['categories'] ?? null)
            ? array_values($genderData['categories'])
            : [];

        $this->categoriesByGender[$genderId] = $categories;
    }

    public function render(): View
    {
        return view('modules.client.livewire.category-menu-drawer', [
            'categories' => $this->categoriesByGender[$this->activeGenderId] ?? [],
        ]);
    }
}
