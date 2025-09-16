<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Portfolio;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    /**
     * Get all services as a JSON response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getServices()
    {
        $services = Service::all();
        return response()->json($services);
    }

    /**
     * Get all portfolios as a JSON response.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPortfolios()
    {
        $portfolios = Portfolio::all();
        return response()->json($portfolios);
    }
}
