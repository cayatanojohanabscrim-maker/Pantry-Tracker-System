<?php
namespace App\Http\Controllers;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Item;
class DashboardController extends Controller {
    public function __invoke(){ return view('dashboard',['itemCount'=>Item::count(),'totalStock'=>Item::sum('quantity'),'donationCount'=>Donation::count(),'donorCount'=>Donor::count(),'lowStockItems'=>Item::with('category')->lowStock()->orderBy('quantity')->get(),'recentDonations'=>Donation::with(['donor','item'])->latest('date_received')->latest()->limit(5)->get()]); }
}
