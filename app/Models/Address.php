<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Address extends Model
{
    use HasFactory;
    
    protected $table = 'user_addresses';

    protected $fillable = [
        'user_id',
        'country',
        'city',
        'post_code',
        'street',
    ];

    public $timestamps = false;

    /**
     * @return BelongsTo|User
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
