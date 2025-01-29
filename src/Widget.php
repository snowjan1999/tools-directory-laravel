<?php

namespace FaceSeekWidgets;

class Widget
{
    const SOURCES = [
        'face' => ['src' => 'https://www.faceseek.online/widget.js', 'url' => 'https://www.faceseek.online/face-search', 'text' => 'free reverse face search'],
        'ai' => ['src' => 'https://www.faceseek.online/ai-widget.js', 'url' => 'https://www.faceseek.online/ai-image-detector', 'text' => 'free AI &amp; deepfake detector'],
    ];

    public static function cleanRef(?string $ref): string
    {
        $clean = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $ref);
        return $clean === '' ? 'YOURCODE' : $clean;
    }

    public static function render(string $kind, ?string $ref = null): string
    {
        if (!isset(self::SOURCES[$kind])) {
            throw new \InvalidArgumentException("unknown widget: $kind");
        }
        $w = self::SOURCES[$kind];
        $ref = self::cleanRef($ref ?? (function_exists('config') ? config('faceseek.ref') : null));
        return '<script src="' . $w['src'] . '" data-ref="' . $ref . '"></script>' . "\n"
            . '<p style="font:12px/1.4 sans-serif;text-align:center;margin:6px 0">Powered by <a href="' . $w['url'] . '" target="_blank" rel="noopener">FaceSeek</a> &mdash; ' . $w['text'] . '</p>';
    }
}
