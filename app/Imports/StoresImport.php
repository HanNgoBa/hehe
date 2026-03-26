<?php

namespace App\Imports;

use App\Models\Store;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Log;

class StoresImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $imgUrl = null;
        $iconUrl = null;

        try {
            if (!empty($row['img_local']) && filter_var($row['img_local'], FILTER_VALIDATE_URL)) {
                $imgUrl = cloudinary()->uploadApi()->upload($row['img_local'], [
                    'folder' => 'store-locator/images'
                ])['secure_url'];
            }

            if (!empty($row['icon_local']) && filter_var($row['icon_local'], FILTER_VALIDATE_URL)) {
                $iconUrl = cloudinary()->uploadApi()->upload($row['icon_local'], [
                    'folder' => 'store-locator/icons'
                ])['secure_url'];
            }
        } catch (\Exception $e) {
            Log::error("Lỗi upload Cloudinary khi import: " . $e->getMessage());
        }

        return new Store([
            'name'         => $row['name'],
            'phone'        => $row['phone'] ?? null,
            'address'      => $row['address'] ?? null,
            'latitude'     => $row['latitude'] ?? 0,
            'longitude'    => $row['longitude'] ?? 0,
            'is_active'    => $row['is_active'] ?? 1,
            'user_id'      => auth()->id(),
            'city'         => $row['city'] ?? null,
            'state'        => $row['state'] ?? null,
            'zip_code'     => $row['zip_code'] ?? null,
            'country'      => $row['country'] ?? 'Vietnam',
            'open_hours'   => $row['open_hours'] ?? null,
            'weblink'      => $row['weblink'] ?? null,
            'booking_url'  => $row['booking_url'] ?? null,
            'page_details' => $row['page_details'] ?? null,
            'gmail'        => $row['gmail'] ?? null,
            'img_local'    => $imgUrl,
            'icon_local'   => $iconUrl,
        ]);
    }
}