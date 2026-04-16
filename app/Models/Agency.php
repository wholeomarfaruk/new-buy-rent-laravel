<?php

namespace App\Models;

use App\Enums\AgencyStatus;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    use HasFactory;

    protected $table = 'agencies';

    protected $fillable = [
        'user_id',
        'agency_name',
        'contact_person_first_name',
        'contact_person_last_name',
        'phone_number',
        'whatsapp_number',
        'email',
        'description',
        'image',
        'number_of_listing',
        'country',
        'state',
        'city',
        'address',
        'reason_of_disapproval',
        'status', // Enums/AgencyStatus pending, active, disabled, disapproved
        'plan_id',
        'plan_started_at',
        'plan_expired_at',
        'approved_at',
        'seo_title',
        'meta_description'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class, 'plan_id', 'id');
    }

    public function documents() {
        return $this->hasMany(AgencyDocument::class, 'agency_id', 'id');
    }

    public function agents() {
        return $this->hasMany(Agent::class, 'agency_id', 'id');
    }

    public function scopeDisabled(Builder $query): Builder
    {
        return $query->where('status', AgencyStatus::DISABLED);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', AgencyStatus::ACTIVE);
    }

    public function scopeDisapproved(Builder $query): Builder
    {
        return $query->where('status', AgencyStatus::DISAPPROVED);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', AgencyStatus::PENDING);
    }

    public function getPlanStartedAtFormattedAttribute()
    {
        return $this->plan_started_at ? Carbon::parse($this->plan_started_at)->format('d M, Y') : '-';
    }

    public function getPlanExpiredAtFormattedAttribute()
    {
        return $this->plan_expired_at ? Carbon::parse($this->plan_expired_at)->format('d M, Y') : '-';
    }

    public function getPlanSpentAttribute()
    {
        if(now()->greaterThan(Carbon::parse($this->plan_expired_at))) {
            return 'Expired';
        } else {
            return $this->plan_started_at ? number_format(Carbon::parse($this->plan_started_at)->diffInMonths(now())) . ' month' : '-';
        }
    }

    public function properties()
    {
        return $this->hasMany(Property::class, 'agency_id', 'id');
    }
    public function enquires()
    {
        return $this->hasMany(Enquiries::class, 'agency_id', 'id');
    }

}
