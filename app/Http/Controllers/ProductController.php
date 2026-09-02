<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $product = Product::all();
        return response()->json($product, $status = 200);
    }

    // storing a product in the database
    public function store(StoreProductRequest $request)
    {
        // Check if the user is an admin
        if (!auth()->user()->hasRole('admin')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Validate the request
        $validated = $request->validated();
        $shopId = $validated['shop_id'];

        // Verify the shop belongs to the authenticated admin
        $shop = auth()->user()->shops()->find($shopId);
        if (!$shop) {
            return response()->json(['message' => 'You can only add products to your own shops.'], 403);
        }

        // Handle image upload or assign default image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('product_images', 'public');
        } else {
            $validated['image'] = 'images/defaults/default_product_img.jpg';
        }

        // Create the product
        $product = Product::create($validated);

        return response()->json([
            'message' => 'Product created successfully!',
            'data' => $product,
        ], 201);
    }


    public function update(UpdateProductRequest $request, $id)
    {
        $product = product::findOrFail($id);
        $product->update($request->validated());
        return response()->json($product, $status = 200);
    }

    public function show($id)
    {
        $product = product::findOrFail($id);
        return response()->json($product, $status = 200);
    }


    // delete a product
    public function destroy($id)
    {
        if (!auth()->user()->hasRole('admin')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $product = product::findOrFail($id);
        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ], 200);
    }


    // product search by the name
    public function search(Request $request)
    {
        $product_name = $request->input('product_name');

        $products = Product::where('name', 'LIKE', "%{$product_name}%")->get();

        if ($products->isEmpty()) {
            return response()->json(['message' => 'No products found.'], 404);
        }

        return response()->json(['products' => $products], 200);
    }


    // get all products in the shop from the shop ID
    public function productsInShop(Request $request)
    {
        $shop_id = $request->input('shop_id');

        $products = Product::where('shop_id', $shop_id)->get();

        if ($products->isEmpty()) {
            return response()->json(['message' => 'No products found.'], 404);
        }

        return response()->json(['products' => $products], 200);
    }
}
