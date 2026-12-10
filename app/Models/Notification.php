<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'link',
        'read_by',
    ];

    protected $casts = [
        'read_by' => 'array',
        'created_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isReadByCurrentUser()
    {
        if (!auth()->check()) {
            return false;
        }
        
        return in_array(auth()->id(), $this->read_by ?? []);
    }

    public function markAsReadBy($userId)
    {
        $readBy = $this->read_by ?? [];
        
        if (!in_array($userId, $readBy)) {
            $readBy[] = $userId;
            $this->update(['read_by' => $readBy]);
        }
    }

    public static function getLatestUnread()
    {
        if (!auth()->check()) {
            return collect([]);
        }

        $query = self::select('id', 'message', 'read_by', 'user_id')
            ->latest()
            ->limit(5);

        $query->whereRaw('NOT JSON_CONTAINS(COALESCE(read_by, "[]"), ?)', [json_encode(auth()->id())]);

        if (!auth()->user()->hasRole('Admin')) {
            $query->where('user_id', auth()->id());
        }

        return $query->get();
    }

    public static function getUnreadCount()
    {
        if (!auth()->check()) {
            return 0;
        }

        $query = self::query();
        
        $query->whereRaw('NOT JSON_CONTAINS(COALESCE(read_by, "[]"), ?)', [json_encode(auth()->id())]);

        if (!auth()->user()->hasRole('Admin')) {
            $query->where('user_id', auth()->id());
        }

        return $query->count();
    }

}
