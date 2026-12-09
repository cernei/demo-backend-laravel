<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\AIService;

class ProductsController extends AbstractCrudController
{
    public string $table = "products";

    public array $validationRules = [
        "name" => "required|string|max:255",
        "description" => "required|string",
        "price" => "required|numeric",
        "category_id" => "required|integer|exists:categories,id",
    ];

    public function edit(int $id): JsonResponse
    {
        return $this->_edit($id, [
            "select" => ["id", "name", "description", "price", "category_id"]
        ]);
    }

    public function store(Request $request, AIService $aiService): JsonResponse
    {
        try {
            $input = $request->validate($this->validationRules);
            $input['admin_id'] = auth()->id();
            $embeddingInput = trim($input['name'] . "\n" . $input['description']);
            $input['embedding'] = json_encode(
                $aiService->embedding($embeddingInput),
                JSON_THROW_ON_ERROR
            );
            DB::table($this->table)->insert($input);

            return response()->json(['message' => 'ok']);
        } catch (\Throwable $error) {
            return response()->json(['message' => $error->getMessage()], 400);
        }
    }

    public function update(Request $request, int $id, AIService $aiService): JsonResponse
    {
        try {
            $input = $request->validate($this->validationRules);
            if ($input) {
                $embeddingInput = trim($input['name'] . "\n" . $input['description']);
                $input['embedding'] = json_encode(
                    $aiService->embedding($embeddingInput),
                    JSON_THROW_ON_ERROR
                );
                DB::table($this->table)->where('id', $id)->update($input);
            }

            return response()->json(['message' => 'ok']);
        } catch (\Throwable $error) {
            return response()->json(['message' => $error->getMessage()], 400);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->_destroy($id);
    }
}
