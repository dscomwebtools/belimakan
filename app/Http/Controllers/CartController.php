<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\BankAccount;
use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SettingAddress;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CartController extends Controller
{
    protected string $base;
    protected string $key;

    public function __construct()
    {
        $this->base = config('services.biteship_api.base');
        $this->key  = config('services.biteship_api.key');
    }

    function index(): View
    {
        return view('client.cart.index');
    }

    function checkout()
    {
        // INI KE HALAMAN CHECKOUT, BELUM ORDER. NANTI UNTUK ORDER ADA DI ORDERCONTROLLER
        $address = Address::where('user_id', auth()->user()->id)
            ->where('isMain', 1)->first();

        if (!$address) {  //jika tidak ada alamat utama maka ambil alamat yg pertama dibuat
            $address = Address::where('user_id', auth()->user()->id)->first();
        }

        // yg ini untuk dropdown
        $addresses = Address::orderByDesc('isMain')->where('user_id', auth()->user()->id)->get();

        if ($addresses->isEmpty()) {
            return redirect()->back()->withErrors(["no_address" => "Data alamat pengiriman tidak ditemukan, silahkan tambahkan data alamat Anda pada menu profile !"]);
        }

        $bank_accounts = BankAccount::all();

        return view('client.cart.checkout', compact('address', 'addresses', 'bank_accounts'));
    }

    function get_data()
    {
        if (!auth()->check()) {
            return response()->json([]);
        }

        $data = Cart::with('user', 'product.product_variant.product_detail.variant_value.variant', 'product_variant.product_detail.variant_value.variant', 'product.category', 'product.dimention', 'product.promo', 'product_variant', 'product.product_pictures', 'product_variant.bulk_prices')
            ->where('user_id', auth()->user()->id)
            ->latest()
            ->get();

        return response()->json($data);
    }

    function add_to_cart(Request $request)
    {
        $cart = Cart::firstWhere([
            'user_id' => auth()->user()->id,
            'product_id' => $request->product_id,
            'product_variant_id' => $request->product_variant_id
        ]);

        // JIKA VARIAN ADA MAKA AMBIL VARIANNYA, JIKA TIDAK ADA MAKA AMBIL VARIAN PERTAMA DARI PRODUCT ID
        if ($request->product_variant_id) {
            $product = ProductVariant::find($request->product_variant_id);
        } else {
            $product = ProductVariant::where('product_id', $request->product_id)->first();
        }

        // JIKA ADA CART MAKA TAMBAH QTY PERMINTAAN DARI USER
        $requestQty = $cart ? $cart->quantity + $request->quantity : $request->quantity;
        if ($product->stock < $requestQty) {
            return response()->json(['status' => 0, 'message' => 'Stok tidak mencukupi']);
        }

        // JIKA BARANG SUDAH ADA DI DALAM CART MAKA HANYA AKUMULASI QTY SAJA
        if ($cart) {
            $cart->quantity += $request->quantity;
        } else {
            // JIKA TIDAK ADA BARANG MAKA TAMBAH BARU
            $cart = new Cart();
            $cart->user_id = auth()->user()->id;
            $cart->product_id = $request->product_id;
            $cart->product_variant_id = $request->product_variant_id;
            $cart->quantity = $request->quantity;
        }
        $cart->save();

        return response()->json(['status' => 1]);
    }

    function update_qty(Request $request, Cart $cart)
    {
        // JIKA VARIAN ADA MAKA AMBIL VARIANNYA, JIKA TIDAK ADA MAKA AMBIL VARIAN PERTAMA DARI PRODUCT ID
        if ($cart->product_variant_id) {
            $product = ProductVariant::find($cart->product_variant_id);
        } else {
            $product = ProductVariant::where('product_id', $cart->product_id)->first();
        }

        $requestQty = $request->qty;
        if ($product->stock < $requestQty) {
            return response()->json(['status' => 0, 'message' => 'Stok tidak mencukupi']);
        }

        $cart->quantity = $request->qty;
        $cart->save();

        return response()->json(['status' => 1]);
    }

    function remove_item(Cart $cart)
    {
        // return $cart;
        $cart->delete();

        return response()->json(['status' => 1]);
    }

    function get_areas_single(Request $request)
    {
        $input = trim((string) $request->query('input', ''));
        if ($input === '') {
            return response()->json(['success' => true, 'areas' => []]);
        }

        try {
            $response = Http::timeout(10)->withHeaders([
                'authorization' => "{$this->key}",
                'content-type' => 'application/json',
            ])->get(rtrim($this->base ?: 'https://api.biteship.com', '/') . '/v1/maps/areas', [
                'countries' => 'ID',
                'type' => 'single',
                'input' => $input,
            ]);

            if (!$response->successful()) {
                return response()->json(['success' => false, 'areas' => []], $response->status());
            }

            $data = $response->json();
            if (!is_array($data) || !isset($data['areas']) || !is_array($data['areas'])) {
                return response()->json(['success' => false, 'areas' => []]);
            }

            return response()->json($data);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'areas' => []], 500);
        }
    }

    function cek_ongkir(Request $request)
    {
        $validated = $request->validate([
            'origin_area_id' => ['nullable', 'string'],
            'destination_area_id' => ['nullable', 'string'],
            'origin_latitude' => ['nullable', 'string'],
            'origin_longitude' => ['nullable', 'string'],
            'destination_latitude' => ['nullable', 'string'],
            'destination_longitude' => ['nullable', 'string'],
            'couriers' => ['required', 'string'],
            'items' => ['required', 'array']
        ]);

        $payload = [
            'couriers' => $validated['couriers'],
            'items'    => $validated['items'],
        ];

        if (!empty($validated['origin_area_id']) && !empty($validated['destination_area_id'])) {
            $payload['origin_area_id'] = $validated['origin_area_id'];
            $payload['destination_area_id'] = $validated['destination_area_id'];
        } else {
            $payload['origin_latitude'] = $validated['origin_latitude'];
            $payload['origin_longitude'] = $validated['origin_longitude'];
            $payload['destination_latitude'] = $validated['destination_latitude'];
            $payload['destination_longitude'] = $validated['destination_longitude'];
        }

        $response = Http::withHeaders([
            'authorization' => $this->key,
            'content-type'  => 'application/json',
        ])->post(
            'https://api.biteship.com/v1/rates/couriers',
            $payload
        );

        return response()->json($response->json());
    }

    function origin_address(Request $request)
    {
        $origin = SettingAddress::first();

        if (!$origin || (!$origin->area_id && (!$origin->latitude || !$origin->longitude))) {
            return response()->json([
                'success' => false,
                'message' => 'Origin address belum diatur'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $origin,
        ]);
    }
}
