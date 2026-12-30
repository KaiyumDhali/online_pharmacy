<?php
namespace App\Http\Controllers;

use App\Models\CompanySetting;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->hasRole('customer') && !config('pharmacy.demo_mode')) {
            return view('pages.customer-portal.dashboard');
        }

        $data['companySetting'] = CompanySetting::where('status', 1)->first();
        addVendors(['amcharts', 'amcharts-maps', 'amcharts-stock']);
        return view('pages.dashboards.index')->with($data);
    }
}
