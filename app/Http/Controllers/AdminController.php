<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class AdminController extends Controller
{
    public function index(){
        $products = Product::count();
        $categories = Category::count();
        $users = User::count();
        $totalSales = DB::table('sales')->sum('total');

        return view('admin.index' ,compact(
            'users',
            'products',
            'categories',
            'totalSales'
        ));
    }

    public function user(){
        $users = User::get();
        return view('admin.users', compact('users'));
    }

    public function store(Request $request){

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|digits:10|unique:users,phone',
            'password'=> 'required|string',
       ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->role = $request->role;
        $user->status = "active";

        $user->password = Hash::make($request->password);
        $res = $user->save();
        // if ($res) {
        //    return back()->with('success','User registered succesfully');
        // }else{
        //     return back()->with('error','something went wrong');
        // }

        return response()->json([
            'status' => 200,
            'message' => 'user added successfully!'
        ]);
    }

    public function getUser($id){
        $user = User::findOrFail($id);

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role,
            'status' => $user->status,
        ]);
    }


    public function updateUser(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            '_name'   => 'required|string|max:255',
            '_email'  => 'required|email|unique:users,email,' . $id,
            '_phone'  => 'required|string|max:15',
            '_role'   => 'required|in:admin,agronomist,user', // customize as per your roles
            '_status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->name   = $request->_name;
        $user->email  = $request->_email;
        $user->phone  = $request->_phone;
        $user->role   = $request->_role;
        $user->status = $request->_status;
        $user->save();

        return response()->json([
            'status' => 200,
            'message' => 'User updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        $user->delete();

        return response()->json(['status' => 200, 'message' => 'User deleted successfully.']);
    }


}
