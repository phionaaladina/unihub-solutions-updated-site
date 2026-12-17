<?php

namespace App\Models;

use App\Models\Concerns\IsWebsiteList;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['question', 'answer', 'position', 'is_visible'])]
class Faq extends Model
{
    use IsWebsiteList;
}
