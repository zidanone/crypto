<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Rules\FileTypeValidate;

class CategoryController extends Controller
{
    public function list()
    {
        $pageTitle  = "Category List";
        $categories = Category::paginate(getPaginate(10));

        return view('admin.category.index',compact('pageTitle','categories'));
    }


    public function store(Request $request, $id = 0)
    {
        $request->validate([
            'name' => [
                'required',
                function ($attribute, $value, $fail) use ($id) {
                    if (!$value) {
                        return;
                    }

                    $exists = Category::where('name', $value)->when($id, fn($query) => $query->where('id', '!=', $id))->exists();

                    if ($exists) {
                        $fail("The $attribute already exists.");
                    }
                },
            ],
            'icon'          => 'required',
            'description'   => 'required|string'
        ]);


        if(!$id)
        {
            $notify[] = ['success', 'Category has been added successfully'];
        }
        else{
            $notify[]           = ['success', 'Category has been updated successfully'];
        }

        $category = $id ? Category::findOrFail($id) : new Category();
        $category->name         = $request->name;
        $category->description  = $request->description;
        $category->icon         = $request->icon;
        $category->save();

        return back()->withNotify($notify);
    }

    public function status($id)
    {
        $category = Category::where('id', $id)->firstOrFail();
        $category->status = $category->status == 1 ? 0 : 1;
        $category->save();

        $message = $category->status == 1
            ? $category->name.' enabled successfully'
            : $category->name.' disabled successfully';

        $notify[] = ['success', $message];
        return back()->withNotify($notify);
    }

}
