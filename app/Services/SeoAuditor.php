<?php

namespace App\Services;

use App\Http\Controllers\Frontend\FrontendController;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class SeoAuditor
{
    /**
     * @return list<string>
     */
    public function issues(): array
    {
        $issues = [];

        try {
            $html = app(FrontendController::class)->index()->render();
            $this->inspectHtml($html, $issues);
            $this->inspectContent($issues);
        } catch (\Throwable) {
            return ['The public page could not be checked for SEO.'];
        }

        return $issues;
    }

    /**
     * @param  list<string>  $issues
     */
    private function inspectHtml(string $html, array &$issues): void
    {
        $previous = libxml_use_internal_errors(true);
        $dom = new DOMDocument;
        $dom->loadHTML($html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $xpath = new DOMXPath($dom);

        $title = trim($xpath->query('//title')->item(0)?->textContent ?? '');
        $this->lengthIssue($issues, 'Page title', $title, 30, 60);

        $description = $this->meta($xpath, 'description');
        $this->lengthIssue($issues, 'Meta description', $description, 110, 160);

        if ($title !== '' && $title === $description) {
            $issues[] = 'The meta description repeats the page title. Write a separate sentence.';
        }

        $robots = strtolower($this->meta($xpath, 'robots'));

        if (str_contains($robots, 'noindex')) {
            $issues[] = 'The public page is marked noindex, so search engines will skip it.';
        }

        if ($xpath->query('//link[@rel="canonical"]')->length === 0) {
            $issues[] = 'A canonical link is missing.';
        }

        foreach (['og:title', 'og:description', 'og:image', 'og:url'] as $property) {
            if ($this->property($xpath, $property) === '') {
                $issues[] = 'Open Graph is missing '.$property.', so link previews will look empty.';
            }
        }

        if ($this->meta($xpath, 'twitter:card') === '') {
            $issues[] = 'A Twitter card tag is missing.';
        }

        if ($xpath->query('//script[@type="application/ld+json"]')->length === 0) {
            $issues[] = 'Structured data (JSON-LD) is missing.';
        }

        $htmlTag = $xpath->query('//html')->item(0);

        if (! $htmlTag instanceof DOMElement || trim($htmlTag->getAttribute('lang')) === '') {
            $issues[] = 'The page language is not set on the html tag.';
        }

        if ($xpath->query('//main')->length === 0) {
            $issues[] = 'The page has no main landmark.';
        }

        $h1Count = $xpath->query('//h1')->length;

        if ($h1Count !== 1) {
            $issues[] = 'The page should have exactly one H1. It has '.$h1Count.'.';
        }

        foreach ($xpath->query('//img') as $image) {
            if (! $image instanceof DOMElement) {
                continue;
            }

            $alt = trim($image->getAttribute('alt'));

            if ($alt === '') {
                $src = $image->getAttribute('src');
                $issues[] = 'An image is missing alt text'.($src !== '' ? ': '.$src : '.');
            }
        }
    }

    /**
     * @param  list<string>  $issues
     */
    private function inspectContent(array &$issues): void
    {
        $site = Setting::allCached();
        $hero = trim((string) ($site['hero_description'] ?? ''));

        if (mb_strlen($hero) < 80) {
            $issues[] = 'The intro paragraph is thin. Give it at least a couple of sentences.';
        }

        if (trim((string) ($site['about_paragraph_one'] ?? '')) === '' || trim((string) ($site['about_paragraph_two'] ?? '')) === '') {
            $issues[] = 'The about section is missing a paragraph.';
        }

        $email = trim((string) ($site['email'] ?? ''));

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $issues[] = 'Add a real email address. It is used in the contact section and structured data.';
        }

        if (! is_file(public_path('assets/frontend/images/me.png'))) {
            $issues[] = 'The portrait file is missing, so social previews have no image.';
        }

        $this->shortCopy($issues, 'service', Service::query()->where('is_active', true)->get(['title', 'description']));
        $this->shortCopy($issues, 'project', Project::query()->where('is_active', true)->get(['title', 'description', 'image']));
        $this->shortCopy($issues, 'job', Experience::query()->where('is_active', true)->get(['title', 'description']));

        if (Service::query()->where('is_active', true)->count() === 0) {
            $issues[] = 'There are no visible services. The page looks unfinished to a search engine.';
        }

        if (Project::query()->where('is_active', true)->count() === 0) {
            $issues[] = 'There are no visible projects.';
        }

        foreach (Project::query()->where('is_active', true)->whereNotNull('image')->get(['title', 'image']) as $project) {
            if ($project->image && ! Storage::disk('public')->exists($project->image)) {
                $issues[] = 'The photo for “'.$project->title.'” is missing from storage.';
            }
        }

        foreach (['service' => Service::class, 'project' => Project::class] as $label => $model) {
            $dupes = $model::query()
                ->where('is_active', true)
                ->get(['title'])
                ->countBy(fn ($row) => mb_strtolower(trim($row->title)))
                ->filter(fn (int $count): bool => $count > 1);

            foreach ($dupes as $title => $count) {
                $issues[] = 'The '.$label.' title “'.$title.'” is used '.$count.' times. Give each one a distinct name.';
            }
        }
    }

    /**
     * @param  list<string>  $issues
     */
    private function lengthIssue(array &$issues, string $label, string $value, int $min, int $max): void
    {
        $length = mb_strlen($value);

        if ($value === '') {
            $issues[] = $label.' is missing.';

            return;
        }

        if ($length < $min) {
            $issues[] = $label.' is too short ('.$length.' characters). Aim for '.$min.' to '.$max.'.';
        }

        if ($length > $max) {
            $issues[] = $label.' is too long ('.$length.' characters). Aim for '.$min.' to '.$max.'.';
        }
    }

    /**
     * @param  list<string>  $issues
     * @param  Collection<int, Model>  $rows
     */
    private function shortCopy(array &$issues, string $label, $rows): void
    {
        foreach ($rows as $row) {
            $text = trim((string) $row->getAttribute('description'));

            if (mb_strlen($text) < 40) {
                $issues[] = 'The '.$label.' “'.$row->getAttribute('title').'” needs a longer description.';
            }
        }
    }

    private function meta(DOMXPath $xpath, string $name): string
    {
        $node = $xpath->query('//meta[@name="'.$name.'"]')->item(0);

        return $node instanceof DOMElement ? trim($node->getAttribute('content')) : '';
    }

    private function property(DOMXPath $xpath, string $property): string
    {
        $node = $xpath->query('//meta[@property="'.$property.'"]')->item(0);

        return $node instanceof DOMElement ? trim($node->getAttribute('content')) : '';
    }
}
