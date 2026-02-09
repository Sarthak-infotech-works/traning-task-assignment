<?php

namespace App\Http\Controllers\product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
  // load add product view
  public function loadAddProductView()
  {
    return view('content.project.products.add-product');
  }

  // load list product view
  public function loadListProductView()
  {
    return view('content.project.products.list-product');
  }
  // add product
  public function addProduct(Request $request)
  {

    $validator = Validator::make($request->all(), [
      'name' => 'required|string|max:40',
      'description' => 'required|string|max:40',
      'sku' => 'sometimes|string|max:40',
      'barcode' => 'sometimes|string|max:25',
      // 'image' => [
      //   'required',
      //   'string',
      //   'max:2048',
      //   'mimes:jpg, jpeg, png, web',
      // ],
      'image' => [
        'required',
        'string',
        'regex:/^products\/.+\.(jpg|jpeg|png|webp)$/i',
      ],
      'base_price' => 'required|integer',
      'discounted_price' => 'required|integer',
      'category' => [
        'required',
        Rule::in(["Men's Clothing", "Women's Clothing", "Kid's Clothing"]),
      ],
      'status' => [
        'required',
        Rule::in(["Published", "Inactive"]),
      ],
      'qty' => 'required|integer'
    ]);

    if ($validator->fails()) {

      // redirect the user on the listing page and show the error on list page using proper alert message
    }

    $product = Product::create($validator->validated());

    return redirect()->route('list-product')->with("success", "Product added successfully");
  }


  // fetch products
  public function fetch()
  {
    $products = Product::latest()->paginate(10);
    return view('list-product', ['products' => $products]);
  }

  // get product by id
  public function getProductById($product_id)
  {
    $product = Product::find($product_id);
    // so after clicking on the view product button the pop up modal with all the info of product should pop with read only info

  }

  // edit product
  public function updateProduct(Request $request, $product_id)
  {
    $validator = Validator::make($request->all(), [
      'name' => 'sometimes|string|max:40',
      'sku' => 'sometimes|string|max:40|unique',
      'barcode' => 'sometimes|string|max:25',
      'image' => [
        'sometimes',
        'image',
        'max:2048',
        Rule::mimes(['jpg', 'jpeg', 'png', 'web']),
      ],
      'base_price' => 'sometimes|integer|digits:8',
      'discounted_price' => 'sometimes|integer|digits:6',
      'category' => [
        'sometimes',
        Rule::in(["Men's Clothing", "Women's Clothing", "Kid's Clothing"]),
      ],
      'status' => [
        'sometimes',
        Rule::in(["Published", "Inactive"]),
      ],
    ]);
    if ($validator->fails()) {
      // redirect the user on the listing page and show the error on list page using proper alert message
    }
    $product = Product::find($product_id);
    $product->update($validator->validated());
    $product->save();
    return redirect()->route(''); // redirect to list route
  }

  // delete product
  public function deleteProduct($product_id)
  {

    $product = Product::find($product_id);
    $product->delete();
    return redirect()->route(''); // redirect to the list route with sweet alert deletion successfull
  }
}
