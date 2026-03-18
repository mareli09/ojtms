<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AIAnalytics extends Model
{
    use HasFactory;

    protected $table = 'ai_analytics';

    protected $fillable = ['input_data', 'summary'];
}
