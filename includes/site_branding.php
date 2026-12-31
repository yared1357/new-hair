<?php
function getDefaultSiteBrandingColors(): array
{
    return [
        'primary_color' => '#116dd0',
        'button_color' => '#ffffff',
        'body_bg_color' => '#037272',
        'body_text_color' => '#ffffff',
        'header_bg_color' => '#020f2c',
        'header_text_color' => '#ffffff',
        'footer_bg_color' => '#020f2c',
        'footer_text_color' => '#ffffff',
    ];
}

function getBrandingButtonTextColor(string $backgroundColor): string
{
    $hex = ltrim($backgroundColor, '#');
    $channels = [
        hexdec(substr($hex, 0, 2)) / 255,
        hexdec(substr($hex, 2, 2)) / 255,
        hexdec(substr($hex, 4, 2)) / 255,
    ];
    $linearChannels = array_map(
        static fn(float $channel): float => $channel <= 0.04045
            ? $channel / 12.92
            : (($channel + 0.055) / 1.055) ** 2.4,
        $channels
    );
    $luminance = 0.2126 * $linearChannels[0] + 0.7152 * $linearChannels[1] + 0.0722 * $linearChannels[2];

    return $luminance > 0.179 ? '#0f172a' : '#ffffff';
}

function removeManagedSiteLogo(string $logoPath): void
{
    if (!preg_match('#^assets/images/gallery/branding/[a-f0-9]{32}\.(jpg|png|webp)$#', $logoPath)) {
        return;
    }

    $absolutePath = __DIR__ . '/../' . $logoPath;
    if (is_file($absolutePath) && !unlink($absolutePath)) {
        error_log('Could not remove replaced site logo: ' . $absolutePath);
    }
}

function loadSiteBranding(mysqli $conn): array
{
    $conn->query("CREATE TABLE IF NOT EXISTS site_settings (
        id TINYINT UNSIGNED PRIMARY KEY,
        site_name VARCHAR(120) NOT NULL,
        logo_path VARCHAR(255) DEFAULT NULL,
        logo_data MEDIUMBLOB DEFAULT NULL,
        logo_mime VARCHAR(50) DEFAULT NULL,
        primary_color CHAR(7) NOT NULL DEFAULT '#ffffff',
        button_color CHAR(7) NOT NULL DEFAULT '#f59e0b',
        body_bg_color CHAR(7) NOT NULL DEFAULT '#111827',
        body_text_color CHAR(7) NOT NULL DEFAULT '#ffffff',
        header_bg_color CHAR(7) NOT NULL DEFAULT '#0f172a',
        header_text_color CHAR(7) NOT NULL DEFAULT '#ffffff',
        footer_bg_color CHAR(7) NOT NULL DEFAULT '#0f172a',
        footer_text_color CHAR(7) NOT NULL DEFAULT '#94a3b8',
        business_address TEXT DEFAULT NULL,
        phone_numbers TEXT DEFAULT NULL,
        contact_items LONGTEXT DEFAULT NULL,
        facebook_url VARCHAR(255) DEFAULT NULL,
        instagram_url VARCHAR(255) DEFAULT NULL,
        x_url VARCHAR(255) DEFAULT NULL,
        youtube_url VARCHAR(255) DEFAULT NULL,
        tiktok_url VARCHAR(255) DEFAULT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $columns = [
        'logo_data' => 'MEDIUMBLOB NULL',
        'logo_mime' => 'VARCHAR(50) DEFAULT NULL',
        'button_color' => "CHAR(7) NOT NULL DEFAULT '#f59e0b'",
        'body_bg_color' => "CHAR(7) NOT NULL DEFAULT '#111827'",
        'body_text_color' => "CHAR(7) NOT NULL DEFAULT '#ffffff'",
        'header_text_color' => "CHAR(7) NOT NULL DEFAULT '#ffffff'",
        'footer_text_color' => "CHAR(7) NOT NULL DEFAULT '#94a3b8'",
        'business_address' => 'TEXT DEFAULT NULL',
        'phone_numbers' => 'TEXT DEFAULT NULL',
        'contact_items' => 'LONGTEXT DEFAULT NULL',
        'facebook_url' => 'VARCHAR(255) DEFAULT NULL',
        'instagram_url' => 'VARCHAR(255) DEFAULT NULL',
        'x_url' => 'VARCHAR(255) DEFAULT NULL',
        'youtube_url' => 'VARCHAR(255) DEFAULT NULL',
        'tiktok_url' => 'VARCHAR(255) DEFAULT NULL',
    ];
    foreach ($columns as $column => $definition) {
        $columnResult = $conn->query("SHOW COLUMNS FROM site_settings LIKE '$column'");
        if ($columnResult && $columnResult->num_rows === 0) {
            $conn->query("ALTER TABLE site_settings ADD COLUMN $column $definition");
        }
    }

    $conn->query("INSERT IGNORE INTO site_settings (id, site_name) VALUES (1, 'Eyoba Men''s Hair Styles')");
    $result = $conn->query("SELECT site_name, logo_path, logo_mime, primary_color, button_color, body_bg_color, body_text_color, header_bg_color, header_text_color, footer_bg_color, footer_text_color, business_address, phone_numbers, contact_items, facebook_url, instagram_url, x_url, youtube_url, tiktok_url FROM site_settings WHERE id = 1");
    $settings = $result ? $result->fetch_assoc() : null;

    $defaultColors = getDefaultSiteBrandingColors();
    $defaults = [
        'site_name' => "Eyoba Men's Hair Styles",
        'logo_path' => '',
        'logo_mime' => '',
        'primary_color' => '#ffffff',
        'button_color' => '#f59e0b',
        'body_bg_color' => '#111827',
        'body_text_color' => '#ffffff',
        ...$defaultColors,
        'business_address' => 'Addis Ababa, Bole Bulbula',
        'phone_numbers' => '+251 926862255',
        'contact_items' => null,
        'facebook_url' => '',
        'instagram_url' => '',
        'x_url' => '',
        'youtube_url' => '',
        'tiktok_url' => '',
    ];
    if (!$settings) {
        return $defaults;
    }

    $settings = array_merge($defaults, $settings);
    foreach (['business_address', 'phone_numbers'] as $contactField) {
        if ($settings[$contactField] === null) {
            $settings[$contactField] = $defaults[$contactField];
        }
    }
    foreach (['primary_color', 'button_color', 'body_bg_color', 'body_text_color', 'header_bg_color', 'header_text_color', 'footer_bg_color', 'footer_text_color'] as $colorKey) {
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', (string) $settings[$colorKey])) {
            $settings[$colorKey] = $defaults[$colorKey];
        }
    }
    foreach (['facebook_url', 'instagram_url', 'x_url', 'youtube_url', 'tiktok_url'] as $socialKey) {
        $socialUrl = trim((string) ($settings[$socialKey] ?? ''));
        $scheme = strtolower((string) parse_url($socialUrl, PHP_URL_SCHEME));
        if ($socialUrl !== '' && (!filter_var($socialUrl, FILTER_VALIDATE_URL) || !in_array($scheme, ['http', 'https'], true))) {
            $socialUrl = '';
        }
        $settings[$socialKey] = $socialUrl;
    }
    if (trim((string) $settings['site_name']) === '') {
        $settings['site_name'] = $defaults['site_name'];
    }

    return $settings;
}

function getSiteSocialLinks(array $settings): array
{
    return array_values(array_map(static function (array $item): array {
        return [
            'url' => $item['value'],
            'label' => $item['label'],
            'icon' => $item['icon'],
        ];
    }, array_filter(getSiteContactItems($settings), static fn(array $item): bool => $item['type'] === 'social')));
}

function getSiteContactItems(array $settings): array
{
    $allowedPlatforms = [
        'facebook' => ['label' => 'Facebook', 'icon' => 'fab fa-facebook-f'],
        'instagram' => ['label' => 'Instagram', 'icon' => 'fab fa-instagram'],
        'x' => ['label' => 'X', 'icon' => 'fab fa-x-twitter'],
        'youtube' => ['label' => 'YouTube', 'icon' => 'fab fa-youtube'],
        'tiktok' => ['label' => 'TikTok', 'icon' => 'fab fa-tiktok'],
        'linkedin' => ['label' => 'LinkedIn', 'icon' => 'fab fa-linkedin-in'],
        'whatsapp' => ['label' => 'WhatsApp', 'icon' => 'fab fa-whatsapp'],
    ];
    $storedItems = json_decode((string) ($settings['contact_items'] ?? ''), true);

    if (!is_array($storedItems)) {
        $storedItems = [];
        if (trim((string) ($settings['business_address'] ?? '')) !== '') {
            $storedItems[] = ['type' => 'address', 'value' => (string) $settings['business_address']];
        }
        foreach (preg_split('/\R/u', (string) ($settings['phone_numbers'] ?? '')) ?: [] as $phone) {
            if (trim($phone) !== '') {
                $storedItems[] = ['type' => 'phone', 'value' => trim($phone)];
            }
        }
        foreach ($allowedPlatforms as $platform => $metadata) {
            $legacyKey = $platform . '_url';
            if (!empty($settings[$legacyKey])) {
                $storedItems[] = ['type' => 'social', 'platform' => $platform, 'value' => (string) $settings[$legacyKey]];
            }
        }
    }

    $items = [];
    foreach ($storedItems as $storedItem) {
        if (!is_array($storedItem) || !is_string($storedItem['value'] ?? null)) {
            continue;
        }
        $type = $storedItem['type'] ?? '';
        $value = trim($storedItem['value']);
        if ($value === '') {
            continue;
        }

        if ($type === 'address') {
            $items[] = ['type' => 'address', 'value' => $value, 'icon' => 'fas fa-map-marker-alt'];
        } elseif ($type === 'phone' && preg_match('/^[0-9+().\-\s]+$/', $value)) {
            $items[] = ['type' => 'phone', 'value' => $value, 'icon' => 'fas fa-phone'];
        } elseif ($type === 'social') {
            $platform = $storedItem['platform'] ?? '';
            $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
            if (isset($allowedPlatforms[$platform]) && filter_var($value, FILTER_VALIDATE_URL) && in_array($scheme, ['http', 'https'], true)) {
                $items[] = [
                    'type' => 'social',
                    'platform' => $platform,
                    'label' => $allowedPlatforms[$platform]['label'],
                    'value' => $value,
                    'icon' => $allowedPlatforms[$platform]['icon'],
                ];
            }
        }
    }

    return $items;
}