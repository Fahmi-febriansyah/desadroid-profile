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
}
