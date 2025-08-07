<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\GoGlobalApiService;

class ApiController extends Controller
{
    protected $goGlobalApiService;

    public function __construct(GoGlobalApiService $goGlobalApiService)
    {
        $this->goGlobalApiService = $goGlobalApiService;
    }

    public function searchAndStoreHotels(Request $request)
    {
        $parameters = [
            // Define search parameters based on GoGlobal API requirements
            'Nationality' => 'US',
            // Add other required parameters here
        ];

        $hotels = $this->goGlobalApiService->searchHotels($parameters);

        if ($hotels) {
            return response()->json(['message' => 'Hotels stored successfully'], 200);
        } else {
            return response()->json(['error' => 'Failed to fetch or store hotels'], 500);
        }
    }
}
