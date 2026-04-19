<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductStock;
use App\Models\Product;
use App\Models\Center;
use App\Http\Requests\ProductStockRequest;

class ProductStockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productStocks = ProductStock::with(['product', 'center'])->orderBy('id', 'desc')->get();
        return view('admin.super-admin.product-stocks.index', compact('productStocks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        $centers = Center::all();
        return view('admin.super-admin.product-stocks.create', compact('products', 'centers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductStockRequest $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'center_id' => 'required|exists:centers,id',
            'quantity' => 'required|integer|min:0',
        ]);

        // This handles your UNIQUE constraint automatically
            $stock = ProductStock::updateOrCreate(
                ['product_id' => $request->product_id, 'center_id' => $request->center_id],
                [
                    'quantity' => \DB::raw("quantity + $request->quantity"),
                    'low_stock_limit' => $request->low_stock_limit ?? 5
                ]
            );
        return redirect()->route('product-stocks.index')->with('success', 'Product Stock added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $productStock = ProductStock::findOrFail(($id));
        $products = Product::all();
        $centers = Center::all();
        return view('admin.super-admin.product-stocks.edit',compact('productStock','products','centers'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(ProductStockRequest $request, string $id)
    {
        $productStock = ProductStock::findOrFail($id);

        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'center_id' => 'required|exists:centers,id',
            'quantity' => 'required|integer|min:0',
            'low_stock_limit' => 'required|integer|min:1',
        ]);

        // Check if another stock record exists with same product & center
        $exists = ProductStock::where('product_id', $data['product_id'])
            ->where('center_id', $data['center_id'])
            ->where('id', '!=', $productStock->id)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['product_id' => 'Stock for this product already exists in the selected center.']);
        }

        $productStock->update($data);

        return redirect()->route('product-stocks.index')->with('success', 'Product Stock updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $productStock = ProductStock::findOrFail($id);
        $productStock->delete();
        return redirect()->route('product-stocks.index')->with('success', 'Product Stock deleted successfully!');

    }
}
