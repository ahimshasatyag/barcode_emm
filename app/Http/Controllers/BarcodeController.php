<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barcode;
use App\Models\Product;
use App\Models\ProductLocation;

class BarcodeController extends Controller
{
    public function index(Request $request)
    {
        $query = Barcode::with(['product', 'location'])->orderByDesc('date');
        $productFilter = trim((string) $request->query('product', ''));
        if ($productFilter !== '' && strcasecmp($productFilter, 'Semua produk') !== 0) {
            $query->whereHas('product', function ($q) use ($productFilter) {
                $q->where('nm_product', $productFilter);
            });
        }
        $barcodes = $query->paginate(10)->appends($request->query());
        $products = Product::pluck('nm_product')->filter()->unique()->values();
        return view('barcode.barcodelist', [
            'barcodes' => $barcodes,
            'products' => $products,
        ]);
    }

    public function create()
    {
        $products = Product::pluck('nm_product')->filter()->unique()->values();
        $locations = ProductLocation::pluck('location_name')->filter()->unique()->values();
        return view('barcode.barcodecreate', [
            'products' => $products,
            'locations' => $locations,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product' => 'required|string',
            'location' => 'required|string',
            'sn' => 'required|string|max:255',
        ]);
        $product = Product::where('nm_product', $data['product'])->first();
        $location = ProductLocation::where('location_name', $data['location'])
            ->orWhere('full_name', $data['location'])->first();
        Barcode::create([
            'id_product' => $product->id ?? null,
            'id_product_locations' => $location->id ?? null,
            'sn' => $data['sn'],
            'date' => now(),
            'status' => 'SUCCESS',
        ]);
        return redirect()->route('barcode.list');
    }

    public function products(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 20;
        $query = Product::query()
            ->select('nm_product')
            ->whereNotNull('nm_product')
            ->distinct();
        if ($term !== '') {
            $query->where('nm_product', 'like', '%' . $term . '%');
        }
        $total = (clone $query)->count();
        $items = $query->orderBy('nm_product')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get()
            ->map(function ($r) {
                return ['id' => $r->nm_product, 'text' => $r->nm_product];
            });
        $more = ($page * $perPage) < $total;
        return response()->json([
            'results' => $items,
            'pagination' => ['more' => $more],
        ]);
    }

    public function locations(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 20;
        $query = ProductLocation::query()
            ->select(['location_name', 'full_name'])
            ->where(function ($q) use ($term) {
                if ($term !== '') {
                    $q->where('location_name', 'like', '%' . $term . '%')
                      ->orWhere('full_name', 'like', '%' . $term . '%');
                }
            });
        $total = (clone $query)->count();
        $rows = $query->orderBy('location_name')->orderBy('full_name')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();
        $names = [];
        foreach ($rows as $r) {
            $names[] = $r->location_name ?: $r->full_name;
        }
        $names = array_values(array_unique(array_filter($names)));
        $items = array_map(function ($name) {
            return ['id' => $name, 'text' => $name];
        }, $names);
        $more = ($page * $perPage) < $total;
        return response()->json([
            'results' => $items,
            'pagination' => ['more' => $more],
        ]);
    }

    public function totals(Request $request)
    {
        return $this->jsonSuccess(['barcode_total' => Barcode::totalCount()]);
    }
}

