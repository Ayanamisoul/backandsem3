<?php
// Представляет роль и связывает её с пользователями, у которых установлен этот role_id.

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /**
     * Пользователи с этой ролью
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
