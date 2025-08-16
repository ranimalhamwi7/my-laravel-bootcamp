<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
   public function index(){
     return User::paginate(10);
    }
     public function create(Request $request){
        return user::create([
        "name"=>$request->name,
        'email'=>$request->email,
        'password'=>$request->password,
        'birthday'=>$request->birthday,
        'avatar_path'=>$request->avatar_path
        ]);
         if (isset($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
    } }
      public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email'=> 'sometimes|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|string|min:6',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        }

        $user->update($validated);
        return response()->json($user);
    }
   public function delete(Request $id){
return User::where('id',$id)->delete();
    }
}
