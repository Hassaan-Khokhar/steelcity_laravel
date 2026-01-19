<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        // Pagination with 5 results per page (matching original PHP)
        $services = Service::orderBy('service_id', 'desc')
            ->paginate(5);

        return view('services.index', compact('services'));
    }
}
