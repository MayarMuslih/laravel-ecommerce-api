<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShopRequest;
use App\Http\Requests\UpdateShopRequest;
use App\Models\Product;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ShopController extends Controller
{
    public function index()
    {
        $shop = Shop::all();
        return response()->json($shop, $status = 200);
    }

    public function store(Request $request)
    {
        // Ensure only admins can create a shop
        if (!auth()->user()->hasRole('admin')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Validate the shop details, excluding owner_id
        $request->validate([
            'name' => 'required|string|max:255|unique:shops,name',
            'address' => 'required|string|max:255',
        ]);

        // Create the shop and set the owner_id to the authenticated user's ID
        $shop = Shop::create([
            'name' => $request->name,
            'address' => $request->address,
            'owner_id' => auth()->id(),
        ]);

        return response()->json(['message' => 'Shop created successfully!', 'data' => $shop], 201);
    }


    public function update(UpdateShopRequest $request, $id)
    {
        $shop = Shop::findOrFail($id);
        $shop->update($request->validated());
        return response()->json($shop, $status = 200);
    }

    public function show($id)
    {
        $shop = Shop::findOrFail($id);
        return response()->json($shop, $status = 200);
    }

    public function destroy($id)
        {
            if (!auth()->user()->hasRole('admin')) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            $shop = Shop::findOrFail($id);
            $shop->delete();

            return response()->json([
                'message' => 'Shop deleted successfully'
            ], 200);
        }



    public function search(Request $request)
    {
        $shop_name = $request->input('shop_name');

        $shops = Shop::where('name', 'LIKE', "%{$shop_name}%")->get();

        if ($shops->isEmpty()) {
            return response()->json(['message' => 'No shops found.'], 404);
        }

        return response()->json(['shops' => $shops], 200);
    }
}
