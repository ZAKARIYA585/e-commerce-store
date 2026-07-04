<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureFlag extends Model
{
    protected $fillable = ['key', 'name', 'group', 'enabled', 'description'];

    protected function casts(): array
    {
        return ['enabled' => 'boolean'];
    }

    public static function enabled(string $key): bool
    {
        $enabled = static::query()->where('key', $key)->value('enabled');

        return $enabled === null ? true : (bool) $enabled;
    }
}
