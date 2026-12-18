<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'client_id',
        'project_name',
        'description',
        'status',
        'progress',
        'start_date',
        'deadline',
    ];

    protected function casts(): array
    {
        return [
            'progress' => 'integer',
            'start_date' => 'date',
            'deadline' => 'date',
        ];
    }

    // Project belongs to a client
    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    // Project has many milestones
    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class);
    }
}
