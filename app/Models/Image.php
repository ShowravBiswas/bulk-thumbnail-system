<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = ['submission_id', 'url', 'status'];

    protected $appends = ['created_at_human'];

    public function getCreatedAtHumanAttribute()
    {
        return Carbon::parse($this->created_at)->diffForHumans();
    }

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }
}
