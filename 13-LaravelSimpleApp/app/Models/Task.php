<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title'])]
class Task extends Model
{
    protected function casts(): array
    {
        return ['is_done' => 'boolean'];
    }
}
