<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()) {
            if (Auth::user()->role === 'admin' || Auth::user()->role === 'staff') {
                return redirect()->route('login');
            }
        }

        $devices = Device::all();
        $categories = $devices->pluck('kategori')
            ->filter()
            ->unique()
            ->values();

        return view('customer.dashboard', compact('devices', 'categories'));
    }
}