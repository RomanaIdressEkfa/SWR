<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorPNG;

class BarcodeController extends Controller
{
    public function show(Request $request, Product $product)
    {
        $qty = (int) $request->input('qty', 1);

        // Use product barcode or fallback to ID padded with zeros
        $barcodeValue = $product->barcode ?: str_pad($product->id, 8, '0', STR_PAD_LEFT);
        
        $generator = new BarcodeGeneratorPNG();
        $barcode = base64_encode($generator->getBarcode($barcodeValue, $generator::TYPE_CODE_128));
        
        return view('admin.products.barcode', compact('product', 'barcode', 'barcodeValue', 'qty'));
    }
}
