<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class LandingPage extends Model implements HasMedia
{
    use HasUuids;
    use InteractsWithMedia;
    use LogsActivity;
    use SoftDeletes;

    public const DEFAULT_KEY = 'default';

    protected $guarded = ['id'];

    public static function current(): self
    {
        $page = static::query()
            ->withTrashed()
            ->firstOrCreate(['key' => self::DEFAULT_KEY]);

        if ($page->trashed()) {
            $page->restore();
        }

        return $page;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['key'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('landing-page');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('application-logo')
            ->useDisk('public')
            ->singleFile();

        $this->addMediaCollection('hero')
            ->useDisk('public')
            ->singleFile();

        $this->addMediaCollection('client-logos')
            ->useDisk('public');

        $this->addMediaCollection('gallery')
            ->useDisk('public');
    }
}
