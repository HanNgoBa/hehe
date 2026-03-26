<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Store;
use App\Models\UserSetting;
use Illuminate\Http\Request;

class EmbedController extends Controller
{
    public function getMap(Request $request)
    {
        $apiKey = $request->query('key');

        $user = User::where('embed_key', $apiKey)->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized: Invalid API Key'
            ], 401);
        }

        if (!$user->is_active) {
            return response()->json([
                'status' => 'error',
                'message' => 'Your account has been deactivated. Please contact support.'
            ], 403);
        }

        if ($user->plan_expires_at && $user->plan_expires_at->isPast()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Your subscription has expired.'
            ], 403);
        }

        $user_settings = UserSetting::where('user_id', $user->id)->first();

        if (!$user_settings || empty($user_settings->allowed_domains)) {
            return response()->json([
                'status' => 'error', 
                'message' => 'No allowed domains configured. Please add a domain in your settings.'
            ], 403);
        }

        $refererHost = parse_url($request->headers->get('referer'), PHP_URL_HOST);
        $isAllowed = false;

        foreach ($user_settings->allowed_domains as $domain) {
            if ($refererHost === $domain || str_ends_with($refererHost, '.' . $domain)) {
                $isAllowed = true;
                break;
            }
        }

        if (!$isAllowed) {
            return response()->json([
                'status' => 'error', 
                'message' => 'Domain (' . ($refererHost ?: 'Unknown') . ') is not authorized.'
            ], 403);
        }

        $user->increment('total_views');

        $html = view('embed.store-locator')->render();

        return response()->json([
            'status' => 'success',
            'html' => $html,
            'map_settings' => [
                'map_lat'  => $user_settings->map_lat,
                'map_lng'  => $user_settings->map_lng,
                'map_zoom' => $user_settings->map_zoom
            ],
        ]);
    }

    public function getStores(Request $request)
    {
        $apiKey = $request->query('key');

        $user = User::where('embed_key', $apiKey)->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid API Key.'
            ], 401);
        }

        $stores = Store::where('user_id', $user->id)
            ->select('id', 'name', 'open_hours', 'phone', 'gmail', 'address', 'state', 'city', 'zip_code', 'country', 'latitude', 'longitude', 'weblink', 'img_local', 'icon_local', 'page_details', 'booking_url')
            ->get();

        return response()->json($stores);
    }
}