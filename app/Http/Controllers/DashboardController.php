<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barcode;
use App\Models\Product;
use App\Models\ProductLocation;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $barcodeTotal = Barcode::totalCount();
        $scanned = Barcode::query()->whereRaw('UPPER(COALESCE(status, "")) = ?', ['SUCCESS'])->count();
        $unscanned = max(0, $barcodeTotal - $scanned);
        $productTotal = Product::totalCount();
        $locationTotal = ProductLocation::totalCount();
        return view('dashboard', compact('barcodeTotal', 'scanned', 'unscanned', 'productTotal', 'locationTotal'));
    }
}
