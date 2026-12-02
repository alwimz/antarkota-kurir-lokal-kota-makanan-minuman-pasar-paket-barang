<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAddressRequest;
use App\Models\CustomerAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class CustomerAddressController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $addresses = CustomerAddress::with('zone:id,code,name,subdistricts')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar alamat favorit.',
            'data' => $addresses,
        ]);
    }

    public function store(StoreAddressRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = $request->user();

        $address = DB::transaction(function () use ($data, $user): CustomerAddress {
            $makeDefault = (bool) ($data['is_default'] ?? false) || ! $user->addresses()->exists();
            if ($makeDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $addr = new CustomerAddress;
            $addr->fill($data);
            $addr->user_id = $user->id;
            $addr->is_default = $makeDefault;
            $addr->save();

            return $addr->load('zone:id,code,name,subdistricts');
        });

        return response()->json([
            'success' => true,
            'message' => 'Alamat favorit berhasil ditambahkan.',
            'data' => $address,
        ], 201);
    }

    public function update(StoreAddressRequest $request, CustomerAddress $address): JsonResponse
    {
        Gate::authorize('update', $address);
        $data = $request->validated();

        $updated = DB::transaction(function () use ($data, $address, $request): CustomerAddress {
            if (! empty($data['is_default'])) {
                $request->user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
            }
            $address->fill($data);
            $address->is_default = (bool) ($data['is_default'] ?? $address->is_default);
            $address->save();

            return $address->load('zone:id,code,name,subdistricts');
        });

        return response()->json([
            'success' => true,
            'message' => 'Alamat favorit berhasil diperbarui.',
            'data' => $updated,
        ]);
    }

    public function destroy(CustomerAddress $address): JsonResponse
    {
        Gate::authorize('delete', $address);
        $address->delete();

        return response()->json([
            'success' => true,
            'message' => 'Alamat favorit berhasil dihapus.',
        ]);
    }
}
