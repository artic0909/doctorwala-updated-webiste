<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// use Illuminate\Database\Eloquent\Model;

class DwPartnerModel extends Authenticatable
{

    use HasApiTokens, Notifiable;

    protected $table = 'dw_partner_models';

    public $fillable = [
        'partner_id',
        'ep_id',
        'partner_clinic_name',
        'partner_contact_person_name',
        'partner_mobile_number',
        'partner_email',
        'partner_state',
        'partner_city',
        'partner_pincode',
        'partner_landmark',
        'partner_address',
        'clinic_google_map_link',
        'partner_password',
        'partnerRegisterCaptchaInput',
        'registration_type',
        'status',
    ];

    protected $casts = [
        'registration_type' => 'array',
    ];

    protected $attributes = [
        'status' => 'Active',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->status)) {
                $model->status = 'Active';
            }
        });
    }

    protected $hidden = [
        'partner_password',
        'remember_token',
    ];

    // Specify custom attribute for password field
    public function getAuthPassword()
    {
        return $this->partner_password;
    }

    public function getClinicNameAttribute()
    {
        return $this->partner_clinic_name;
    }

    public function ep()
    {
        return $this->belongsTo(Ep::class, 'ep_id');
    }

    public function opdContact()
    {
        return $this->hasOne(PartnerOPDContactModel::class, 'partner_id');
    }

    public function pathologyContact()
    {
        return $this->hasOne(PartnerPathologyContactModel::class, 'partner_id');
    }

    public function doctorContact()
    {
        return $this->hasOne(PartnerDoctorContactModel::class, 'partner_id');
    }

    public function opdbanner()
    {
        return $this->hasOne(PartnerOPDBannerModel::class, 'currently_loggedin_partner_id', 'currently_loggedin_partner_id');
    }


    public function opdContactt()
    {
        return $this->hasOne(PartnerOPDContactModel::class, 'currently_loggedin_partner_id', 'currently_loggedin_partner_id');
    }



    public function pathbanner()
    {
        return $this->hasOne(PartnerPathologyBannerModel::class, 'currently_loggedin_partner_id', 'currently_loggedin_partner_id');
    }


    public function pathContactt()
    {
        return $this->hasOne(PartnerPathologyContactModel::class, 'currently_loggedin_partner_id', 'currently_loggedin_partner_id');
    }


    public function docbanner()
    {
        return $this->hasOne(PartnerDoctorBannerModel::class, 'currently_loggedin_partner_id', 'currently_loggedin_partner_id');
    }


    public function docContactt()
    {
        return $this->hasOne(PartnerDoctorContactModel::class, 'currently_loggedin_partner_id', 'currently_loggedin_partner_id');
    }

    public function opdContactRecord()
    {
        return $this->hasOne(PartnerOPDContactModel::class, 'currently_loggedin_partner_id', 'id');
    }

    public function pathologyContactRecord()
    {
        return $this->hasOne(PartnerPathologyContactModel::class, 'currently_loggedin_partner_id', 'id');
    }

    public function doctorContactRecord()
    {
        return $this->hasOne(PartnerDoctorContactModel::class, 'currently_loggedin_partner_id', 'id');
    }

    public function followups()
    {
        return $this->hasMany(Followup::class, 'dw_partner_id', 'id');
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class, 'dw_partner_id', 'id');
    }

    public function bankDetails()
    {
        return $this->hasMany(BankDetail::class, 'dw_partner_id', 'id');
    }

    public function primaryBankDetail()
    {
        return $this->hasOne(BankDetail::class, 'dw_partner_id', 'id')->where('is_primary', true);
    }
}
