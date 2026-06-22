<?php

namespace App\Models;

use App\Models\Concerns\HasSortOrder;
use App\Models\PortfolioImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Portfolio extends Model
{
    use HasSortOrder;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(PortfolioImage::class);
    }
}
