<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(SettingService $settings): View
    {
        $missionParagraphs = preg_split(
            '/\R\s*\R/u',
            trim((string) $settings->get('about_page_mission_description', '')),
            -1,
            PREG_SPLIT_NO_EMPTY,
        ) ?: [];

        $coreValues = json_decode(
            (string) $settings->get('about_page_core_values', '[]'),
            true,
            512,
            JSON_THROW_ON_ERROR,
        );
        if (! is_array($coreValues) || $coreValues === []) {
            throw new \UnexpectedValueException('About page core values must be a non-empty JSON array.');
        }
        $coreValues = array_values(array_map(static function (mixed $coreValue): array {
            if (
                ! is_array($coreValue)
                || ! array_key_exists('title', $coreValue)
                || ! is_string($coreValue['title'])
                || ! array_key_exists('description', $coreValue)
                || (! is_string($coreValue['description']) && $coreValue['description'] !== null)
                || ! array_key_exists('icon', $coreValue)
                || ! in_array($coreValue['icon'], ['shield', 'heart', 'globe', 'leaf', 'star', 'check', 'users', 'sprout', 'sun'], true)
            ) {
                throw new \UnexpectedValueException('About page core values contain an invalid entry.');
            }

            return [
                'title' => $coreValue['title'],
                'description' => (string) ($coreValue['description'] ?? ''),
                'icon' => $coreValue['icon'],
            ];
        }, $coreValues));

        return view('store.pages.about', [
            'aboutPage' => [
                'heroEyebrow' => (string) $settings->get('about_page_hero_eyebrow', ''),
                'heroTitle' => (string) $settings->get('about_page_hero_title', ''),
                'heroImage' => (string) $settings->get('about_page_hero_image', ''),
                'missionTitle' => (string) $settings->get('about_page_mission_title', ''),
                'missionImage' => (string) $settings->get('about_page_mission_image', ''),
                'valuesTitle' => (string) $settings->get('about_page_values_title', ''),
            ],
            'missionParagraphs' => array_map('trim', $missionParagraphs),
            'coreValues' => $coreValues,
        ]);
    }
}
