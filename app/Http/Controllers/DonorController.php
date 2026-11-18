<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreDonorRequest;
use App\Http\Requests\UpdateDonorRequest;
use App\Models\Donor;
use Illuminate\Http\Request;
class DonorController extends Controller {
    public function index(Request $request){ $donors=Donor::withCount('donations')->when($request->filled('search'),fn($q)=>$q->where(fn($x)=>$x->where('name','like','%'.$request->search.'%')->orWhere('email','like','%'.$request->search.'%')->orWhere('contact_number','like','%'.$request->search.'%')))->orderBy('name')->paginate(10)->withQueryString(); return view('donors.index',compact('donors')); }
    public function create(){ return view('donors.create'); }
    public function store(StoreDonorRequest $request){ $donor=Donor::create($request->validated()); return $this->success('Donor added successfully.', ['donor'=>$donor->only(['id','name'])]); }
    public function show(Donor $donor){ return view('donors.show',['donor'=>$donor->loadCount('donations'),'donations'=>$donor->donations()->with('item')->latest('date_received')->paginate(10)]); }
    public function edit(Donor $donor){ return view('donors.edit',compact('donor')); }
    public function update(UpdateDonorRequest $request,Donor $donor){ $donor->update($request->validated()); return $this->success('Donor updated successfully.'); }
    public function destroy(Donor $donor){ if($donor->donations()->exists()) return $this->conflict('This donor has donation history and cannot be deleted.'); $donor->delete(); return $this->success('Donor deleted successfully.'); }
}
