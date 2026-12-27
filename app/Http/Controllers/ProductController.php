<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Brand;
use App\Models\Supplier;
use App\Models\Branch;
use App\Models\BranchProductStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'brand')->latest()->paginate(25);
        return view('products.index', compact('products'));
    }

    public function downloadImportTemplate()
    {
        $headers = [
            'name', 'name_ar', 'sku', 'barcode', 'category', 'brand', 'supplier',
            'type', 'model', 'color', 'size', 'quantity', 'min_stock_alert', 'purchase_price',
            'selling_price', 'tax_percent', 'is_active',
        ];

        return response()->streamDownload(function () use ($headers) {
            $handle = fopen('php://output', 'wb');
            fputcsv($handle, $headers);
            fputcsv($handle, [
                'Ray-Ban Aviator', '', 'RB-001', '6291234567890', 'Frames', 'Ray-Ban', '',
                'frame', 'RB3025', 'Black', '58', '10', '5', '250', '450', '0', '1',
            ]);
            fclose($handle);
        }, 'products-import-template.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function importCsv(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:10240', 'mimes:csv,txt'],
        ]);

        $requiredHeaders = ['name', 'category', 'purchase_price', 'selling_price'];
        $allowedHeaders = [
            'name', 'name_ar', 'sku', 'barcode', 'category', 'brand', 'supplier', 'type',
            'model', 'color', 'size', 'qty', 'quantity', 'min_stock_alert', 'purchase_price', 'selling_price',
            'tax_percent', 'is_active',
        ];

        $handle = fopen($request->file('file')->getRealPath(), 'rb');
        $rawHeaders = $handle ? fgetcsv($handle) : false;
        if ($rawHeaders === false) {
            throw ValidationException::withMessages(['file' => 'The CSV file is empty.']);
        }

        $headers = array_map(function ($header) {
            $header = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header);
            return strtolower(trim(str_replace([' ', '-'], '_', $header)));
        }, $rawHeaders);

        $missing = array_values(array_diff($requiredHeaders, $headers));
        $unknown = array_values(array_diff($headers, $allowedHeaders));
        if ($missing || $unknown || count($headers) !== count(array_unique($headers))) {
            if (is_resource($handle)) fclose($handle);
            $messages = [];
            if ($missing) $messages[] = 'Missing required columns: ' . implode(', ', $missing) . '.';
            if ($unknown) $messages[] = 'Unknown columns: ' . implode(', ', $unknown) . '.';
            if (count($headers) !== count(array_unique($headers))) $messages[] = 'The CSV contains duplicate column names.';
            throw ValidationException::withMessages(['file' => implode(' ', $messages)]);
        }

        $rows = [];
        $errors = [];
        $seenSkus = [];
        $seenBarcodes = [];
        $line = 1;

        while (($values = fgetcsv($handle)) !== false) {
            $line++;
            if (count(array_filter($values, fn ($value) => trim((string) $value) !== '')) === 0) continue;
            $values = array_pad($values, count($headers), null);
            $row = array_combine($headers, array_map(fn ($value) => trim((string) $value), array_slice($values, 0, count($headers))));
            $row += array_fill_keys($allowedHeaders, '');
            // `quantity` is the documented column; keep `qty` as a backwards-compatible alias.
            if ($row['qty'] === '' && $row['quantity'] !== '') $row['qty'] = $row['quantity'];
            $row['quantity'] = $row['qty'];
            $row['type'] = $this->normalizeProductType($row['type']);
            $row['is_active'] = $this->normalizeBoolean($row['is_active'] ?? '1');

            $validator = validator($row, [
                'name' => ['required', 'string', 'max:255'],
                'name_ar' => ['nullable', 'string', 'max:255'],
                'sku' => ['nullable', 'string', 'max:100'],
                'barcode' => ['nullable', 'string', 'max:100'],
                'category' => ['required', 'string', 'max:255'],
                'brand' => ['nullable', 'string', 'max:255'],
                'supplier' => ['nullable', 'string', 'max:255'],
                'purchase_price' => ['required', 'numeric', 'min:0'],
                'selling_price' => ['required', 'numeric', 'min:0'],
                'tax_percent' => ['nullable', 'numeric', 'min:0'],
                'qty' => ['nullable', 'integer', 'min:0'],
                'quantity' => ['nullable', 'integer', 'min:0'],
                'min_stock_alert' => ['nullable', 'integer', 'min:0'],
                'type' => ['required', 'in:frame,lens,contact_lens,reading_glasses,accessory'],
                'is_active' => ['boolean'],
            ]);

            $rowErrors = $validator->errors()->all();

            if ($row['sku'] !== '' && (Product::where('sku', $row['sku'])->exists() || isset($seenSkus[$row['sku']]))) {
                $rowErrors[] = "SKU '{$row['sku']}' already exists.";
            }
            if ($row['barcode'] !== '' && (Product::where('barcode', $row['barcode'])->exists() || isset($seenBarcodes[$row['barcode']]))) {
                $rowErrors[] = "Barcode '{$row['barcode']}' already exists.";
            }

            if ($rowErrors) {
                $errors[] = 'Row ' . $line . ': ' . implode(' ', $rowErrors);
            } else {
                $rows[] = [
                    'sku' => $row['sku'],
                    'barcode' => $row['barcode'] ?: null,
                    'name' => $row['name'],
                    'name_ar' => $row['name_ar'] ?: null,
                    'category_name' => $row['category'],
                    'brand_name' => $row['brand'],
                    'supplier_name' => $row['supplier'],
                    'type' => $row['type'],
                    'model' => $row['model'] ?: null,
                    'color' => $row['color'] ?: null,
                    'size' => $row['size'] ?: null,
                    'qty' => $row['qty'] === '' ? 0 : $row['qty'],
                    'min_stock_alert' => $row['min_stock_alert'] === '' ? 0 : $row['min_stock_alert'],
                    'purchase_price' => $row['purchase_price'],
                    'selling_price' => $row['selling_price'],
                    'tax_percent' => $row['tax_percent'] === '' ? 0 : $row['tax_percent'],
                    'is_active' => $row['is_active'] === '' ? true : $row['is_active'],
                ];
                $seenSkus[$row['sku']] = true;
                if ($row['barcode'] !== '') $seenBarcodes[$row['barcode']] = true;
            }
        }
        if (is_resource($handle)) fclose($handle);

        if ($errors) {
            throw ValidationException::withMessages(['file' => implode(' ', array_slice($errors, 0, 50))]);
        }
        if (!$rows) {
            throw ValidationException::withMessages(['file' => 'The CSV contains no product rows.']);
        }

        $branch = Branch::where('is_active', true)->orderBy('id')->first();
        if (!$branch) {
            throw ValidationException::withMessages(['file' => 'No active branch is configured for opening stock.']);
        }

        DB::transaction(function () use ($rows, $branch) {
            foreach ($rows as $row) {
                $qty = $row['qty'];
                $categoryName = $row['category_name'];
                $brandName = $row['brand_name'];
                $supplierName = $row['supplier_name'];
                unset($row['qty']);
                unset($row['category_name'], $row['brand_name'], $row['supplier_name']);

                $category = ProductCategory::whereRaw('LOWER(name) = ?', [strtolower($categoryName)])->first();
                if (!$category) {
                    $category = ProductCategory::create([
                        'name' => $categoryName,
                        'slug' => $this->uniqueCategorySlug($categoryName),
                        'type' => $row['type'],
                        'is_active' => true,
                    ]);
                }

                $brand = null;
                if ($brandName !== '') {
                    $brand = Brand::whereRaw('LOWER(name) = ?', [strtolower($brandName)])->first();
                    if (!$brand) $brand = Brand::create(['name' => $brandName, 'is_active' => true]);
                }

                $supplier = null;
                if ($supplierName !== '') {
                    $supplier = Supplier::whereRaw('LOWER(name) = ?', [strtolower($supplierName)])->first();
                    if (!$supplier) {
                        $supplier = Supplier::create([
                            'name' => $supplierName,
                            'code' => $this->uniqueSupplierCode(),
                            'is_active' => true,
                        ]);
                    }
                }

                $row['product_category_id'] = $category->id;
                $row['brand_id'] = $brand?->id;
                $row['supplier_id'] = $supplier?->id;
                $row['sku'] = $row['sku'] ?: $this->generateSku($row['name']);
                $row['barcode'] = $row['barcode'] ?: $this->generateBarcode();
                $product = Product::create($row);
                BranchProductStock::create([
                    'branch_id' => $branch->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'reorder_level' => $product->min_stock_alert,
                ]);
            }
        });

        return redirect()->route('products.index')->with('success', count($rows) . ' product(s) imported successfully.');
    }

    private function normalizeBoolean(?string $value): mixed
    {
        $value = strtolower(trim((string) $value));
        return match ($value) {
            '0', '0.0', 'false', 'no', 'n', 'inactive', 'disabled', 'i', 'off' => 0,
            // Blank, 1/0 values, Excel boolean exports, and Active/Inactive are supported.
            // Any other non-empty label is treated as active so harmless CSV formatting
            // differences do not prevent an otherwise valid product import.
            default => 1,
        };
    }

    private function normalizeProductType(?string $value): string
    {
        $value = strtolower(trim((string) $value));
        $value = str_replace(['-', ' '], '_', $value);

        return match ($value) {
            '', 'frame', 'frames', 'sunglasses', 'eyeglasses', 'spectacles', 'glass', 'glasses' => 'frame',
            'lens', 'lenses' => 'lens',
            'contact_lens', 'contact_lenses', 'contacts' => 'contact_lens',
            'reading_glasses', 'reading_glass', 'readers' => 'reading_glasses',
            'accessory', 'accessories' => 'accessory',
            default => $value,
        };
    }

    private function generateBarcode(): string
    {
        do {
            $barcode = (string) random_int(100000000000, 999999999999);
        } while (Product::where('barcode', $barcode)->exists());

        return $barcode;
    }

    private function uniqueCategorySlug(string $name): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $suffix = 2;
        while (ProductCategory::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $suffix++;
        }
        return $slug;
    }

    private function uniqueSupplierCode(): string
    {
        $sequence = (Supplier::max('id') ?? 0) + 1;
        do {
            $code = 'SUP-' . str_pad((string) $sequence++, 6, '0', STR_PAD_LEFT);
        } while (Supplier::where('code', $code)->exists());

        return $code;
    }

    public function create()
    {
        $categories = ProductCategory::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $branches = Branch::where('is_active', true)->orderBy('name')->get();
        return view('products.create', compact('categories', 'brands', 'suppliers', 'branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                => ['required', 'string', 'max:255'],
            'name_ar'             => ['nullable', 'string', 'max:255'],
            'sku'                 => ['nullable', 'string', 'max:100', 'unique:products,sku'],
            'barcode'             => ['nullable', 'string', 'max:100', 'unique:products,barcode'],
            'product_category_id' => ['required', 'exists:product_categories,id'],
            'brand_id'            => ['nullable', 'exists:brands,id'],
            'supplier_id'         => ['nullable', 'exists:suppliers,id'],
            'type'                => ['required', 'in:frame,lens,contact_lens,reading_glasses,accessory'],
            'model'               => ['nullable', 'string', 'max:255'],
            'color'               => ['nullable', 'string', 'max:100'],
            'size'                => ['nullable', 'string', 'max:100'],
            'quantity'            => ['nullable', 'integer', 'min:0'],
            'branch_id'           => ['nullable', 'exists:branches,id'],
            'min_stock_alert'     => ['nullable', 'integer', 'min:0'],
            'purchase_price'      => ['required', 'numeric', 'min:0'],
            'selling_price'       => ['required', 'numeric', 'min:0'],
            'tax_percent'         => ['nullable', 'numeric', 'min:0'],
            'is_active'           => ['boolean'],
            'description'         => ['nullable', 'string'],
        ]);

        $validated['sku'] = $validated['sku'] ?: $this->generateSku($validated['name']);
        $validated['barcode'] = $validated['barcode'] ?: $this->generateBarcode();
        $quantity = (int) ($validated['quantity'] ?? 0);
        $branchId = $validated['branch_id'] ?? null;
        unset($validated['quantity'], $validated['branch_id'], $validated['description']);

        if (!$branchId) {
            $branchId = Branch::where('is_active', true)->orderBy('id')->value('id');
            if (!$branchId) {
                throw ValidationException::withMessages(['branch_id' => 'An active branch is required to save product stock.']);
            }
        }

        DB::transaction(function () use ($validated, $quantity, $branchId) {
            $product = Product::create($validated);
            BranchProductStock::create([
                'branch_id' => $branchId,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'reorder_level' => $product->min_stock_alert,
            ]);
        });

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    private function generateSku(string $name): string
    {
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 3));
        if (!$prefix) {
            $prefix = 'PRD';
        }

        $seq = (Product::max('id') ?? 0) + 1;
        $sku = $prefix . '-' . str_pad((string)$seq, 6, '0', STR_PAD_LEFT);
        while (Product::where('sku', $sku)->exists()) {
            $seq++;
            $sku = $prefix . '-' . str_pad((string)$seq, 6, '0', STR_PAD_LEFT);
        }

        return $sku;
    }

    public function show(Product $product)
    {
        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        $categories = \App\Models\ProductCategory::orderBy('name')->get();
        $brands     = \App\Models\Brand::orderBy('name')->get();
        $suppliers  = \App\Models\Supplier::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories', 'brands', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'                => ['required', 'string', 'max:255'],
            'name_ar'             => ['nullable', 'string', 'max:255'],
            'sku'                 => ['required', 'string', 'max:100', 'unique:products,sku,' . $product->id],
            'barcode'             => ['nullable', 'string', 'max:100', 'unique:products,barcode,' . $product->id],
            'product_category_id' => ['required', 'exists:product_categories,id'],
            'brand_id'            => ['nullable', 'exists:brands,id'],
            'supplier_id'         => ['nullable', 'exists:suppliers,id'],
            'purchase_price'      => ['required', 'numeric', 'min:0'],
            'selling_price'       => ['required', 'numeric', 'min:0'],
            'tax_percent'         => ['nullable', 'numeric', 'min:0'],
            'is_active'           => ['boolean'],
            'description'         => ['nullable', 'string'],
        ]);

        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // Delete related stock records first
        \App\Models\BranchProductStock::where('product_id', $product->id)->delete();
        
        $product->delete();
        
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
