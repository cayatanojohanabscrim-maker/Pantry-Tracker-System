<?php
namespace App\Http\Controllers;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
class ActivityLogController extends Controller
{
    public function __invoke(Request $request)
    {
        $filters = $request->validate(['search'=>'nullable|string|max:255','user_id'=>'nullable|integer','action'=>'nullable|string|max:50']);
        $logs = ActivityLog::with('user')
            ->when($filters['search'] ?? null, fn ($query, $value) => $query->where('description','like','%'.$value.'%'))
            ->when($filters['user_id'] ?? null, fn ($query, $value) => $query->where('user_id',$value))
            ->when($filters['action'] ?? null, fn ($query, $value) => $query->where('action',$value))
            ->latest('id')->paginate(20)->withQueryString();
        return view('activity.index',['logs'=>$logs,'users'=>User::withTrashed()->orderBy('name')->get()]);
    }
}
