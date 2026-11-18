<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ReportController extends Controller {
    private function filtered(Request $request){ return Donation::with(['donor','item'])->when($request->filled('from'),fn($q)=>$q->whereDate('date_received','>=',$request->from))->when($request->filled('to'),fn($q)=>$q->whereDate('date_received','<=',$request->to)); }
    public function index(Request $request){
        $months=collect(range(11,0))->map(fn($n)=>now()->startOfMonth()->subMonths($n));
        $monthlyRaw=Donation::selectRaw("SUBSTR(date_received, 1, 7) as month, SUM(quantity) as total")->whereDate('date_received','>=',$months->first()->copy()->startOfMonth())->groupBy('month')->pluck('total','month');
        $topDonors=Donor::withSum('donations','quantity')->orderByDesc('donations_sum_quantity')->limit(5)->get();
        $categorySummary=Category::withSum('items as total','quantity')->orderBy('name')->get();
        return view('reports.index',['itemCount'=>Item::count(),'totalStock'=>Item::sum('quantity'),'donationCount'=>Donation::count(),'donorCount'=>Donor::count(),'lowStockCount'=>Item::lowStock()->count(),'donations'=>$this->filtered($request)->latest('date_received')->paginate(15)->withQueryString(),'monthLabels'=>$months->map->format('M Y'),'monthValues'=>$months->map(fn($m)=>(int)($monthlyRaw[$m->format('Y-m')]??0)),'topDonors'=>$topDonors,'categorySummary'=>$categorySummary]);
    }
    public function export(Request $request){ $file='donation-history-'.now()->format('Y-m-d').'.csv'; return response()->streamDownload(function()use($request){$out=fopen('php://output','w'); fputcsv($out,['Date Received','Donor','Item','Quantity','Unit','Notes']); $this->filtered($request)->orderBy('date_received')->chunk(500,function($rows)use($out){foreach($rows as $d)fputcsv($out,[$d->date_received->format('Y-m-d'),$d->donor->name,$d->item->name,$d->quantity,$d->item->unit,$d->notes]);}); fclose($out);},$file,['Content-Type'=>'text/csv']); }
}
