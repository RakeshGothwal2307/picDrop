<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'web_name',
        'favicon',
        'header_logo',
        'footer_logo',
        'email',
        'phone',
        'content',
        'footer_text',
        'address',
        'facebook',
        'instagram',
        'linkedin',
        'twitter',
        'youtube',
        'pinterest',
    ];
}
