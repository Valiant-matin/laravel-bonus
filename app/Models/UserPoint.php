<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;
use App\Models\User; // Добавьте этот импорт

class UserPoint extends Model
{
    use Filterable, AsSource;

    protected $fillable = ['user_id', 'points'];

    protected $casts = ['points' => 'float'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function importMissingUsers()
    {
        $existingUserIds = self::pluck('user_id')->toArray();

        $missingUsers = User::whereNotIn('id', $existingUserIds)
            ->whereNull('deleted_at')
            ->get();

        $importedCount = 0;
        foreach ($missingUsers as $user) {
            self::create([
                'user_id' => $user->id,
                'points' => 0
            ]);
            $importedCount++;
        }

        return $importedCount;
    }
}
