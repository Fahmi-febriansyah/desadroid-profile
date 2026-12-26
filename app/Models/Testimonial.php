<?php
namespace App\Models;

use App\Core\Model;

class Testimonial extends Model
{
    public static function getLatest(int $limit = 3): array
    {
        $limit = max(1, (int)$limit);
        return self::query("SELECT * FROM testimonials ORDER BY created_at DESC LIMIT {$limit}");
    }

    public static function getWithLogo(int $limit = 30): array
    {
        $limit = max(1, (int)$limit);
        return self::query("SELECT id, client_name, company, image_url FROM testimonials WHERE image_url IS NOT NULL AND TRIM(image_url) <> '' ORDER BY created_at DESC LIMIT {$limit}");
    }
}
