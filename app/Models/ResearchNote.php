<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResearchNote extends Model
{
    protected $table = 'research_notes';

    protected $fillable = ['claim', 'source', 'quote', 'checked'];

    protected $casts = ['checked' => 'boolean'];
}
