<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // show all products that the user ordered
    public function index(): JsonResponse
    {
        $orders = Order::with('products')->where('user_id', auth()->id())->get();

        return response()->json([
            'message' => 'Orders retrieved successfully!',
            'data' => $orders,
        ]);
    }

    // show a single product
    public function show($id): JsonResponse
    {
        try {
            $order = Order::with('products')->findOrFail($id);

            if ($order->user_id !== auth()->id()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            $order->load('products'); // Load related products

            return response()->json([
                'message' => 'Order details retrieved successfully!',
                'data' => $order,
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Order not found.'], 404);
        }
    }


    public function store(StoreOrderRequest $request): JsonResponse
    {
        $validated = $request->validated();

        // Ensure the user is authenticated
        if (!auth()->check()) {
            return response()->json(['message' => 'User not authenticated'], 401);
        }

        $user = auth()->user();
        $totalCost = 0;

        // Calculate the total cost and validate product availability
        foreach ($validated['products'] as $product) {
            $productModel = Product::find($product['product_id']);

            if (!$productModel || $productModel->quantity < $product['quantity']) {
                return response()->json([
                    'message' => "You ordered more than available for product ID: {$product['product_id']}",
                ], 400);
            }

            $totalCost += $productModel->price * $product['quantity'];
        }

        // Check if the user has enough balance in their wallet
        if ($user->wallet < $totalCost) {
            return response()->json([
                'message' => 'Insufficient wallet balance to place this order.',
            ], 400);
        }

        // Deduct the total cost from the user's wallet
        $user->decrement('wallet', $totalCost);

        // Select a random driver
        $driver = User::where('role', 'driver')->inRandomOrder()->first();

        if (!$driver) {
            return response()->json(['message' => 'No drivers available.'], 422);
        }

        // Create the order
        $order = Order::create([
            'user_id' => $user->id,
            'driver_id' => $driver->id,
            'status' => 'in-transit',
        ]);

        // Attach products to the order and adjust product quantities
        foreach ($validated['products'] as $product) {
            $productModel = Product::findOrFail($product['product_id']);

            $order->products()->attach($product['product_id'], ['quantity' => $product['quantity']]);
            $productModel->decrement('quantity', $product['quantity']);
        }

        return response()->json([
            'message' => 'Order created successfully!',
            'data' => [
                'order' => $order,
                'driver' => $driver,
                'products' => $validated['products'],
                'remaining_wallet' => $user->wallet,
            ]
        ], 201);
    }


    // update the status of an order
    public function updateStatus(Request $request, $id)
    {
        // Validate the request
        $validated = $request->validate([
            'status' => 'required|in:in-transit,delivered',
        ]);

        // Find the order
        $order = Order::findOrFail($id);

        // Ensure the authenticated user is the assigned driver
        if (auth()->id() !== $order->driver_id) {
            return response()->json(['message' => 'Unauthorized: You are not assigned to this order.'], 403);
        }

        // change only one way
        $allowedTransitions = [
            'in-transit' => ['delivered'],   // Can only transition from in-transit to delivered
            'delivered' => [],               // No transitions allowed from delivered
        ];

        if (
            isset($allowedTransitions[$order->status]) &&
            !in_array($validated['status'], $allowedTransitions[$order->status])
        ) {
            return response()->json([
                'message' => "Invalid status transition from '{$order->status}' to '{$validated['status']}'.",
            ], 400);
        }

        // Update the status
        $order->status = $validated['status'];
        $order->save();

        return response()->json([
            'message' => 'Order status updated successfully!',
            'order' => $order,
        ], 200);
    }


    // delete an Order
    public function destroy($id): JsonResponse
    {
        try {
            $order = Order::findOrFail($id);

            if ($order->user_id !== auth()->id()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            // Restore product quantities
            foreach ($order->products as $product) {
                $product->increment('quantity', $product->pivot->quantity);
            }

            $order->delete();

            return response()->json(['message' => 'Order canceled successfully!']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Order not found']);
        }
    }
}
