<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Imports\StoresImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Log;

class StoreController extends Controller
{
    public function get_stores(Request $request)
    {
        $userId = Auth::id() ?? 1; // Fallback to 1 for testing if not authenticated
        $stores = Store::where('user_id', $userId)->paginate(5);
        $totalStores = Store::where('user_id', $userId)->count();
        $activeStores = Store::where('user_id', $userId)->where('is_active', true)->count();
        $mapStores = Store::where('user_id', $userId)->get(['id', 'name', 'latitude', 'longitude']);

        $settings = null;
        if (Auth::check()) {
            $settings = Auth::user()->setting()->firstOrCreate([
                'user_id' => Auth::id()
            ], [
                'map_lat' => 16.4637,
                'map_lng' => 107.5909,
                'map_zoom' => 10,
                'allowed_domains' => [],
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'stores' => $stores,
                'totalStores' => $totalStores,
                'activeStores' => $activeStores,
                'mapStores' => $mapStores,
                'settings' => $settings
            ]);
        }

        return view('dashboard', compact('stores', 'totalStores', 'activeStores', 'mapStores', 'settings'));
    }

    public function saveSettings(Request $request)
    {
        $request->validate([
            'map_lat' => 'required|numeric|between:-90,90',
            'map_lng' => 'required|numeric|between:-180,180',
            'map_zoom' => 'required|integer|min:1|max:20',
            'allowed_domains' => 'nullable|array',
        ]);

        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            $user->setting()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'map_lat' => $request->map_lat,
                    'map_lng' => $request->map_lng,
                    'map_zoom' => $request->map_zoom,
                    'allowed_domains' => $request->allowed_domains ?? [],
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Map settings saved successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Error saving map settings: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while saving settings.'
            ], 500);
        }
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'id' => 'nullable|integer|exists:stores,id',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'required|string',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'open_hours' => 'nullable|string|max:255',
            'weblink' => 'nullable|url|max:255',
            'booking_url' => 'nullable|url|max:255',
            'page_details' => 'nullable|string',
            'gmail' => 'nullable|email|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'is_active' => 'nullable|boolean',
            'img_local' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'icon_local' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:1024',
            'state' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:20',
        ]);

        try {
            $validatedData['user_id'] = Auth::id() ?? 1;
            $validatedData['is_active'] = $request->has('is_active') ? (bool)$request->is_active : true;

            if ($request->hasFile('img_local')) {
                $uploadedImgUrl = cloudinary()->uploadApi()->upload($request->file('img_local')->getRealPath(), [
                    'folder' => 'store-locator/images'
                ])['secure_url'];
                $validatedData['img_local'] = $uploadedImgUrl;
            }

            if ($request->hasFile('icon_local')) {
                $uploadedIconUrl = cloudinary()->uploadApi()->upload($request->file('icon_local')->getRealPath(), [
                    'folder' => 'store-locator/icons'
                ])['secure_url'];
                $validatedData['icon_local'] = $uploadedIconUrl;
            }

            if ($request->filled('id')) {
                // Update existing location
                $store = Store::where('id', $request->id)
                    ->where('user_id', Auth::id() ?? 1)
                    ->firstOrFail();

                // Handle explicit image removal
                if ($request->input('img_local_removed') == '1') {
                    $validatedData['img_local'] = null;
                }
                if ($request->input('icon_local_removed') == '1') {
                    $validatedData['icon_local'] = null;
                }

                $store->update($validatedData);
                $isUpdate = true;
            }
            else {
                // Create new location
                $store = Store::create($validatedData);
                $isUpdate = false;
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $isUpdate ? 'Location updated successfully!' : 'Location added successfully!',
                    'store' => $store
                ], $isUpdate ? 200 : 201);
            }

            return redirect()->back()->with('success', $isUpdate ? 'Location updated successfully!' : 'Location added successfully!');

        }
        catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error saving store location: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->except(['img_local', 'icon_local']) // Don't log full files
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred while saving the location.',
                    'error' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'An error occurred while saving the location: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $store = Store::where('id', $id)
                ->where('user_id', Auth::id() ?? 1)
                ->firstOrFail();

            $store->delete();

            return response()->json([
                'success' => true,
                'message' => 'Location deleted successfully!'
            ]);
        }
        catch (\Exception $e) {
            Log::error('Error deleting store location: ' . $e->getMessage(), [
                'store_id' => $id,
                'exception' => $e
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the location.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function importCSV(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        try {
            Excel::import(new StoresImport, $request->file('file'));
            
            return back()->with('success', 'The stores have been successfully imported!');
        } catch (\Exception $e) {
            return back()->with('error', 'File formatting error: ' . $e->getMessage());
        }
    }
}
