<?php
namespace App\Http\Controllers;
use App\Enums\Role;
use App\Models\User;
use App\Services\UserAdministration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['search'=>'nullable|string|max:255','role'=>['nullable',Rule::enum(Role::class)],'status'=>'nullable|in:active,inactive']);
        $users = User::query()
            ->when($filters['search'] ?? null, fn ($query,$value) => $query->where(fn ($q) => $q->where('name','like','%'.$value.'%')->orWhere('email','like','%'.$value.'%')))
            ->when($filters['role'] ?? null, fn ($query,$role) => $query->where('role',$role))
            ->when($filters['status'] ?? null, fn ($query,$status) => $query->where('is_active',$status === 'active'))
            ->orderBy('name')->orderBy('id')->paginate(10)->withQueryString();
        return view('users.index', compact('users'));
    }
    public function create() { return $this->edit(new User); }
    public function edit(User $user) { return view('users.form', compact('user')); }
    public function store(Request $request, UserAdministration $service) { return $this->update($request,new User,$service); }
    public function update(Request $request, User $user, UserAdministration $service)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>['required','email','max:255',Rule::unique('users')->ignore($user)],
            'role'=>['required',Rule::enum(Role::class)],
            'is_active'=>'required|boolean',
            'password'=>[$user->exists ? 'nullable' : 'required','confirmed',Password::defaults()],
        ]);
        $service->save($request->user(),$user,$data);
        return $this->success('User saved.');
    }
    public function destroy(Request $request, User $user, UserAdministration $service)
    {
        $service->save($request->user(),$user,delete:true);
        return $this->success('User deleted.');
    }
}
