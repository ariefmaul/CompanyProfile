<?php

namespace App\Models;

use App\Models\Concerns\HasSortOrder;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasSortOrder;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'social_media' => 'array',
            'status' => 'boolean',
        ];
    }
}
