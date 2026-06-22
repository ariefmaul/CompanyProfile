<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Product;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Visitor;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Total Products', 'value' => Product::query()->count('*')],
                ['label' => 'Total Services', 'value' => Service::query()->count('*')],
                ['label' => 'Total Portfolio', 'value' => Portfolio::query()->count('*')],
                ['label' => 'Total Team Members', 'value' => TeamMember::query()->count('*')],
                ['label' => 'Total Visitors', 'value' => Visitor::query()->count('*')],
            ],
        ]);
    }
}
