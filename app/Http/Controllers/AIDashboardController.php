<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\AIService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AIDashboardController extends Controller
{
    public function search(Request $request, AIService $aiService): JsonResponse
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'max:1000'],
        ]);

        $query = $validated['query'];
        $products = Product::semanticSearch($aiService->embedding($query))->get();

        return response()->json([
            'query' => $query,
            'results' => $products,
        ]);
    }

    public function updateEmbeddings(AIService $aiService): JsonResponse
    {
        $updated = 0;

        Product::query()->orderBy('id')->chunkById(10, function ($products) use ($aiService, &$updated): void {
            foreach ($products as $product) {
                $input = trim($product->name . "\n" . ($product->description ?? ''));
                $embedding = $aiService->embedding($input);

                DB::table('products')
                    ->where('id', $product->id)
                    ->update(['embedding' => json_encode($embedding, JSON_THROW_ON_ERROR)]);

                $updated++;
            }
        });

        return response()->json([
            'updated' => $updated,
        ]);
    }
}
