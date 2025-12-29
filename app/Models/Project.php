<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Note;
use App\Models\Log;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Project extends Model
{
    use HasFactory, SoftDeletes, HasSlug;

    protected $fillable = [
        'company_id',
        'client_id',
        'code',
        'slug',
        'status',
        'type',
        'title',
        'description',
        'address',
        'is_active',
        'dropdown_id',
        'continue_service_contract',
        'contract_id'
    ];
     
    protected $attributes = [
        'is_active' => 1, 
    ];

    protected static function booted(): void
    {
        static::deleting(function ($model) {
            if ($model->isForceDeleting()) {
                $model->documents()->forceDelete();
            } else {
                $model->documents()->delete();
            }
        });
    }
    
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->usingSeparator('-');
    }

    public function manager()
    {
        return $this->belongsTo(User::class , 'manager_id','id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Relationships
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id', 'id');
    }

    public function documents(): MorphMany
    {
        return $this->morphMany(Document::class, 'documentable', 'entity_type', 'entity_id');
    }

    public function notes(): MorphMany
    {
        return $this->morphMany(Note::class, 'notable');
    }

    public function resources()
    {
        return $this->belongsToMany(User::class, 'project_resource')
            ->withPivot('id')
            ->withTimestamps()
            ->withTrashed();
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'project_service')
                    ->withPivot('unit', 'cost')
                    ->withTimestamps();
    }

    public function tasks()
    {
        return $this->hasManyThrough(Task::class, ProjectResource::class, 'project_id', 'project_resource_id', 'id', 'id');
    }

    public function projectResources()
    {
        return $this->hasMany(ProjectResource::class, 'project_id', 'id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function dropdownGroup()
    {
        return $this->belongsTo(DropdownGroupList::class, 'dropdown_id');
    }

    public static function nextCode(string $sectorPrefix, int $year = null): string
    {
        $year = $year ?: (int) date('Y');
        $yy   = substr((string)$year, -2); // "25"

        // Get all codes for this year (e.g. %25-%)
        $codes = static::query()
            ->where('code', 'LIKE', "%{$yy}-%")
            ->pluck('code')
            ->toArray();

        // Extract max sequence from codes like "AR25-001", "IND25-009", ...
        $maxSeq = 0;
        foreach ($codes as $c) {
            // match last -NNN
            if (preg_match('/\-(\d{1,3})$/', $c, $m)) {
                $seq = (int)$m[1];
                if ($seq > $maxSeq) $maxSeq = $seq;
            }
        }

        $next = $maxSeq + 1;
        $seq3 = str_pad((string)$next, 3, '0', STR_PAD_LEFT);

        // Final: <SECTOR><YY>-<SEQ>
        return strtoupper($sectorPrefix) . $yy . '-' . $seq3;
    } 
    
    function monthReport()
    {
        return $this->hasMany(ProjectMonthlyReport::class, 'project_id', 'id');
    }
    
    function logs()
    {
        return $this->hasMany(Log::class, 'project_id', 'id');
    }

    function communicationGaps()
    {
        return $this->hasMany(ProjectCommunicationGap::class, 'project_id', 'id');
    }
}