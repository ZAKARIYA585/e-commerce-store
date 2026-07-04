<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'admin_reply', 'replied_at', 'is_read'];

    protected function casts(): array
    {
        return ['replied_at' => 'datetime', 'is_read' => 'boolean'];
    }
}
