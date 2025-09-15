<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mebership extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public static function getPaidMembers()
    {
        $activePaidMemberships = self::where("status", "active")
            ->whereHas("payments", function ($query) {
                $query->where("status", "completed");
            })
            ->get();

        return User::whereIn(
            "id",
            $activePaidMemberships->pluck("user_id"),
        )->get();
    }
}
