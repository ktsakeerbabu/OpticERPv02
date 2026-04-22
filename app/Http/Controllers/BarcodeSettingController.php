<?php

namespace App\Http\Controllers;

use App\Models\BarcodeSetting;
use App\Models\BarcodeField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;

class BarcodeSettingController extends Controller
{
    public function index()
    {
        $settings = BarcodeSetting::with('fields')->get();
        return view('barcode.setup', compact('settings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'style_name'            => 'required|string|max:255',
            'symbology'             => 'required|string',
            'label_width'           => 'required|numeric',
            'label_height'          => 'required|numeric',
            'label_gap'             => 'nullable|numeric',
            'offset'                => 'nullable|numeric',
            'speed'                 => 'nullable|integer',
            'darkness'              => 'nullable|integer',
            'rotate_180'            => 'nullable|boolean',
            'disable_top_backup'    => 'nullable|boolean',
            'lines'                 => 'nullable|integer',
            'characters'            => 'nullable|integer',
            'printer_port'          => 'nullable|string',
            'printer_language'      => 'nullable|string',
            'default_printer'       => 'nullable|string',
            'barcode_height_option' => 'nullable|string',
            'barcode_height_val'    => 'nullable|integer',
            'show_logo'             => 'nullable|boolean',
            'logo_width'            => 'nullable|integer',
            'logo_height'           => 'nullable|integer',
            'disable_currency'      => 'nullable|boolean',
            'avoid_decimal'         => 'nullable|boolean',
            'text_font'             => 'nullable|string',
            'fields'                => 'required|array'
        ]);

        return DB::transaction(function() use ($data) {
            $setting = BarcodeSetting::create(Arr::except($data, ['fields']));
            
            foreach ($data['fields'] as $field) {
                $setting->fields()->create($field);
            }

            return response()->json(['success' => true, 'setting' => $setting->load('fields')]);
        });
    }

    public function update(Request $request, BarcodeSetting $barcodeSetting)
    {
        $data = $request->validate([
            'style_name'            => 'required|string|max:255',
            'symbology'             => 'required|string',
            'label_width'           => 'required|numeric',
            'label_height'          => 'required|numeric',
            'label_gap'             => 'nullable|numeric',
            'offset'                => 'nullable|numeric',
            'speed'                 => 'nullable|integer',
            'darkness'              => 'nullable|integer',
            'rotate_180'            => 'nullable|boolean',
            'disable_top_backup'    => 'nullable|boolean',
            'lines'                 => 'nullable|integer',
            'characters'            => 'nullable|integer',
            'printer_port'          => 'nullable|string',
            'printer_language'      => 'nullable|string',
            'default_printer'       => 'nullable|string',
            'barcode_height_option' => 'nullable|string',
            'barcode_height_val'    => 'nullable|integer',
            'show_logo'             => 'nullable|boolean',
            'logo_width'            => 'nullable|integer',
            'logo_height'           => 'nullable|integer',
            'disable_currency'      => 'nullable|boolean',
            'avoid_decimal'         => 'nullable|boolean',
            'text_font'             => 'nullable|string',
            'fields'                => 'required|array'
        ]);

        return DB::transaction(function() use ($data, $barcodeSetting) {
            $barcodeSetting->update($data);
            $barcodeSetting->fields()->delete();
            
            foreach ($data['fields'] as $field) {
                $barcodeSetting->fields()->create($field);
            }

            return response()->json(['success' => true]);
        });
    }

    public function destroy(BarcodeSetting $barcodeSetting)
    {
        $barcodeSetting->delete();
        return response()->json(['success' => true]);
    }
}
