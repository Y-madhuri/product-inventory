<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Path to the JSON data file (relative to storage/app).
     */
    private string $dataFile = 'products.json';

    /* ─────────────────────────────────────────────────────────────────
     |  Private helpers
     └───────────────────────────────────────────────────────────────── */

    /**
     * Load products from JSON store, ordered by created_at ascending.
     */
    private function loadProducts(): array
    {
        if (! Storage::exists($this->dataFile)) {
            Storage::put($this->dataFile, '[]');
            return [];
        }

        $raw      = Storage::get($this->dataFile);
        $products = json_decode($raw, true);

        if (! is_array($products)) {
            return [];
        }

        usort($products, fn ($a, $b) => strcmp($a['created_at'], $b['created_at']));

        return $products;
    }

    /**
     * Persist the products array back to the JSON store.
     */
    private function saveProducts(array $products): void
    {
        Storage::put(
            $this->dataFile,
            json_encode(array_values($products), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    /* ─────────────────────────────────────────────────────────────────
     |  Routes
     └───────────────────────────────────────────────────────────────── */

    /**
     * GET /products
     * Render the main page (form + table).
     */
    public function index()
    {
        $products = $this->loadProducts();
        return view('products.index', compact('products'));
    }

    /**
     * GET /products/table   (AJAX – returns the <table> partial only)
     */
    public function table()
    {
        $products = $this->loadProducts();
        return view('products.table', compact('products'));
    }

    /**
     * POST /products
     * Store a new product entry — AJAX, returns JSON.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'min:2', 'max:150'],
            'quantity'     => ['required', 'integer', 'min:0'],
            'price'        => ['required', 'numeric', 'min:0'],
        ]);

        $products = $this->loadProducts();

        $newProduct = [
            'id'           => (string) Str::uuid(),
            'product_name' => $validated['product_name'],
            'quantity'     => (int)    $validated['quantity'],
            'price'        => (float)  $validated['price'],
            'created_at'   => Carbon::now()->toDateTimeString(),
        ];

        $products[] = $newProduct;
        $this->saveProducts($products);

        return response()->json([
            'success' => true,
            'message' => 'Product saved successfully.',
            'product' => $newProduct,
        ], 201);
    }

    /**
     * PUT /products/{id}
     * Update an existing product — AJAX, returns JSON.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'min:2', 'max:150'],
            'quantity'     => ['required', 'integer', 'min:0'],
            'price'        => ['required', 'numeric', 'min:0'],
        ]);

        $products = $this->loadProducts();
        $found    = false;

        foreach ($products as &$product) {
            if ($product['id'] === $id) {
                $product['product_name'] = $validated['product_name'];
                $product['quantity']     = (int)   $validated['quantity'];
                $product['price']        = (float) $validated['price'];
                $found = true;
                break;
            }
        }
        unset($product);

        if (! $found) {
            return response()->json(['success' => false, 'message' => 'Product not found.'], 404);
        }

        $this->saveProducts($products);

        return response()->json(['success' => true, 'message' => 'Product updated successfully.']);
    }

    /**
     * DELETE /products/{id}
     * Remove a product entry — AJAX, returns JSON.
     */
    public function destroy(string $id)
    {
        $products = $this->loadProducts();
        $original = count($products);

        $products = array_filter($products, fn ($p) => $p['id'] !== $id);

        if (count($products) === $original) {
            return response()->json(['success' => false, 'message' => 'Product not found.'], 404);
        }

        $this->saveProducts($products);

        return response()->json(['success' => true, 'message' => 'Product deleted.']);
    }
}
