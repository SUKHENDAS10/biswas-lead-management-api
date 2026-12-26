<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\MilestoneComment;

class Milestone extends Model
{
    protected $fillable = [
        'project_id',
        'title',
        'description',
        'status',
        'due_date',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    // Milestone belongs to a project
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

public function comments()
{
    return $this->hasMany(MilestoneComment::class);
}

}
