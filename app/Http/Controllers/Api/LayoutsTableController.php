<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Response;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

use App\Models\LayoutsTable;
use App\Http\Requests\LayoutsTablesAdd;
// use App\Http\Requests\CategoryMenusUpdate;
use App\Http\Resources\LayoutsTableResource;

class LayoutsTableController extends Controller
{
    public function getById(Request $request): JsonResponse
    {
        try {
            $query = LayoutsTable::query();

            if($request->has('id')){
                $query->where('id', $request->input('id'));
            }

            if($request->has('user_id')){
                $query->where('user_id', $request->input('user_id'));
            }

            $layouts = $query->first();

            if (!$layouts) {
                return Response::handler(
                    200,
                    'No layouts found',
                    []
                );
            }

            return Response::handler(
                200,
                'Layouts retrieved successfully',
                new LayoutsTableResource($layouts)
            );
        } catch (\Throwable $th) {
            return Response::handler(
                500,
                'Error retrieving layouts',
                [],
                ['error' => $th->getMessage()]
            );
        }
    }

    public function store(LayoutsTablesAdd $request): JsonResponse
    {
        try {
            $categoryMenu = LayoutsTable::create($request->all());

            return Response::handler(
                201,
                'Layout table created successfully',
                new LayoutsTableResource($categoryMenu)
            );
        } catch (\Exception $e) {
            return Response::handler(
                500,
                'Error creating layout table',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }

    public function update(LayoutsTablesAdd $request, string $id): JsonResponse
    {
        try {
            $categoryMenu = LayoutsTable::findOrFail($id);

            if (!$categoryMenu) {
                return Response::handler(
                    404,
                    'Layout table not found',
                    []
                );
            }

            $categoryMenu->update($request->all());

            return Response::handler(
                200,
                'Layout table updated successfully',
                new LayoutsTableResource($categoryMenu)
            );
        } catch (\Exception $e) {
            return Response::handler(
                500,
                'Error updating layout table',
                [],
                ['error' => $e->getMessage()]
            );
        }
    }
}
