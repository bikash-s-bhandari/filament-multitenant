<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $request, string $storeSlug): JsonResponse
    {

        // Store find garnu
        $store = Store::where('slug', $storeSlug)
            ->where('is_active', true)
            ->firstOrFail();
            

        // Validate
        $validated = $request->validate([
            'customer_name'         => 'required|string|max:255',
            'customer_email'        => 'required|email|max:255',
            'notes'                 => 'nullable|string',
            'items'                 => 'required|array|min:1',
            'items.*.product_id'    => 'required|integer|exists:products,id',
            'items.*.quantity'      => 'required|integer|min:1',
        ]);



        DB::beginTransaction();

        try {
            $total = 0;
            $orderItems = [];

            // Sabai products validate + total calculate garnu
            foreach ($validated['items'] as $item) {
                $product = Product::where('id', $item['product_id'])
                    ->where('store_id', $store->id)       // same store ko product matra
                    ->where('is_active', true)
                    ->firstOrFail();

                if ($product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "'{$product->name}' ko stock pugdaina. Available: {$product->stock}",
                    ]);
                }

                $lineTotal = $product->price * $item['quantity'];
                $total += $lineTotal;

                $orderItems[] = [
                    'product'    => $product,
                    'quantity'   => $item['quantity'],
                    'unit_price' => $product->price,
                ];
            }

            // Order create garnu
            $order = Order::create([
                'store_id'       => $store->id,
                'customer_name'  => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'notes'          => $validated['notes'] ?? null,
                'total'          => $total,
                'status'         => 'pending',
            ]);

            // Order items save + stock deduct garnu
            foreach ($orderItems as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item['product']->id,
                    'quantity'   => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data'    => [
                    'order_id'       => $order->id,
                    'status'         => $order->status,
                    'total'          => $order->total,
                    'customer_name'  => $order->customer_name,
                    'customer_email' => $order->customer_email,
                    'items_count'    => count($orderItems),
                ],
            ], 201);

        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Order create garna sakiyena',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
