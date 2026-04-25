<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CurrencyService;
use Illuminate\Http\JsonResponse;

class CurrencyController extends Controller
{
    public function __construct(private CurrencyService $currency) {}

    public function rates(): JsonResponse
    {
        return response()->json($this->currency->getRates());
    }
}
