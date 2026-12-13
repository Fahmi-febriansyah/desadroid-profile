<?php
namespace App\Models;

use App\Core\Model;

class ContactMessage extends Model
{
    public static function create(string $name, string $email, string $phone, string $message): bool
    {
        $sql = "INSERT INTO contact_messages (name, email, phone, message, status, created_at) 
                VALUES (?, ?, ?, ?, 'new', NOW())";
        return self::execute($sql, [$name, $email, $phone !== '' ? $phone : null, $message]);
    }
}
