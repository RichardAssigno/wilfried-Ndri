<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Throwable;

final class SiteBrand
{
    public static function current(): array
    {
        $fallback = [
            'name' => 'SOPHIS Officiel',
            'logo' => null,
            'favicon' => '/favicon.ico',
        ];

        try {
            if (! Schema::hasTable('settings')) {
                return $fallback;
            }

            $settings = Setting::query()
                ->whereIn('key', ['site_name', 'logo'])
                ->pluck('value', 'key');

            $logo = $settings->get('logo');
            $logoUrl = PublicMedia::url($logo);

            return [
                'name' => $settings->get('site_name') ?: $fallback['name'],
                'logo' => $logoUrl,
                'favicon' => $logoUrl ?: $fallback['favicon'],
            ];
        } catch (Throwable) {
            return $fallback;
        }
    }
}
