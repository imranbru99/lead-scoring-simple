<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoredLead extends Model
{
    protected $table = 'scored_leads';

    protected $fillable = ['lead', 'score', 'reason', 'call_week'];

    protected $casts = ['call_week' => 'boolean'];
}
