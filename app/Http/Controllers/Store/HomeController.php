<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Post;
use App\Models\Product;
use App\Models\Promotion;
use App\Services\SettingService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(SettingService $settings): View
    {
        $aboutDescription = preg_split(
            '/\R\s*\R/u',
            trim((string) $settings->get('home_about_description', '')),
            -1,
            PREG_SPLIT_NO_EMPTY,
        ) ?: [];
        $aboutDescription = array_map('trim', $aboutDescription);
        $aboutCommitments = array_values(array_filter(
            array_map(
                'trim',
                preg_split('/\R/u', (string) $settings->get('home_about_commitments', ''), -1, PREG_SPLIT_NO_EMPTY) ?: [],
            ),
            static fn (string $item): bool => $item !== '',
        ));
        $homeStats = json_decode((string) $settings->get('home_stats', '[]'), true, 512, JSON_THROW_ON_ERROR);

        if (! is_array($homeStats)) {
            throw new \UnexpectedValueException('Homepage statistics setting must be a JSON array.');
        }

        $homeStats = array_values(array_map(static function (mixed $stat): array {
            if (
                ! is_array($stat)
                || ! array_key_exists('value', $stat)
                || ! is_numeric($stat['value'])
                || ! array_key_exists('suffix', $stat)
                || ! is_string($stat['suffix'])
                || ! array_key_exists('label', $stat)
                || ! is_string($stat['label'])
            ) {
                throw new \UnexpectedValueException('Homepage statistics contain an invalid entry.');
            }

            return [
                'value' => (int) $stat['value'],
                'suffix' => $stat['suffix'],
                'label' => $stat['label'],
            ];
        }, $homeStats));

        return view('store.home', [
            'homeAbout' => [
                'eyebrow' => (string) $settings->get('home_about_eyebrow', ''),
                'kicker' => (string) $settings->get('home_about_kicker', ''),
                'title' => (string) $settings->get('home_about_title', ''),
                'badgeValue' => (string) $settings->get('home_about_badge_value', ''),
                'badgeLabel' => (string) $settings->get('home_about_badge_label', ''),
                'buttonText' => (string) $settings->get('home_about_button_text', ''),
            ],
            'aboutDescription' => $aboutDescription,
            'aboutCommitments' => $aboutCommitments,
            'homeStats' => $homeStats,
            'featuredProducts' => Product::query()
                ->where('is_active', true)
                ->where('is_featured', true)
                ->latest()
                ->limit(8)
                ->get(),
            'posts' => Post::query()
                ->where('is_published', true)
                ->orderByDesc('published_at')
                ->limit(3)
                ->get(),
            'banners' => Banner::query()
                ->where('is_active', true)
                ->where('position', 'home_cta')
                ->where('image', '!=', '')
                ->orderBy('sort_order')
                ->get(),
            'promotions' => Promotion::query()
                ->where('is_active', true)
                ->orderBy('min_order')
                ->get(),
        ]);
    }
}
