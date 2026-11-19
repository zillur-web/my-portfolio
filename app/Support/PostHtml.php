<?php

namespace App\Support;

use DOMElement;
use DOMNode;

class PostHtml
{
    /**
     * @var list<string>
     */
    private array $allowed = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'h2', 'h3',
        'ul', 'ol', 'li', 'a', 'blockquote', 'img', 'figure', 'figcaption',
    ];

    public function sanitize(string $html): string
    {
        $html = trim(str_replace("\0", '', $html));

        if ($html === '') {
            return '';
        }

        $document = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><body>'.$html.'</body>', LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $body = $document->getElementsByTagName('body')->item(0);

        if (! $body instanceof DOMElement) {
            return '';
        }

        $this->clean($body);

        $clean = '';

        foreach ($body->childNodes as $child) {
            $clean .= $document->saveHTML($child);
        }

        return trim($clean);
    }

    public function forEditor(string $body): string
    {
        $body = trim($body);

        if ($body === '') {
            return '';
        }

        if ($body !== strip_tags($body)) {
            return $this->sanitize($body);
        }

        $parts = preg_split("/\r\n\r\n|\n\n|\r\r/", $body) ?: [];
        $html = '';

        foreach ($parts as $part) {
            $part = trim($part);

            if ($part === '') {
                continue;
            }

            $html .= '<p>'.nl2br(e($part), false).'</p>';
        }

        return $html;
    }

    public function render(string $body): string
    {
        $body = trim($body);

        if ($body === '') {
            return '';
        }

        if ($body === strip_tags($body)) {
            return $this->forEditor($body);
        }

        return $this->sanitize($body);
    }

    public function isEmpty(string $html): bool
    {
        $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html))) ?? '');

        return $text === '' && ! str_contains($html, '<img');
    }

    private function clean(DOMNode $node): void
    {
        $children = [];

        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $this->clean($child);
            $tag = strtolower($child->tagName);

            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed'], true)) {
                $child->parentNode?->removeChild($child);

                continue;
            }

            if (! in_array($tag, $this->allowed, true)) {
                $parent = $child->parentNode;

                while ($child->firstChild) {
                    $parent?->insertBefore($child->firstChild, $child);
                }

                $parent?->removeChild($child);

                continue;
            }

            $this->cleanAttributes($child);
        }
    }

    private function cleanAttributes(DOMElement $element): void
    {
        $allowed = match (strtolower($element->tagName)) {
            'a' => ['href'],
            'img' => ['src', 'alt'],
            default => [],
        };

        $remove = [];

        foreach ($element->attributes ?? [] as $attribute) {
            $name = strtolower($attribute->name);
            $value = trim($attribute->value);

            if (! in_array($name, $allowed, true)) {
                $remove[] = $attribute->name;

                continue;
            }

            if ($name === 'href' && ! $this->safeHref($value)) {
                $remove[] = $attribute->name;
            }

            if ($name === 'src' && ! $this->safeSrc($value)) {
                $remove[] = $attribute->name;
            }
        }

        foreach ($remove as $name) {
            $element->removeAttribute($name);
        }

        if (strtolower($element->tagName) === 'a' && $element->hasAttribute('href') && preg_match('#^https?://#i', $element->getAttribute('href')) === 1) {
            $element->setAttribute('rel', 'noopener');
            $element->setAttribute('target', '_blank');
        }
    }

    private function safeHref(string $value): bool
    {
        return str_starts_with($value, '/')
            || str_starts_with($value, '#')
            || str_starts_with(strtolower($value), 'mailto:')
            || preg_match('#^https?://#i', $value) === 1;
    }

    private function safeSrc(string $value): bool
    {
        return str_starts_with($value, '/storage/')
            || str_starts_with($value, 'storage/')
            || preg_match('#^https?://#i', $value) === 1;
    }
}
