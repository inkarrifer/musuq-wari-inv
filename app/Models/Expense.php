<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'artesano_id',
        'amount',
        'reason',
    ];

    /**
     * Obtener el usuario que registró este gasto/retiro.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function artesano()
    {
        return $this->belongsTo(User::class, 'artesano_id');
    }
}
