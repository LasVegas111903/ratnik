<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\{Product,Order,Category,Review};
class DashboardController extends Controller { public function index(){return view('admin.dashboard',['products'=>Product::count(),'orders'=>Order::count(),'categories'=>Category::count(),'reviews'=>Review::count(),'latestOrders'=>Order::latest()->take(8)->get()]);} }
