<?php

namespace App\Models;

use App\Models\Concerns\IsWebsiteList;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['icon', 'title', 'text', 'position', 'is_visible'])]
class Service extends Model
{
    use IsWebsiteList;
}
