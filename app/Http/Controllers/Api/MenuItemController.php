<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Http\Resources\MenuItemResource;
use App\Models\MenuItem;
use App\Services\MenuItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MenuItemController extends Controller
{
    public function __construct(
        protected MenuItemService $service
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return MenuItemResource::collection($this->service->getAll());
    }

    public function store(StoreMenuItemRequest $request): JsonResponse
    {
        $item = $this->service->create($request->validated());

        return response()->json([
            'message' => 'Elemento del menú creado exitosamente.',
            'data' => new MenuItemResource($item)
        ], 201);
    }

    public function show(MenuItem $menuItem): MenuItemResource
    {
        return new MenuItemResource($menuItem);
    }

    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem): JsonResponse
    {
        $updatedItem = $this->service->update($menuItem, $request->validated());

        return response()->json([
            'message' => 'Elemento del menú actualizado exitosamente.',
            'data' => new MenuItemResource($updatedItem)
        ], 200);
    }

    public function destroy(MenuItem $menuItem): JsonResponse
    {
        $this->service->delete($menuItem);

        return response()->json([
            'message' => 'Elemento eliminado correctamente.'
        ], 200);
    }

    public function getByCategory(string $category): AnonymousResourceCollection
    {
        return MenuItemResource::collection($this->service->getByCategory($category));
    }
}