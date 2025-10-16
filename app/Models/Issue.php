<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    protected $fillable = [
        'project_id',
        'title',
        'description',
        'status',
        'priority',
        'assigned_to',
        'code',
    ];
    public function project(){
        return $this->belongsTo(Project::class);
    }
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
    public function labels()
    {
        return $this->belongsToMany(Label::class, 'issue_label');
    }
     // Accessor for status attribute
    public function getStatusAttribute($value)
    {
        $statuses = [
            'open' => 'لم تبدأ',
            'in_progress' => 'قيد التنفيذ',
            'done' => 'مكتملة',
        ];

        return $statuses[$value] ?? $value;
    }
    // Mutator for name attribute
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = trim(strip_tags($value));
    }
     // Accessor for status priority
    public function getPriorityAttribute($value)
    {
        $priorities = [
            'low' => 'منخفضة',
            'medium' => 'متوسطة',
            'high' => 'عالية',
        ];
        return $priorities[$value] ?? $value;
    }
    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }
}
