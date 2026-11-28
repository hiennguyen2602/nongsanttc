<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\StoreNppRegistrationRequest;
use App\Models\Category;
use App\Models\NppRegistration;
use App\Models\Product;
use App\Services\NppRegistrationNotifier;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NppController extends Controller
{
    public function index(SettingService $settings): View
    {
        $content = [];
        foreach (array_keys(config('npp.settings_repeaters', [])) as $key) {
            $content[$key] = json_decode((string) $settings->get($key, '[]'), true, 512, JSON_THROW_ON_ERROR);
        }

        $content['npp_hero_images'] = array_values(array_filter(
            $content['npp_hero_images'],
            static fn (array $row) => filled($row['image'] ?? null),
        ));
        $content['npp_stats'] = array_values(array_filter(
            $content['npp_stats'],
            static fn (array $row) => filled($row['value'] ?? null) && filled($row['label'] ?? null),
        ));
        $content['npp_trust_cards'] = array_values(array_filter(
            $content['npp_trust_cards'],
            static fn (array $row) => filled($row['title'] ?? null),
        ));
        $content['npp_process_steps'] = array_values(array_filter(
            $content['npp_process_steps'],
            static fn (array $row) => filled($row['title'] ?? null),
        ));
        $content['npp_certifications'] = array_values(array_filter(
            $content['npp_certifications'],
            static fn (array $row) => filled($row['title'] ?? null) || filled($row['image'] ?? null),
        ));
        $content['npp_materials'] = array_values(array_filter(
            $content['npp_materials'],
            static fn (array $row) => filled($row['title'] ?? null) || filled($row['description'] ?? null) || filled($row['image'] ?? null),
        ));

        $products = Product::query()
            ->where('is_active', true)
            ->where('is_npp_visible', true)
            ->with('category')
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();
        $categories = Category::query()
            ->whereIn('id', $products->pluck('category_id')->filter()->unique())
            ->orderBy('sort_order')
            ->get();

        return view('store.pages.npp', [
            'content' => $content,
            'products' => $products,
            'categories' => $categories,
            'provinces' => config('npp.provinces'),
            'salesChannels' => config('npp.sales_channels'),
            'needs' => config('npp.needs'),
            'settings' => $settings,
        ]);
    }

    public function store(StoreNppRegistrationRequest $request, NppRegistrationNotifier $notifier): RedirectResponse
    {
        $registration = NppRegistration::query()->create($request->validated());
        $notifier->notify($registration);

        return back()
            ->with('success', 'Cảm ơn bạn! Thông tin đăng ký hợp tác đã được ghi nhận.')
            ->withFragment('npp-registration');
    }
}
