<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    public static function allCached(): array
    {
        return Cache::remember('site.settings', 3600, function (): array {
            return self::query()->pluck('value', 'key')->all();
        });
    }

    public static function flushCache(): void
    {
        Cache::forget('site.settings');
    }

    /**
     * @return array<string, array<string, array{0: string, 1: string}>>
     */
    public static function groups(): array
    {
        return [
            'Profile' => [
                'logo_text' => ['Logo text', 'text'],
                'first_name' => ['First name', 'text'],
                'last_name' => ['Last name', 'text'],
                'role' => ['Role line', 'text'],
                'years_stat' => ['Years figure', 'text'],
                'years_label' => ['Years label', 'text'],
                'projects_stat' => ['Projects figure', 'text'],
                'projects_label' => ['Projects label', 'text'],
            ],
            'Hero' => [
                'eyebrow' => ['Availability line', 'text'],
                'hero_description' => ['Intro paragraph', 'textarea'],
                'hero_tags' => ['Hero tags, one per line', 'textarea'],
                'secondary_button' => ['Secondary button', 'text'],
            ],
            'About' => [
                'about_tag' => ['About label', 'text'],
                'about_heading' => ['About heading', 'text'],
                'about_accent' => ['About heading accent', 'text'],
                'about_paragraph_one' => ['First paragraph', 'textarea'],
                'about_paragraph_two' => ['Second paragraph', 'textarea'],
                'about_highlights' => ['Highlight chips, one per line', 'textarea'],
                'about_passion' => ['Line in the code card', 'text'],
                'about_button' => ['About button', 'text'],
            ],
            'Sections' => [
                'skills_tag' => ['Skills label', 'text'],
                'skills_heading' => ['Skills heading', 'text'],
                'skills_accent' => ['Skills accent', 'text'],
                'skills_intro' => ['Skills intro', 'textarea'],
                'services_tag' => ['Services label', 'text'],
                'services_heading' => ['Services heading', 'text'],
                'services_accent' => ['Services accent', 'text'],
                'services_intro' => ['Services intro', 'textarea'],
                'experience_tag' => ['Experience label', 'text'],
                'experience_heading' => ['Experience heading', 'text'],
                'experience_accent' => ['Experience accent', 'text'],
                'experience_intro' => ['Experience intro', 'textarea'],
                'projects_tag' => ['Projects label', 'text'],
                'projects_heading' => ['Projects heading', 'text'],
                'projects_accent' => ['Projects accent', 'text'],
                'projects_intro' => ['Projects intro', 'textarea'],
                'contact_tag' => ['Contact label', 'text'],
                'contact_heading' => ['Contact heading', 'text'],
                'contact_accent' => ['Contact accent', 'text'],
                'contact_intro' => ['Contact intro', 'textarea'],
            ],
            'Contact' => [
                'email' => ['Email', 'text'],
                'phone_display' => ['Phone shown on the site', 'text'],
                'whatsapp_url' => ['WhatsApp link', 'text'],
                'linkedin_url' => ['LinkedIn link', 'text'],
                'linkedin_label' => ['LinkedIn label', 'text'],
                'github_url' => ['GitHub link', 'text'],
                'github_label' => ['GitHub label', 'text'],
                'footer_note' => ['Footer note', 'text'],
            ],
            'SEO' => [
                'meta_title' => ['Page title', 'text'],
                'meta_description' => ['Meta description', 'textarea'],
            ],
        ];
    }
}
