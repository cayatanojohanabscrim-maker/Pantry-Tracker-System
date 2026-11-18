<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('profile.edit', ['user'=>$request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>['required','email','max:255',Rule::unique('users')->ignore($user)],
            'password'=>['nullable','confirmed',Password::defaults()],
            'current_password'=>'required_with:password|nullable|current_password',
        ]);
        $user->fill(collect($data)->except('current_password')->filter(fn ($value) => $value !== null)->all())->save();
        return $this->success('Profile updated.');
    }
}
