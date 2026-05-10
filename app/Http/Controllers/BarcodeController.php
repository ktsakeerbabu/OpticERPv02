<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarcodeLabel;
use App\Models\BarcodeLabelItem;
use App\Models\Product;
use App\Services\ZplGenerator;

class BarcodeController extends Controller
{
    public function index()
    {
        $labels = BarcodeLabel::with('items')->get();
        return view('barcode.index', compact('labels'));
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
            'width_mm' => 'required|integer',
            'height_mm' => 'required|integer',
            'dpi' => 'required|integer',
            'label_gap' => 'required|integer',
            'offset_mm' => 'required|integer',
            'speed' => 'required|integer',
            'darkness' => 'required|integer',
            'narrow_bar' => 'required|integer',
            'wide_bar' => 'required|integer',
            'rotate_180' => 'required|boolean',
            'disable_top_backup' => 'required|boolean',
            'barcode_height' => 'required|integer',
            'barcode_height_option' => 'required|string|max:20',
            'show_logo' => 'required|boolean',
            'logo_width' => 'required|integer',
            'logo_height' => 'required|integer',
            'logo_x' => 'required|integer',
            'logo_y' => 'required|integer',
        ]);

        BarcodeLabel::create($validated);

        return redirect()->route('barcode.setup')->with('success', 'Barcode label created successfully.');
    }

    public function update(Request $request, BarcodeLabel $barcodeLabel)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'symbology' => 'required|string|max:50',
            'font_family' => 'required|string|max:50',
            'width_mm' => 'required|integer',
            'height_mm' => 'required|integer',
            'dpi' => 'required|integer',
            'label_gap' => 'required|integer',
            'offset_mm' => 'required|integer',
            'speed' => 'required|integer',
            'darkness' => 'required|integer',
            'narrow_bar' => 'required|integer',
            'wide_bar' => 'required|integer',
            'rotate_180' => 'required|boolean',
            'disable_top_backup' => 'required|boolean',
            'barcode_height' => 'required|integer',
            'barcode_height_option' => 'required|string|max:20',
            'show_logo' => 'required|boolean',
            'logo_width' => 'required|integer',
            'logo_height' => 'required|integer',
            'logo_x' => 'required|integer',
            'logo_y' => 'required|integer',
        ]);

        $barcodeLabel->update($validated);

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
