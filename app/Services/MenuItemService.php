<?php

namespace App\Services;

use App\Models\MenuItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MenuItemService
{
    public function getAll(int $perPage = 15): LengthAwarePaginator
    {
        return MenuItem::latest()->paginate($perPage);
    }

    public function getByCategory(string $category, int $perPage = 15): LengthAwarePaginator
    {
        return MenuItem::where('category', $category)->latest()->paginate($perPage);
    }

    public function create(array $data): MenuItem
    {
        return MenuItem::create($data);
    }

    public function update(MenuItem $menuItem, array $data): MenuItem
    {
        $menuItem->update($data);
        return $menuItem;
    }

    public function delete(MenuItem $menuItem): void
    {
        $menuItem->delete();
    }
}