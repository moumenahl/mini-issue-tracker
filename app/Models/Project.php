<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes , HasFactory;
    protected $fillable = [
        'name',
        'description',
        'status',
        'code',
    ];
    public function issues(){
        return $this->hasMany(Issue::class);
    }
    // public function users(){
    //     return $this->belongsTo(User::class,'created_by');
    // }
    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot('role')->withTimestamps();
    }
    public function comments()
    {
         return $this->morphMany(Comment::class, 'commentable');
    }
    // Accessor for status attribute
    public function getStatusAttribute($value)
    {
        $statuses = [
            'active' => 'Active',
            'archived' => 'Archived',
        ];

        return $statuses[$value] ?? $value;
    }

    // Scope for active projects
    public function scopeActiveProjects($query)
    {
        return $query->where('status', 'active');
    }

    // Scope for archived projects
    public function scopeArchivedProjects($query)
    {
        return $query->where('status', 'archived');
    }


    
}
