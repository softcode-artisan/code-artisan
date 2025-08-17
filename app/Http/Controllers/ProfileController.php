<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index(){
        $user = Auth::user();
        $user = Auth::user()->role;
            if(auth()->user()->role == 'admin'){
                return view('admin.profile');
            }
            elseif(auth()->user()->role == 'agronomist'){
                return view('agronomist.profile');
            }
            elseif(auth()->user()->role == 'user'){
                return view('user.profile');
            }
            else{
                return redirect()->route('index')->with('error', 'invalid login details');
            }
        return view('admin.profile');
    }

    public function updatePassword(Request $request, $id){
        dd($request->all());
    }

   public function updateProfile(Request $request, $id){
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|digits:10',
        ]);

        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        $user->save();
        return response()->json([
            'status' => 200,
            'message' => 'Profile Updated successfully!'
        ]);
   } 

}
