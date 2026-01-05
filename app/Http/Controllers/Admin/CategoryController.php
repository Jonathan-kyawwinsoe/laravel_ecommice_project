<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryController extends Controller
{
    //direct category list
    public function list()
    {
        $categories = Category::orderBy('created_at', 'desc')->paginate(3);
        return view('admin.category.list', compact('categories'));
    }
    // category create
    public function create(Request $request)
    {
        $this->checkValidation($request);
        Category::create([
            'name' => $request->categoryName,
        ]);
        Alert::success('Success Title', 'Category create successfully');
        return back();

    }

    // delete process
    public function delete($id)
    {
        Category::where('id', $id)->delete();
        return back();
    }

    // edit page
    public function edit($id)
    {
        $category = Category::where('id', $id)->first();
        return view('admin.category.edit', compact('category'));
    }

    // update category
    public function update($id, Request $request)
    {
        $request['id'] = $id;
        $this->checkValidation($request);

        Category::where('id', $id)->update([
            'name' => $request->categoryName,
        ]);

        Alert::success('Success Title', 'Category update successfully');
        return to_route('category.list');

    }

    // check validation
    private function checkValidation($request)
    {
        $request->validate([
            'categoryName' => 'required|min:1|max:30|unique:categories,name,' . $request->id,
        ], [
            'categoryName.require' => 'category name is require',
        ]);
    }
}
