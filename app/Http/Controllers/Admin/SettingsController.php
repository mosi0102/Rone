<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SiteSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('admin.pages.settings.index', ['s' => $this->settingsData()]);
    }

    /** روشن/خاموش‌کردن نمایش نقشه و آدرس آگهی‌ها برای کاربران (ثبت لوکیشن در فرم آگهی همیشه فعال است). */
    public function map(Request $request): JsonResponse
    {
        $validated = $request->validate(['enabled' => ['required', 'boolean']]);
        SiteSettings::set('map_enabled', (bool) $validated['enabled']);

        return response()->json(['ok' => true, 'enabled' => SiteSettings::mapEnabled()]);
    }

    protected function settingsData()
    {
        return [
            // مزایده: سایت پول ملک را نمی‌گیرد؛ برنده تا contract_hours برای قرارداد به آژانس مراجعه می‌کند
            'auction' => ['entry_fee' => 500000, 'min_step_percent' => 0.5, 'contract_hours' => 48, 'ban_days' => 30, 'extend_minutes' => 3, 'max_duration_hours' => 72],
            'pricing' => ['sub_30' => 1500000, 'sub_90' => 4000000, 'sub_365' => 14000000, 'instant_fee' => 450000, 'auction_create_fee' => 2000000],
            'matching' => ['min_percent' => 60, 'max_requests' => 5, 'w' => ['type' => 20, 'location' => 30, 'price' => 25, 'area' => 15, 'rooms' => 5, 'extra' => 5]],
            'payout' => ['min_withdraw' => 5000000, 'process_hours' => 48],
            'map_enabled' => SiteSettings::mapEnabled(),
        ];
    }
}
