<?php

namespace App\Models;

use App\Models\Concerns\IsWebsiteList;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['image', 'title', 'text', 'position', 'is_visible'])]
class Product extends Model
{
    use IsWebsiteList;
}
