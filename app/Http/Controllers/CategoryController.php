<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    public function category(){
        $categories =Category::get();
        return view('agronomist.categories', compact('categories'));
    }

    public function create(Request $request){
        $request->validate([
            'category' => 'required|string',
            'description' => 'required|string',
       ]);

       $category = new Category();
       $category->category = $request->category;
       $category->description = $request->description;
       if($category->save()){
         return back()->with('success', 'Category created succesfully');
       }else{
         return back()->with('error', 'An error occured try later');
       };

    }

  public function getCategory($id)
  {
      $category = Category::find($id);

      if (!$category) {
          return response()->json(['message' => 'Category not found'], 404);
      }

      return response()->json($category);
  } 

    public function updateCategory(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            '_category'   => 'required|string|max:255',
            '_description'  => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 422,
                'errors' => $validator->errors()
            ], 422);
        }

        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'category not found'], 404);
        }

        $category->category   = $request->_category;
        $category->description  = $request->_description;
        $category->save();

        return response()->json([
            'status' => 200,
            'message' => 'Category updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json(['message' => 'Category not found.'], 404);
        }

        $category->delete();

        return response()->json(['status' => 200, 'message' => 'Category deleted successfully.']);
    }
}
