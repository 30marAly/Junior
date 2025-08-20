<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; 

class Task extends Model
{
    use HasFactory , SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'due_date',
        'status_id',
        'attachment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    // Scope for status filter (by status_id)
    public function scopeStatus($query, $statusId)
    {
        if ($statusId) {
            return $query->where('status_id', $statusId);
        }
        return $query;
    }

    // Scope for due date filter
    public function scopeDueDate($query, $from, $to)
    {
        if ($from && $to) {
            return $query->whereBetween('due_date', [$from, $to]);
        } elseif ($from) {
            return $query->whereDate('due_date', '>=', $from);
        } elseif ($to) {
            return $query->whereDate('due_date', '<=', $to);
        }
        return $query;
    }

    public function scopeSearch($query, $search)
    {
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%");
            });
        }
        return $query;
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }


}

