<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Session;
use Hash;

class AuthController extends Controller
{
    public function index(){
        return view('auth.login');
    }

    public function login(Request $request){
        // return dd($request->all());
        $credentials = $request->validate([
            'email'=>'required',
            'password'=>'required',
        ]);


        if(Auth::attempt($credentials)){

            $user = Auth::user();
            // Store in session
            Session::put('username', $user->name);
            Session::put('email', $user->email);
            Session::put('user_id', $user->id); 
            $name= Auth::user()->name;
            $user = Auth::user()->role;
            $status = Auth::user()->status;
            if($status == 'inactive'){
                return redirect()->route('login')->with('error', 'Sorry '.$name.' Your Account Is not active, Contact System Admin');
            }
            if(auth()->user()->role == 'admin'){
                return redirect('admin/dashboard');
            }
            elseif(auth()->user()->role == 'agronomist'){
                return redirect('agronomist/dashboard');
            }
            elseif(auth()->user()->role == 'user'){
                return redirect('user/dashboard');
            }
            else{
                return redirect()->route('index')->with('error', 'invalid login details');
            }
        }else{
            return redirect('login')->with('error', 'Invalid login details');
        }
    }


    public function logout(){
        Session::flush();
        Auth::logout();
        return redirect('login')->with('success','logout successfully...');
    }

    public function updatePassword(Request $request){
        
         $request->validate([
            'current_password' => ['required'],
            'new_password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',      // at least one lowercase letter
                'regex:/[A-Z]/',      // at least one uppercase letter
                'regex:/[0-9]/',      // at least one digit
                'regex:/[\W_]/',      // at least one special char
                'confirmed'           // new_password_confirmation must match
            ],
        ], [
            'new_password.regex' => 'Password must contain uppercase, lowercase, number and special character.'
        ]);

        $user = Auth::user();

        // Check if current password matches
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Current password is incorrect'], 422);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['message' => 'Password changed successfully']);
    }
    public function notfound(){
        // return view('errors.404');
        // OR USE
        abort(404);
        // $user = Auth::user()->role;
        // if ($user->role === 'agronomist'){
        //     return view('agronomist.index');
        // }
        // elseif($user->role === 'admin'){
        //     return view('admin.index');
        // }
        // elseif($user->role === 'user'){
        //     return view('user.index');
        // }
        // else
        // return redirect('logout')->with('error', 'login to start your session');
        
    }
}
