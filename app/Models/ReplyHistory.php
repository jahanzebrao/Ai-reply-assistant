<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ReplyHistory extends Model
{
    protected $fillable = [
        'user_id',
        'module',
        'input',
        'output',
        'tone',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}