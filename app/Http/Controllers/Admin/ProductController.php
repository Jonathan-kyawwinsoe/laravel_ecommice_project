<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    //create page

    public function createPage()
    {
        $categories = Category::select('id', 'name')->get();

        return view('admin.product.create', compact('categories'));
    }

    // product create
    public function create(Request $request)
    {
        $this->checkValidation($request, "create");
        $data = $this->getData($request);

        if ($request->hasFile("image")) {
            $fileName = uniqid() . $request->file("image")->getClientOriginalName();
            $request->file("image")->move(public_path() . "/productImage", $fileName);
            $data['image'] = $fileName;
        }

        Product::create($data);
        Alert::success('Success Title', 'Product Create successfully');
        return back();

    }

    // product List

    public function list($action = "default")
    {
        $products = Product::select('products.id', 'products.name', 'products.price', 'products.stock', 'products.image', 'products.category_id', 'categories.name as category_name')
            ->leftjoin('categories', 'products.category_id', 'categories.id')
            ->when(request('searchKey'), function ($query) {
                $query->whereAny(['products.name', 'products.price', 'categories.name'], 'like', '%' . request('searchKey') . '%');
            });

        if ($action == 'lowAmt') {
            $products = $products->where('stock', '<=', 3);
        }

        $products = $products->orderBy('products.created_at', 'desc')->get();

        return view('admin.product.list', compact('products'));
    }

    // delete process
    public function delete($id)
    {
        Product::where('id', $id)->delete();
        return back();
    }

    // Detail process
    public function detail($id)
    {
        $products = Product::select('products.id', 'products.name', 'products.price', 'products.image', 'products.stock', 'products.description', 'products.category_id', 'categories.name as category_name')
            ->leftjoin('categories', 'products.category_id', 'categories.id')->where('products.id', $id)->first();
        return view('admin.product.detail', compact('products', ));

    }

    // edit page

    public function edit($id)
    {
        $categories = Category::get();
        $product    = Product::where('id', $id)->first();
        return view('admin.product.edit', compact('product', 'categories'));
    }

    // get product data
    public function getData($request)
    {
        return [
            'name'        => $request->name,
            'price'       => $request->price,
            'category_id' => $request->categoryId,
            'description' => $request->description,
            'stock'       => $request->stock,

        ];
    }

    //  update process
    public function update(Request $request)
    {
        $this->checkValidation($request, 'update');

        $data = $this->getdata($request);

        if ($request->hasFile('image')) {
            $oldImage = $request->productImage;

            if (file_exists(public_path('productImage/' . $oldImage))) {
                unlink(public_path('productImage/' . $oldImage));
            }
            $fileName = uniqid() . $request->file("image")->getClientOriginalName();
            $request->file("image")->move(public_path() . "/productImage", $fileName);
            $data['image'] = $fileName;

        } else {
            $data['image'] = $request->productImage;
        }

        Product::where('id', $request->productId)->update($data);

        Alert::success('အောင်မြင်စွာပြီးမြောက်ခဲ့သည်။', 'Product Update အောင်မြင်သည်။');
        return to_route('product.list');
    }

    // check Valitation

    private function checkValidation($request, $action)
    {
        $rule = [
            'image'       => 'required|file|mimes:png,jpg,jpeg,svg,gif',
            'name'        => 'required|min:2|max:30|unique:products,name,' . $request->productId,
            'categoryId'  => 'required',
            'price'       => 'required|numeric|min:2',
            'stock'       => 'required|numeric|min:1|max:999',
            'description' => 'required|max:2000',
        ];
        $rule['image'] = $action == 'create' ? 'required|file|mimes:png,jpg,jpeg,svg,gif' : 'file|mimes:png,jpg,jpeg,svg,gif';

        $message = [
            'image'       => 'ပုံအကွက် လိုအပ်သည်။',
            'name'        => 'အမည်အကွက် လိုအပ်သည်။',
            'categoryId'  => 'အမျိုးအစား ID အကွက် လိုအပ်သည်။။',
            'price'       => 'စျေးနှုန်းအကွက်လိုအပ်သည်။',
            'stock'       => 'စတော့အကွက် လိုအပ်သည်။',
            'description' => 'ဖော်ပြချက်အကွက် လိုအပ်သည်။',

        ];

        $request->validate($rule, $message);

    }

}
