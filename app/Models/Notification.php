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
        'is_read'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'created_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function getLatestUnread(){

        if(!auth()->check()){
            return collect([]);
        }

        if(auth()->user()->hasRole('Admin')){
            return self::where('is_read', false)
            ->select('id','message','is_read','user_id')
            ->latest()
            ->limit(5)
            ->get();
        } 

        return self::where('is_read', false)
        ->where('user_id', auth()->id())
        ->select('id','message','is_read','user_id')
        ->latest()
        ->limit(5)
        ->get();
        
    }

    public static function getUnreadCount()
    {
        if (!auth()->check()) {
            return 0;
        }

        if (auth()->user()->hasRole('Admin')) {
            return self::where('is_read', false)->count();
        }

        return self::where('is_read', false)
            ->where('user_id', auth()->id())
            ->count();
    }

}
