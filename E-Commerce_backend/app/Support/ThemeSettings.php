<?php

namespace App\Support;

use App\Models\AppSetting;

/**
 * System-wide color customization: the admin panel's main theme color and the
 * colors of the Christmas lights on the navbar.
 */
class ThemeSettings
{
    public const DEFAULT_PRIMARY = '#059669';

    /** Theme color presets: key => [label, hex] */
    public const THEME_PRESETS = [
        'emerald'   => ['Emerald (default)', '#059669'],
        'christmas' => ['Christmas Red', '#b91c1c'],
        'pine'      => ['Pine Green', '#166534'],
        'ocean'     => ['Ocean Blue', '#2563eb'],
        'royal'     => ['Royal Purple', '#7c3aed'],
        'sunset'    => ['Sunset Orange', '#ea580c'],
        'rose'      => ['Rose Pink', '#db2777'],
        'slate'     => ['Slate', '#475569'],
    ];

    /** Christmas light presets: key => [label, [5 hex colors]] */
    public const LIGHT_PRESETS = [
        'classic'   => ['Classic', ['#ef4444', '#facc15', '#22c55e', '#3b82f6', '#ec4899']],
        'christmas' => ['Red & Green', ['#dc2626', '#16a34a', '#facc15', '#dc2626', '#16a34a']],
        'warm'      => ['Warm White', ['#fde68a', '#fcd34d', '#fbbf24', '#fef3c7', '#f59e0b']],
        'ice'       => ['Ice Blue', ['#38bdf8', '#7dd3fc', '#0ea5e9', '#a5f3fc', '#60a5fa']],
        'candy'     => ['Candy Cane', ['#ef4444', '#f8fafc', '#ef4444', '#f8fafc', '#ef4444']],
        'rainbow'   => ['Rainbow', ['#ef4444', '#f97316', '#facc15', '#22c55e', '#8b5cf6']],
    ];

    public static function primary(): string
    {
        return self::validHex(AppSetting::getValue('theme_primary')) ?? self::DEFAULT_PRIMARY;
    }

    /** @return array<int, string> exactly 5 hex colors */
    public static function lightColors(): array
    {
        $default = self::LIGHT_PRESETS['classic'][1];
        $saved = json_decode((string) AppSetting::getValue('xmas_light_colors'), true);

        if (! is_array($saved) || count($saved) !== 5) {
            return $default;
        }

        return array_map(fn ($c, $i) => self::validHex($c) ?? $default[$i], array_values($saved), array_keys($default));
    }

    /**
     * CSS that re-colors the admin panel from the chosen primary color.
     * Returns an empty string for the default color so the original hand-tuned palette is kept.
     */
    public static function css(): string
    {
        $p = self::primary();
        if ($p === self::DEFAULT_PRIMARY) {
            return '';
        }

        $light = [
            '--admin-primary'       => $p,
            '--admin-primary-light' => self::mix($p, '#ffffff', 0.10),
            '--admin-primary-dark'  => self::mix($p, '#000000', 0.80),
            '--admin-bg'            => self::mix($p, '#ffffff', 0.05),
            '--grid-line'           => self::mix($p, '#ffffff', 0.18),
        ] + self::shades($p);
        $dark = [
            '--admin-primary'       => self::mix($p, '#ffffff', 0.65),
            '--admin-primary-light' => self::mix($p, '#0f172a', 0.30),
            '--admin-primary-dark'  => self::mix($p, '#ffffff', 0.45),
            // The :root block above sets a light --admin-bg; restore the dark one.
            '--admin-bg'            => '#0f172a',
            '--grid-line'           => self::rgba($p, 0.25),
        ];

        $toCss = fn (array $vars) => implode(' ', array_map(fn ($k, $v) => "{$k}: {$v};", array_keys($vars), $vars));

        return ':root { ' . $toCss($light) . ' } '
            . '[data-theme="dark"] { ' . $toCss($dark) . ' } '
            . 'html { background: ' . $light['--admin-bg'] . '; } '
            . 'html[data-theme="dark"] { background: #0f172a; }';
    }

    /**
     * Mode-independent shades of the theme color (the --theme-* CSS variables).
     *
     * @return array<string, string>
     */
    public static function shades(?string $p = null): array
    {
        $p ??= self::primary();
        [$r, $g, $b] = self::rgb($p);

        return [
            '--theme'        => $p,
            '--theme-rgb'    => "{$r}, {$g}, {$b}",
            '--theme-strong' => self::mix($p, '#000000', 0.80),
            '--theme-deep'   => self::mix($p, '#000000', 0.45),
            '--theme-bright' => self::mix($p, '#ffffff', 0.85),
            '--theme-light'  => self::mix($p, '#ffffff', 0.65),
            '--theme-pale'   => self::mix($p, '#ffffff', 0.45),
            '--theme-softer' => self::mix($p, '#ffffff', 0.30),
            '--theme-soft'   => self::mix($p, '#ffffff', 0.18),
        ];
    }

    public static function validHex(mixed $value): ?string
    {
        return is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value) ? strtolower($value) : null;
    }

    /** Mix $color with $with, keeping $weight (0–1) of $color. */
    public static function mix(string $color, string $with, float $weight): string
    {
        [$r1, $g1, $b1] = self::rgb($color);
        [$r2, $g2, $b2] = self::rgb($with);

        return sprintf(
            '#%02x%02x%02x',
            round($r1 * $weight + $r2 * (1 - $weight)),
            round($g1 * $weight + $g2 * (1 - $weight)),
            round($b1 * $weight + $b2 * (1 - $weight)),
        );
    }

    public static function rgba(string $color, float $alpha): string
    {
        [$r, $g, $b] = self::rgb($color);

        return "rgba({$r}, {$g}, {$b}, {$alpha})";
    }

    /** @return array{0:int,1:int,2:int} */
    private static function rgb(string $hex): array
    {
        $hex = ltrim($hex, '#');

        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }
}
