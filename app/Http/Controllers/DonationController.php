<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreDonationRequest;
use App\Http\Requests\UpdateDonationRequest;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Item;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
class DonationController extends Controller {
    public function __construct(private InventoryService $inventory) {}
    public function index(Request $request){
        $query=Donation::with(['donor','item']);
        $query->when($request->filled('search'),fn($q)=>$q->where(fn($x)=>$x->whereHas('donor',fn($d)=>$d->where('name','like','%'.$request->search.'%'))->orWhereHas('item',fn($i)=>$i->where('name','like','%'.$request->search.'%'))));
        $query->when($request->filled('item_id'),fn($q)=>$q->where('item_id',$request->item_id))->when($request->filled('donor_id'),fn($q)=>$q->where('donor_id',$request->donor_id))->when($request->filled('from'),fn($q)=>$q->whereDate('date_received','>=',$request->from))->when($request->filled('to'),fn($q)=>$q->whereDate('date_received','<=',$request->to));
        return view('donations.index',['donations'=>$query->latest('date_received')->latest()->paginate(10)->withQueryString(),'items'=>Item::orderBy('name')->get(),'donors'=>Donor::orderBy('name')->get()]);
    }
    public function create(Request $request){ return view('donations.create',['donation'=>new Donation(['item_id'=>$request->item_id,'date_received'=>today()]),'items'=>Item::orderBy('name')->get(),'donors'=>Donor::orderBy('name')->get()]); }
    public function store(StoreDonationRequest $request){ $this->inventory->createDonation($request->validated()); return $this->success('Donation recorded and inventory updated.'); }
    public function show(Donation $donation){ return view('donations.show',['donation'=>$donation->load(['donor','item'])]); }
    public function edit(Donation $donation){ return view('donations.edit',['donation'=>$donation,'items'=>Item::orderBy('name')->get(),'donors'=>Donor::orderBy('name')->get()]); }
    public function update(UpdateDonationRequest $request,Donation $donation){ $this->inventory->updateDonation($donation,$request->validated()); return $this->success('Donation and inventory updated successfully.'); }
    public function destroy(Donation $donation){ try{$this->inventory->deleteDonation($donation);}catch(ValidationException $e){return $this->conflict(collect($e->errors())->flatten()->first());} return $this->success('Donation deleted and inventory reversed.'); }
}
