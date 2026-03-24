<?php

declare(strict_types=1);

namespace Azmall\Admin;

use PDO;

class SiteSettingsRepository
{
    private const FIELDS = [
        'facebook_url',
        'instagram_url',
        'twitter_url',
        'linkedin_url',
        'tiktok_url',
        'telegram_url',
        'youtube_url',
        'whatsapp_phone',
        'contact_phone',
        'contact_email',
        'contact_address',
        'youtube_video_id',
        'google_maps_embed',
        'site_name',
        'video_thumbnail',
        // SEO
        'meta_description',
        'meta_keywords',
        'og_default_image',
        'og_site_name',
        // Analytics
        'ga4_measurement_id',
        'gtm_container_id',
        'fb_pixel_id',
    ];

    public function __construct(private PDO $db)
    {
    }

    private function ensureRow(): void
    {
        $this->db->exec(
            'INSERT IGNORE INTO site_settings (id) VALUES (1)'
        );
    }

    public function all(): array
    {
        $this->ensureRow();
        $stmt = $this->db->query('SELECT * FROM site_settings WHERE id = 1 LIMIT 1');
        $row = $stmt->fetch() ?: [];

        $result = [];
        foreach (self::FIELDS as $field) {
            $result[$field] = $row[$field] ?? '';
        }

        return $result;
    }

    public function save(array $data): void
    {
        $this->ensureRow();

        $sets = [];
        $params = [];
        foreach (self::FIELDS as $field) {
            if (array_key_exists($field, $data)) {
                $sets[] = "$field = :$field";
                $value = trim((string)($data[$field] ?? ''));
                $params[":$field"] = $value !== '' ? $value : null;
            }
        }

        if (empty($sets)) {
            return;
        }

        $sets[] = 'updated_at = NOW()';
        $sql = 'UPDATE site_settings SET ' . implode(', ', $sets) . ' WHERE id = 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
    }
}
