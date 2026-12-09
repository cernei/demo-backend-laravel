<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\GetQueryBuilder;

class QueryController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function run(Request $request, GetQueryBuilder $queryBuilder): JsonResponse
    {
        $entity = $request->input('entity');
        $schemas = config('query');

        if (!is_string($entity) || !key_exists($entity, $schemas)) {
            return response()->json([
                'message' => 'No `' . $entity . '` schema found',
            ], 400);
        }

        return response()->json(['data' => $queryBuilder->run($request)]);
    }

}
