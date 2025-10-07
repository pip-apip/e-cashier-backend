<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Response;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

use App\Models\Menu;
use App\Http\Requests\MenusAdd;
use App\Http\Requests\MenusUpdate;
use App\Http\Resources\MenusResource;

class MenusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getAll(Request $request): JsonResponse
    {
        try{
            $query = Menu::query();

            if($request->has('category_id')){
                $query->where('category_id', $request->input('category_id'));
            }

            $menus = $query->orderBy('id', 'asc')->get();

            if ($menus->isEmpty()) {
                return Response::handler(
                    200,
                    'No menus found',
                    []
                );
            }

            return Response::handler(
                200,
                'Menus retrieved successfully',
                MenusResource::collection($menus)
            );

        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error retrieving menus',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function getMenusGroup(): JsonResponse
    {
        try {
            $menus = Menu::with('category')->get();

            if ($menus->isEmpty()) {
                return Response::handler(200, 'No menus found', []);
            }

            $menusTransformed = MenusResource::collection($menus)->resolve();

            $grouped = [];

            foreach ($menusTransformed as $menu) {
                $type = $menu['category_type'] ?? 'Unknown';
                $name = $menu['category_name'] ?? 'Unknown';

                $grouped[$type][$name]['menus'][] = $menu;
            }

            return Response::handler(200, 'Menus retrieved successfully', $grouped);

        } catch (\Exception $e) {
            return Response::handler(
                500,
                'Error retrieving menus by category',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MenusAdd $request): JsonResponse
    {
        try{
            $check = Menu::where('name', $request->name)->first();

            if($check) {
                return Response::handler(
                    400,
                    'Menu with this name already exists',
                    [],
                    ['name' => 'The name has already been taken.']
                );
            }

            if ($request->hasFile('image') || $request->file('image') !== null) {
                $imagePath = $request->file('image')->store('menus', 'public');
                if(!$imagePath){
                    return Response::handler(
                        500,
                        'Error uploading image',
                        [],
                        ['image' => 'Failed to upload image.']
                    );
                }
                $imageUrl = 'storage/menus/' . $imagePath;
            } else {
                $imageUrl = 'storage/menus/menus-default.png';
            }

            $menu = Menu::create([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'category_id' => $request->category_id,
                'image' => $imageUrl,
                'is_available' => $request->is_available ?? true,
            ]);

            return Response::handler(
                201,
                'Menu created successfully',
                new MenusResource($menu)
            );

        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error creating menu',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id): JsonResponse
    {
        try{
            $menu = Menu::findOrFail($id);

            if(!$menu) {
                return Response::handler(
                    404,
                    'Menu not found',
                    []
                );
            }

            return Response::handler(
                200,
                'Menu retrieved successfully',
                new MenusResource($menu)
            );
        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error retrieving menu',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MenusUpdate $request, $id): JsonResponse
    {
        try{
            $menu = Menu::findOrFail($id);

            if(!$menu) {
                return Response::handler(
                    404,
                    'Menu not found',
                    []
                );
            }

            if($menu->name !== $request->name) {
                $check = Menu::where('name', $request->name)->first();
                if($check) {
                    return Response::handler(
                        400,
                        'Menu with this name already exists',
                        [],
                        ['name' => 'The name has already been taken.']
                    );
                }
            }

            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('menus', 'public');
                if(!$imagePath){
                    return Response::handler(
                        500,
                        'Error uploading image',
                        [],
                        ['image' => 'Failed to upload image.']
                    );
                }
                $imageUrl = asset('storage/' . $imagePath);
            } else {
                $imageUrl = $menu->image;
            }

            $data = $request->only([
                'name',
                'description',
                'price',
                'category_id',
                'is_available'
            ]);

            $data['image'] = $imageUrl;

            $menu->update($data);

            if($imageUrl !== $menu->image) {
                $oldImagePath = str_replace($menu->image);
                \Storage::disk('public')->delete($oldImagePath);
            }

            return Response::handler(
                200,
                'Menu updated successfully',
                new MenusResource($menu)
            );
        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error updating menu',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): JsonResponse
    {
        try{
            $menu = Menu::findOrFail($id);
            $image = $menu->image;

            if(!$menu) {
                return Response::handler(
                    404,
                    'Menu not found',
                    []
                );
            }

            $menu->delete();

            if ($image) {
                $imagePath = str_replace($image);
                \Storage::disk('public')->delete($imagePath);
            }

            return Response::handler(
                200,
                'Menu deleted successfully',
                []
            );

        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error deleting menu',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }
}
