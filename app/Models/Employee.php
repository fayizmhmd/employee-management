<?php

namespace App\Models;

use Database\Factories\EmployeeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'full_name',
    'email',
    'phone',
    'date_of_birth',
    'gender',
    'address',
    'profile_photo',
    'department_id',
])]
class Employee extends Model
{
    /** @use HasFactory<EmployeeFactory> */
    use HasFactory;

    public const GENDERS = [
        'male' => 'Male',
        'female' => 'Female',
        'other' => 'Other',
    ];

    /** Disk and folder used for profile photos. */
    public const PHOTO_DISK = 'public';

    public const PHOTO_DIR = 'employees';

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** Age in whole years, calculated from date of birth at read time. */
    protected function age(): Attribute
    {
        return Attribute::get(fn () => $this->date_of_birth?->age);
    }

    protected function genderLabel(): Attribute
    {
        return Attribute::get(fn () => self::GENDERS[$this->gender] ?? ucfirst((string) $this->gender));
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->profile_photo
            ? Storage::disk(self::PHOTO_DISK)->url($this->profile_photo)
            : null);
    }

    /** Up to two initials, used as an avatar when no photo exists. */
    protected function initials(): Attribute
    {
        return Attribute::get(function () {
            $parts = preg_split('/\s+/', trim($this->full_name));

            return collect($parts)->filter()->take(2)
                ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
                ->implode('');
        });
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        // "!" is used as the LIKE escape character because it behaves the same on MySQL, PostgreSQL and SQLite.
        $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term).'%';

        return $query->where(function (Builder $q) use ($like) {
            foreach (['full_name', 'email', 'phone'] as $column) {
                $q->orWhereRaw("{$column} LIKE ? ESCAPE '!'", [$like]);
            }
        });
    }

    public function scopeInDepartment(Builder $query, $departmentId): Builder
    {
        return $departmentId ? $query->where('department_id', $departmentId) : $query;
    }

    public function deletePhoto(): void
    {
        if ($this->profile_photo) {
            Storage::disk(self::PHOTO_DISK)->delete($this->profile_photo);
        }
    }
}
