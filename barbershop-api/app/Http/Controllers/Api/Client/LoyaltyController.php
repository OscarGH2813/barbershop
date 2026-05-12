<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Services\LoyaltyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoyaltyController extends Controller
{
    public function __construct(
        private readonly LoyaltyService $loyaltyService
    ) {}

    public function show(Request $request): JsonResponse
    {
        $progress = $this->loyaltyService->getProgressFor($request->user());

        return response()->json(['loyalty' => $progress]);
    }
}
