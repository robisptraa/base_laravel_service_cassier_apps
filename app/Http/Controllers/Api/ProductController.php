<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $products = Product::with('category')->get();
        
        $formattedProducts = $products->map(function ($product) {
            return [
                'id' => (string) $product->id,
                'name' => $product->name,
                'price' => (double) $product->price,
                'category' => $product->category->name,
                'imageUrl' => $product->image_url ?? '☕',
                'color' => $product->color ?? '#brown',
            ];
        });

        return $this->successResponse($formattedProducts, 'Products retrieved successfully');
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image_url' => 'nullable|string',
            'color' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first(), 422);
        }

        $product = Product::create($request->all());
        return $this->successResponse($product, 'Product created successfully', 201);
    }

    public function show(Product $product): JsonResponse
    {
        return $this->successResponse($product->load('category'), 'Product retrieved successfully');
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'price' => 'numeric',
            'category_id' => 'exists:categories,id',
            'image_url' => 'nullable|string',
            'color' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first(), 422);
        }

        $product->update($request->all());
        return $this->successResponse($product, 'Product updated successfully');
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->delete();
        return $this->successResponse(null, 'Product deleted successfully');
    }
}
