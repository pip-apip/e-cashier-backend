<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Response;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

use App\Models\CategoryMenu;
use App\Http\Requests\CategoryMenusAdd;
use App\Http\Requests\CategoryMenusUpdate;
use App\Http\Resources\CategoryMenusResource;

class CategoryMenusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getAll(Request $request): JsonResponse
    {
        try{
            $query = CategoryMenu::query();

            if ($request->has('type')) {
                $query->where('type', $request->input('type'));
            }

            if ($request->has('name')) {
                $query->where('name', 'like', '%' . $request->input('name') . '%');
            }

            if ($request->has('id')) {
                $query->where('id', $request->input('id'));
            }

            $categoryMenus = $query->orderBy('type', 'asc')->get();

            if ($categoryMenus->isEmpty()) {
                return Response::handler(
                    200,
                    'No category menus found',
                    []
                );
            }

            return Response::handler(
                200,
                'Category menus retrieved successfully',
                CategoryMenusResource::collection($categoryMenus)
            );

        } catch (\Exception $e) {
            return Response::handler(
                500,
                'Error retrieving category menus',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }
    public function getGroup(): JsonResponse
    {
        try{
            $categoryTypeGroup = CategoryMenu::select('type')->distinct()->get();

            if ($categoryTypeGroup->isEmpty()) {
                return Response::handler(
                    200,
                    'No category types found',
                    []
                );
            }

            foreach ($categoryTypeGroup as $type) {
                $type->categories = CategoryMenu::where('type', $type->type)->get();
            }
            return Response::handler(
                200,
                'Category types retrieved successfully',
                $categoryTypeGroup
            );

            return Response::handler(
                200,
                'Category menus retrieved successfully',
                $categoryTypeGroup
            );

        } catch (\Exception $e) {
            return Response::handler(
                500,
                'Error retrieving category menus',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function getType(){
        try{
            $categoryType = CategoryMenu::select('type')->distinct()->get();

            if ($categoryType->isEmpty()) {
                return Response::handler(
                    200,
                    'No category types found',
                    []
                );
            }

            return Response::handler(
                200,
                'Category types retrieved successfully',
                $categoryType
            );

        } catch (\Exception $e) {
            return Response::handler(
                500,
                'Error retrieving category types',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryMenusAdd $request): JsonResponse
    {
        try {
            $checkName = CategoryMenu::where('name', $request->name)->first();

            if($checkName) {
                return Response::handler(
                    400,
                    'Category menu with this name already exists',
                    [],
                    ['name' => 'The name has already been taken.']
                );
            }

            $categoryMenu = CategoryMenu::create($request->all());

            return Response::handler(
                201,
                'Category menu created successfully',
                new CategoryMenusResource($categoryMenu)
            );
        } catch (\Exception $e) {
            return Response::handler(
                500,
                'Error creating category menu',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try{
            $categoryMenu = CategoryMenu::findOrFail($id);

            if(!$categoryMenu) {
                return Response::handler(
                    404,
                    'Category menu not found',
                    []
                );
            }

            return Response::handler(
                200,
                'Category menu retrieved successfully',
                new CategoryMenusResource($categoryMenu)
            );

        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error retrieving category menu',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryMenusUpdate $request, string $id): JsonResponse
    {
        try {
            $categoryMenu = CategoryMenu::findOrFail($id);

            if(!$categoryMenu) {
                return Response::handler(
                    404,
                    'Category menu not found',
                    []
                );
            }

            if($categoryMenu->name !== $request->name) {
                $check = CategoryMenu::where('name', $request->name)->first();

                if($check) {
                    return Response::handler(
                        400,
                        'Category menu with this name already exists',
                        [],
                        ['name' => 'The name has already been taken.']
                    );
                }
            }

            $data = $request->only(
                'name',
                'type'
            );


            $categoryMenu->update($data);

            return Response::handler(
                200,
                'Category menu updated successfully',
                new CategoryMenusResource($categoryMenu)
            );

        } catch (\Exception $e) {
            return Response::handler(
                500,
                'Error updating category menu',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $categoryMenu = CategoryMenu::findOrFail($id);

            if(!$categoryMenu) {
                return Response::handler(
                    404,
                    'Category menu not found',
                    []
                );
            }

            $categoryMenu->delete();

            return Response::handler(
                200,
                'Category menu deleted successfully',
                []
            );

        }catch(\Exception $e) {
            return Response::handler(
                500,
                'Error deleting category menu',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }
}
