<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\Address;
use App\Models\BankAccount;
use App\Models\Order;
use App\Models\SettingAddress;
use App\Models\Testimonial;
use App\Http\Requests\UpdateTestimonialRequest;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    protected string $base;
    protected string $key;

    public function __construct()
    {
        $this->base = config('services.biteship_api.base');
        $this->key  = config('services.biteship_api.key');
    }
    function index(Request $request): View
    {
        $orders = Order::where('user_id', auth()->user()->id)->get();

        $validated = $request->validate([
            'name' => ['string', 'nullable'],
        ]);

        $data = Order::with(['order_detail.product', 'order_detail.product.product_pictures', 'order_detail.product.product_variant.bulk_prices'])->where('user_id', auth()->user()->id)->latest();

        $testimonial = Testimonial::where('user_id', auth()->id())->first();

        $user = auth()->user();

        $notifications = Notification::where(function ($q) use ($user) {
            // ambil notifikasi pribadi (langsung ke user_id)
            $q->where('user_id', $user->id)
                // atau notifikasi yang dikaitkan lewat pivot
                ->orWhereHas('users', function ($q) use ($user) {
                    $q->where('users.id', $user->id);
                });
        })
            ->with(['users' => function ($q) use ($user) {
                $q->where('users.id', $user->id)
                    ->select('users.id');
            }])
            ->latest()
            ->get();

        if (isset($validated["name"])) {
            $data = $data->where('name', 'like', '%' . $validated["name"] . '%');
        }

        $bank_accounts = BankAccount::all();
        // dd($bank_accounts);

        $numb_per_page = $request['numb_per_page'] ?? 10;

        $data = $data->paginate($numb_per_page)->appends(array_merge($validated, ['numb_per_page' => $numb_per_page]));
        $indexNumber = (request()->input('page', 1) - 1) * $numb_per_page;

        return view('client.profile.index', compact('data', 'indexNumber', 'validated', 'numb_per_page', 'testimonial', 'bank_accounts', 'notifications'));
        // return view('client.profile.index', compact('orders'));
    }

    function indexAdmin(): View
    {
        return view('admin.profile.index');
    }

    function indexAdminAddress(): View
    {
        $data = SettingAddress::first();
        return view('admin.profile.address', compact('data'));
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(UpdateProfileRequest $request)
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return response()->json(['status' => 'profile-updated']);
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function update_photo(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        /** @var \App\Models\User $user */
        $user = auth()->user();
        $path = $request->file('photo')->store('profile-photos', 'public');

        // Optionally, delete the old image if exists
        if ($user->img) {
            Storage::delete($user->img);
        }

        $user->img = $path;
        $user->save();

        return response()->json(['imgPath' => Storage::url($path)]);
    }

    private function validateAreaArray(mixed $area, string $expectedAreaId): ?array
    {
        if (!is_array($area) || ($area['id'] ?? null) !== $expectedAreaId) {
            return null;
        }

        $areaFields = [
            'name',
            'administrative_division_level_1_name',
            'administrative_division_level_2_name',
            'administrative_division_level_3_name',
        ];

        foreach ($areaFields as $field) {
            if (!isset($area[$field]) || !is_string($area[$field]) || trim($area[$field]) === '') {
                return null;
            }
        }

        $postalCode = $area['postal_code'] ?? null;
        if (!(is_string($postalCode) || is_int($postalCode)) || trim((string) $postalCode) === '') {
            return null;
        }

        $area['postal_code'] = (string) $postalCode;

        return $area;
    }

    /**
     * Resolve Biteship area metadata from posted Select2 JSON, existing record,
     * or the supported Biteship single-area search endpoint (never /v1/maps/areas/{id},
     * which returns 403 for API key auth).
     */
    private function resolveAreaData(string $areaId, ?string $areaDataJson = null, ?object $existingRecord = null): ?array
    {
        if (is_string($areaDataJson) && trim($areaDataJson) !== '') {
            $decoded = json_decode($areaDataJson, true);
            $validated = $this->validateAreaArray($decoded, $areaId);
            if ($validated !== null) {
                return $validated;
            }
        }

        if ($existingRecord && ($existingRecord->area_id ?? null) === $areaId) {
            $fromExisting = $this->validateAreaArray([
                'id' => $existingRecord->area_id,
                'name' => $existingRecord->area_name,
                'administrative_division_level_1_name' => $existingRecord->province,
                'administrative_division_level_2_name' => $existingRecord->city,
                'administrative_division_level_3_name' => $existingRecord->district,
                'postal_code' => $existingRecord->postal_code,
            ], $areaId);

            if ($fromExisting !== null) {
                return $fromExisting;
            }
        }

        $searchInput = preg_match('/IDZ(\d+)$/', $areaId, $matches) ? $matches[1] : $areaId;

        try {
            $response = Http::timeout(10)->withHeaders([
                'authorization' => $this->key,
                'content-type' => 'application/json',
            ])->get(rtrim($this->base, '/') . '/v1/maps/areas', [
                'countries' => 'ID',
                'type' => 'single',
                'input' => $searchInput,
            ]);

            if (!$response->successful()) {
                Log::warning('Biteship area search failed while resolving address area.', [
                    'status' => $response->status(),
                    'area_id' => $areaId,
                    'search_input' => $searchInput,
                    'provider_message' => $response->body(),
                ]);
                return null;
            }

            foreach ($response->json('areas', []) as $candidate) {
                $validated = $this->validateAreaArray($candidate, $areaId);
                if ($validated !== null) {
                    return $validated;
                }
            }

            Log::warning('Biteship area search did not return a matching area_id.', [
                'area_id' => $areaId,
                'search_input' => $searchInput,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Biteship area search exception while resolving address area.', [
                'area_id' => $areaId,
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }

    function store_address(Request $request)
    {
        $validated = $request->validateWithBag('address_store', [
            'name' => ['required', 'string'],
            'address' => ['required', 'string'],
            'noteForCurrier' => ['nullable', 'string'],
            'recipient' => ['required', 'string'],
            'area_id' => ['required', 'string'],
            'area_data' => ['nullable', 'json'],
            'hp' => ['required', 'string', 'regex:/^(?:\+62|62|0)8[1-9][0-9]{6,9}$/'],
            'isMain' => ['nullable', 'string'],
            'latitude_store'  => ['nullable', 'numeric', 'between:-90,90'],
            'longitude_store' => ['nullable', 'numeric', 'between:-180,180'],
        ], [
            'hp.regex' => 'Format nomor HP tidak valid',
        ]);

        $area = $this->resolveAreaData($validated['area_id'], $validated['area_data'] ?? null);

        if ($area === null) {
            return redirect()->back()
                ->withErrors(['area_id' => 'Daerah tidak valid atau gagal mengambil data daerah. Silakan pilih ulang.'], 'address_store')
                ->withInput();
        }

        $user_id = auth()->user()->id;

        $address = new Address();
        $address->name = $validated['name'];
        $address->address = $validated['address'];
        $address->noteForCurrier = $validated['noteForCurrier'] ?? null;
        $address->recipient = $validated['recipient'];
        $address->hp = $validated['hp'];
        $address->latitude = $validated['latitude_store'] ?? $request->latitude_update ?? null;
        $address->longitude = $validated['longitude_store'] ?? $request->longitude_update ?? null;
        $address->isMain = $request->boolean('isMain');
        $address->user_id = $user_id;
        $address->area_id = $validated['area_id'];
        $address->area_name = $area['name'];
        $address->province = $area['administrative_division_level_1_name'];
        $address->city = $area['administrative_division_level_2_name'];
        $address->district = $area['administrative_division_level_3_name'];
        $address->postal_code = $area['postal_code'];

        DB::transaction(function () use ($address, $request, $user_id) {
            // JADIKAN ALAMAT YANG LAIN BUKAN UTAMA JIKA DATA YANG BARU INI DIBAUT MENJADI UTAMA
            if ($request->boolean('isMain')) {
                Address::where('user_id', $user_id)->update(['isMain' => false]);
            }

            $address->save();
        });

        return redirect()->route('client.profile')->with('success', 'Alamat berhasil ditambahkan.');
    }

    function update_address(Request $request, Address $address)
    {
        $validated = $request->validateWithBag('address_update', [
            'name'            => ['required', 'string'],
            'address'         => ['required', 'string'],
            'noteForCurrier'  => ['nullable', 'string'],
            'recipient'       => ['required', 'string'],
            'area_id'         => ['required', 'string'],
            'area_data'       => ['nullable', 'json'],
            'hp'              => ['required', 'string', 'regex:/^(?:\+62|62|0)8[1-9][0-9]{6,9}$/'],
            'isMain'          => ['nullable', 'string'],
            'latitude_update' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude_update'=> ['nullable', 'numeric', 'between:-180,180'],
        ], [
            'hp.regex' => 'Format nomor HP tidak valid',
        ]);

        $area = $this->resolveAreaData($validated['area_id'], $validated['area_data'] ?? null, $address);

        if ($area === null) {
            return redirect()->back()
                ->withErrors(['area_id' => 'Daerah tidak valid atau gagal mengambil data daerah. Silakan pilih ulang.'], 'address_update')
                ->withInput();
        }

        $address->name = $validated['name'];
        $address->address = $validated['address'];
        $address->noteForCurrier = $validated['noteForCurrier'] ?? null;
        $address->recipient = $validated['recipient'];
        $address->hp = $validated['hp'];
        $address->latitude = $validated['latitude_update'] ?? $request->latitude_store ?? null;
        $address->longitude = $validated['longitude_update'] ?? $request->longitude_store ?? null;
        $address->area_id = $area['id'];
        $address->area_name = $area['name'];
        $address->province = $area['administrative_division_level_1_name'];
        $address->city = $area['administrative_division_level_2_name'];
        $address->district = $area['administrative_division_level_3_name'];
        $address->postal_code = $area['postal_code'];

        if ($request->has('isMain')) {
            $address->isMain = $request->boolean('isMain');
        }

        DB::transaction(function () use ($address, $request) {
            // JADIKAN ALAMAT YANG LAIN BUKAN UTAMA JIKA ALAMAT INI DIBAUT MENJADI UTAMA
            if ($request->boolean('isMain')) {
                Address::where('user_id', $address->user_id)->update(['isMain' => false]);
            }

            $address->save();
        });

        return redirect()->route('client.profile')->with('success', 'Alamat berhasil diubah.');
    }

    function destroy_address(Address $address)
    {
        $address->delete();

        return redirect()->route('client.profile')->with('success', 'Alamat berhasil dihapus.');
    }

    public function save_testimonial(UpdateTestimonialRequest $request)
    {
        $validated = $request->validated();

        $user_id = auth()->id();

        Testimonial::updateOrCreate(
            ['user_id' => $user_id], // search condition
            [
                'message' => $validated['message'],
                'show' => 0,
            ]
        );

        return back()->with('success', 'Testimonial berhasil disimpan!');
    }

    function update_address_admin(Request $request)
    {
        $validated = $request->validateWithBag('address_update', [
            'name'       => ['required', 'string'],
            'address'    => ['required', 'string'],
            'hp'         => ['required', 'string', 'regex:/^(?:\+62|62|0)8[1-9][0-9]{6,9}$/'],
            'latitude'   => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'  => ['nullable', 'numeric', 'between:-180,180'],
            'area_id'    => ['required', 'string'],
            'area_data'  => ['nullable', 'json'],
        ], [
            'hp.regex' => 'Format nomor HP tidak valid',
        ]);

        $address = SettingAddress::first() ?? new SettingAddress();
        $area = $this->resolveAreaData($validated['area_id'], $validated['area_data'] ?? null, $address->exists ? $address : null);

        if ($area === null) {
            return back()
                ->withErrors(['area_id' => 'Daerah tidak valid atau gagal mengambil data daerah. Silakan pilih ulang.'], 'address_update')
                ->withInput();
        }

        // 🔹 Update field yang diperlukan saja
        $address->fill([
            'name'        => $validated['name'],
            'address'     => $validated['address'],
            'hp'          => $validated['hp'],
            'email'       => "dscomputerwebtools@gmail.com",
            'latitude'    => $validated['latitude'] ?? "",
            'longitude'   => $validated['longitude'] ?? "",
            'area_id'     => $area["id"],
            'area_name'   => $area["name"],
            'province'    => $area["administrative_division_level_1_name"],
            'city'        => $area["administrative_division_level_2_name"],
            'district'    => $area["administrative_division_level_3_name"],
            'postal_code' => $area["postal_code"],
        ]);

        DB::transaction(fn() => $address->save());

        return redirect()->route('admin-profile.address')->with('success', 'Alamat berhasil diubah.');
    }
}
