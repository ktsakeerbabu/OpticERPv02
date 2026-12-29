<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarcodeLabel;
use App\Models\BarcodeLabelItem;
use App\Models\Product;
use App\Services\ZplGenerator;

class BarcodeController extends Controller
{
    private function saveLabel(Request $request, BarcodeLabel $label, array $attributes): void
    {
        $fields = $request->validate([
            'items' => 'sometimes|array|max:40',
            'items.*.field_name' => 'required|string|in:company,item_code,item_name,price,barcode,human_readable_barcode,color,size,brand,part_model,supplier,comments',
            'items.*.x_mm' => 'required|numeric|min:0|max:150',
            'items.*.y_mm' => 'required|numeric|min:0|max:150',
            'items.*.font_size' => 'required|integer|min:1|max:30',
            'items.*.visible' => 'sometimes|boolean',
        ]);
        foreach (['rotate_180', 'disable_top_backup', 'show_logo'] as $key) {
            $attributes[$key] = $request->boolean($key);
        }
        \Illuminate\Support\Facades\DB::transaction(function () use ($label, $attributes, $fields) {
            $label->fill($attributes)->save();
            if (array_key_exists('items', $fields)) {
                $label->items()->delete();
                foreach ($fields['items'] as $item) {
                    $item['visible'] = (bool) ($item['visible'] ?? false);
                    $label->items()->create($item);
                }
            }
        });
    }

    public function index()
    {
        $labels = BarcodeLabel::with('items')->get();
        return view('barcode.setup', compact('labels'));
    }

    public function setup()
    {
        $labels = BarcodeLabel::with('items')->get();
        return view('barcode.setup', compact('labels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'symbology' => 'required|string|max:50',
            'font_family' => 'required|string|max:50',
            'width_mm' => 'required|integer|between:1,150',
            'height_mm' => 'required|integer|between:1,150',
            'dpi' => 'required|integer|in:203,300,600',
            'label_gap' => 'required|integer',
            'offset_mm' => 'required|integer',
            'speed' => 'required|integer',
            'darkness' => 'required|integer',
            'narrow_bar' => 'required|integer',
            'wide_bar' => 'required|integer',
            'rotate_180' => 'sometimes|boolean',
            'disable_top_backup' => 'sometimes|boolean',
            'barcode_height' => 'required|integer',
            'barcode_height_option' => 'required|string|max:20',
            'show_logo' => 'sometimes|boolean',
            'logo_width' => 'required|integer',
            'logo_height' => 'required|integer',
            'logo_x' => 'required|integer',
            'logo_y' => 'required|integer',
        ]);

        $this->saveLabel($request, new BarcodeLabel(), $validated);

        return redirect()->route('barcode.setup')->with('success', 'Barcode label created successfully.');
    }

    public function update(Request $request, BarcodeLabel $barcodeLabel)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'symbology' => 'required|string|max:50',
            'font_family' => 'required|string|max:50',
            'width_mm' => 'required|integer|between:1,150',
            'height_mm' => 'required|integer|between:1,150',
            'dpi' => 'required|integer|in:203,300,600',
            'label_gap' => 'required|integer',
            'offset_mm' => 'required|integer',
            'speed' => 'required|integer',
            'darkness' => 'required|integer',
            'narrow_bar' => 'required|integer',
            'wide_bar' => 'required|integer',
            'rotate_180' => 'sometimes|boolean',
            'disable_top_backup' => 'sometimes|boolean',
            'barcode_height' => 'required|integer',
            'barcode_height_option' => 'required|string|max:20',
            'show_logo' => 'sometimes|boolean',
            'logo_width' => 'required|integer',
            'logo_height' => 'required|integer',
            'logo_x' => 'required|integer',
            'logo_y' => 'required|integer',
        ]);

        $this->saveLabel($request, $barcodeLabel, $validated);

        return redirect()->route('barcode.setup')->with('success', 'Barcode label updated successfully.');
    }

    public function destroy(BarcodeLabel $barcodeLabel)
    {
        $barcodeLabel->delete();
        return redirect()->route('barcode.setup')->with('success', 'Barcode label deleted successfully.');
    }

    public function print(Request $request, $id)
    {
        $label = BarcodeLabel::with('items')->findOrFail($id);
        $product = Product::findOrFail($request->get('product_id'));

        $data = [
            'company' => config('app.name', 'AL DAR OPTICS'),
            'item_code' => $product->sku,
            'item_name' => $product->name,
            'price' => number_format($product->selling_price, 2),
            'barcode' => $product->barcode ?? $product->sku,
            'human_readable_barcode' => $product->barcode ?? $product->sku,
            'color' => $product->color ?? '',
            'size' => $product->size ?? '',
            'cost_code' => number_format($product->purchase_price, 2),
            'comments' => $product->description ?? '',
            'brand' => $product->brand ? $product->brand->name : '',
            'part_model' => $product->model ?? '',
            'prod_date' => $product->created_at->format('Y-m-d'),
            'expiry_date' => '', // Needs to be added to model if required
            'supplier' => $product->supplier ? $product->supplier->name : '',
            'origin' => '', // Needs to be added to model if required
        ];

        $zplService = new ZplGenerator($label->dpi);
        $zpl = $zplService->generate($label, $data);

        return response($zpl, 200)
            ->header('Content-Type', 'text/plain');
    }

    public function preview($id)
    {
        $label = BarcodeLabel::with('items')->findOrFail($id);
        return view('barcode.preview', compact('label'));
    }
}
