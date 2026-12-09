<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Scan extends Model
{
    use HasFactory;

    const OWNER_COLUMN = 'id_user';

    public $timestamps = false;
    protected $casts = ['scanned_at' => 'datetime', 'bloque' => 'boolean'];

    public function scopeFilter($query, array $f)
    {
        return $query
            ->when($f['qr_id'] ?? null,   fn($q, $v) => $q->where('qr_id', $v))
            ->when($f['from'] ?? null,    fn($q, $v) => $q->where('scanned_at', '>=', Carbon::parse($v)->startOfDay()))
            ->when($f['to'] ?? null,      fn($q, $v) => $q->where('scanned_at', '<=', Carbon::parse($v)->endOfDay()))
            ->when($f['country'] ?? null, fn($q, $v) => $q->where('country', $v))
            ->when($f['city'] ?? null,    fn($q, $v) => $q->where('city', $v))
            ->when($f['ip'] ?? null,      fn($q, $v) => $q->where('ip_address', 'like', $v . '%'));
    }

    public function scopeValid($query)
    {
        return $query->where('bloque', false);
    }

    public function scopeForUser($query, $user)
    {
        if (self::isAdmin($user)) {
            return $query;
        }
        return $query->whereIn('qr_id',
            DB::table('qr_codes')->where(self::OWNER_COLUMN, $user->id_user)->select('id'));
    }

    public static function ownsQr($user, $qrId): bool
    {
        if (self::isAdmin($user)) {
            return true;
        }
        return DB::table('qr_codes')->where('id', $qrId)
            ->where(self::OWNER_COLUMN, $user->id_user)->exists();
    }

    protected static function isAdmin($user): bool
    {
        return ($user->role ?? null) === 'ADMIN';
    }

    protected function serializeDate(\DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }
}
