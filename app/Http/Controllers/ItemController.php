<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
class ItemController extends Controller {
    public function __construct(private \App\Services\InventoryService $inventory) {}
    public function index(Request $request) {
        $query=Item::with('category')->withCount('donations');
        $query->when($request->filled('search'), fn($q)=>$q->where(fn($x)=>$x->where('name','like','%'.$request->search.'%')->orWhere('description','like','%'.$request->search.'%')));
        $query->when($request->filled('category_id'), fn($q)=>$q->where('category_id',$request->category_id));
        match($request->stock_status){'ok'=>$query->whereColumn('quantity','>','low_stock_threshold'),'low'=>$query->where('quantity','>',0)->whereColumn('quantity','<=','low_stock_threshold'),'out'=>$query->where('quantity',0),default=>null};
        $sort=in_array($request->sort,['name','quantity'])?$request->sort:'name'; $direction=$request->direction==='desc'?'desc':'asc';
        return view('items.index',['items'=>$query->orderBy($sort,$direction)->paginate(10)->withQueryString(),'categories'=>Category::orderBy('name')->get()]);
    }
    public function create(){ return view('items.create',['categories'=>Category::orderBy('name')->get()]); }
    public function store(StoreItemRequest $request){ $item=$this->inventory->createItem($request->validated()); return $this->success('Item created successfully.'); }
    public function show(Item $item){ return view('items.show',['item'=>$item->load('category')->loadCount('donations'),'donations'=>$item->donations()->with('donor')->latest('date_received')->paginate(10)]); }
    public function edit(Item $item){ return view('items.edit',['item'=>$item,'categories'=>Category::orderBy('name')->get()]); }
    public function update(UpdateItemRequest $request,Item $item){ $this->inventory->updateItem($item,$request->validated()); return $this->success('Item updated successfully.'); }
    public function destroy(Item $item){ if(!$this->inventory->deleteItem($item)) return $this->conflict('This item has donation history and cannot be deleted.'); return $this->success('Item deleted successfully.'); }
}
