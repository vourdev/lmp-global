<?php

namespace App\Models;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'name',
        'description',
        'page_id',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }
}
