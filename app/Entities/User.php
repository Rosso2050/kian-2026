<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/29/17
 * Time: 3:14 AM
 */

namespace App\Entities;

use App\Entities\Finance\Installment;
use App\Traits\User\hasNodes;
use App\Traits\User\hasPlans;
use App\Traits\User\hasProducts;
use App\Traits\User\hasRanks;
use App\Traits\User\hasTransactions;
use App\Traits\User\hasWallets;
use App\Traits\User\Networkable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable,
        HasRoles,
        HasPermissions,
        hasNodes,
        hasWallets,
        hasPlans,
        hasTransactions,
        hasProducts,
        hasRanks,
        Networkable,
        Notifiable,
        HasRoles,
        HasPermissions;

    protected $connection = 'mysql';

    public $timestamps = false;

    protected $dates = [
        'timestamp'
    ];

    protected $typeNames = [
        0 => 'Untyped User',
        1 => 'Binary User',
        2 => 'DS User',
        3 => 'FW User'
    ];

    protected $fillable = [
        'ref_id',
        'country_id',
        'city_id',
        'address',
        'nid_front',
        'nid_back',
        'password',
        'pin',
        'fullname',
        'email',
        'mobile',
        'password',
        'pin',
        'ref_id',
        'referrer_id',
        'cash',
        'products',
        'gender',
        'national_id',
        'heir_name',
        'heir_relationship',
        'type',
        'team_id',
        'annual_expired',
        'block',
        'contract_status',
        'contract_file',
        'hold_activation',
        'country_group_id',
        'wallet_currency_code',
        'timestamp'
    ];

    protected $networkClass = UserNode::class;

    protected $transactionIds = [
        'direct_transfer' => 1,
        'added_to_network' => 2,
        'purchases' => 3,
        'activation' => 4,
        'checks' => 5,
        'bonuses' => 7,
        'direct_commission' => 8,
        'expired_em' => 9,
        'pc_redeem' => 11,
        'pc_purchases' => 12,
        'ds_purchases' => 31,
        'expired_pc' => 20,
        'installment' => 21,
        'matching_bonus' => 22,
        'Buy_Pc' => 23,
        'deposit' => 25,
    ];

    public function userAlert()
    {
        return $this->hasOne(UserAlert::class, 'user_id');
    }

    public function voiceRecording()
    {
        return $this->hasOne(UserVoiceRecording::class);
    }

    public function qualityAssuranceRecord()
    {
        return $this->hasOne(QualityAssuranceRecord::class, 'user_id');
    }

    public function archiveVoice()
    {
        return $this->hasOne(ArchiveUserVoice::class, 'user_id');
    }

    public function installments()
    {
        return $this->hasMany(Installment::class, 'user_id')->orderBy('updated_at', 'desc');
    }

    public function messages()
    {
        return $this->hasMany(Question::class, 'user_id')->orderBy('updated_at', 'desc');
    }

    public function Payments()
    {
        return $this->hasMany('App\Entities\Payment', 'user_id')->orderBy('updated_at', 'desc');
    }

    public function deposits()
    {
        return $this->hasMany(Deposit::class, 'user_id')->orderBy('updated_at', 'desc');
    }

    public function withdrawals()
    {
        return $this->hasMany(\App\Entities\Withdrawal::class, 'user_id')->orderBy('updated_at', 'desc');
    }

    public function PendingPayments()
    {
        return $this->hasMany('App\Entities\Payment', 'user_id')->where('status', 0);
    }

    public function FailPayments()
    {
        return $this->hasMany('App\Entities\Payment', 'user_id')->where('status', 1);
    }

    public function SuccessPayments()
    {
        return $this->hasMany('App\Entities\Payment', 'user_id')->where('status', 2);
    }

    public function scopeFindByUsername($query, $refId)
    {
        return $query->where('ref_id', $refId);
    }

    public function cards()
    {
        return $this->hasMany('App\Entities\UserCard', 'user_id');
    }

    public function perms()
    {
        return $this->hasMany('App\Entities\UserPerm', 'userID');
    }

    public function coupons()
    {
        return $this->belongsToMany('App\Entities\Coupon', 'user_coupons', 'user_id')
            ->withPivot(['id', 'status', 'deleted_at'])
            ->withTrashed()
            ->withTimestamps();
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function lastLogin()
    {
        return $this->hasOne(EventLog::class, 'user_id', 'id')
            ->where('event_id', 1);
    }

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function directs()
    {
        return $this->hasMany(get_class($this), 'referrer_id', 'id');
    }

    public function medical_cards()
    {
        return $this->hasMany(UserMedicalCard::class, 'user_id', 'id');
    }

    public function courses()
    {
        return $this->hasMany(UserCourse::class, 'user_id', 'id');
    }

    public function waiting()
    {
        return $this->hasMany(get_class($this), 'referrer_id', 'id')->whereHas('primaryNode', function ($q) {
            $q->where('active', 0);
        })->orderBy('created_at', 'desc');
    }

    public function active_directs()
    {
        return $this->hasMany(get_class($this), 'referrer_id', 'id')->whereHas('primaryNode', function ($q) {
            $q->where('active', '>', 0);
        })->orderBy('created_at', 'desc');
    }

    public function directsHasCheckThisWeek()
    {
        return $this->hasMany(get_class($this), 'referrer_id', 'id')->whereHas('checks', function ($q) {
            $q->where();
        });
    }

    public function referrer()
    {
        return $this->belongsTo(get_class($this), 'referrer_id', 'id');
    }

    public function orders()
    {
        return $this->hasMany('App\Entities\Order', 'user_id');
    }

    public function orderTransactions()
    {
        return $this->hasMany('App\Entities\Transaction', 'fromId')->where('type', 3)->where('bvAmount', '<', 0);
    }

    public function checks()
    {
        return $this->hasMany('App\Entities\Transaction', 'toId')->where('type', 5);
    }

    public function direct_comm()
    {
        return $this->hasMany('App\Entities\Transaction', 'toId')->where('type', 8);
    }

    public function matching_comm()
    {
        return $this->hasMany('App\Entities\Transaction', 'toId')->where('type', 22);
    }

    public function bounce_comm()
    {
        return $this->hasMany('App\Entities\Transaction', 'toId')->where('type', 22);
    }

    public function add_to_network_transaction()
    {
        return $this->hasMany('App\Entities\Transaction', 'toId')->where('type', 2);
    }

    public function nodeDS()
    {
        return $this->hasOne(UserNodeDS::class, 'uid');
    }

    public function directSales()
    {
        return $this
            ->hasManyThrough(
                Order::class,
                get_class($this),
                'referrer_id',
                'user_id',
                'id'
            );
    }

    public function UserCourse()
    {
        return $this->hasMany(UserCourse::class, 'user_id');
    }

    public function old()
    {
        return $this->hasOne(UserDep::class, 'user_id');
    }

    public function scopeBinaryActive($q, $activation)
    {
        return $q->whereHas('primaryNode', function ($q) use ($activation) {
            $q->where('active', $activation);
        });
    }

    public function scopeBinaryActiveAfter($q, $activation, $date)
    {
        return $q->whereHas('primaryNode', function ($q) use ($activation, $date) {
            $q->whereHas('lastActivation', function ($q) use ($date) {
                $q->where('timestamp', '>=', $date);
            })->where('active', $activation);
        });
    }

    public function scopeBinaryActiveTriple($q, $activation)
    {
        return $q->withCount(['nodes' => function ($q) use ($activation) {
            $q->where('active', $activation);
        }])->having('nodes_count', '>=', 3);
    }
//
//    public function roles()
//    {
//        return $this
//            ->belongsToMany(Role::class, 'roles', 'modal_id', 'role_id')
//            ->withPivot(['addDate']);
//    }
//
//    public function specialPermissions()
//    {
//        return $this->belongsToMany(Permission::class, 'user_perms', 'userID', 'permID')
//            ->withPivot(['value', 'addDate']);
//    }

    /**
     * @return mixed
     * @throws \Exception
     */
    public function getTypeNameAttribute()
    {
        $user = $this->getModel();

        if (!isset($this->typeNames[$user->type]))
            throw new \Exception('This User type is not implemented yet.');

        return $this->typeNames[$user->type];
    }

    /**
     * @param $key
     * @return mixed
     * @throws \Exception
     */
    public function getTransactionIdByKey($key)
    {
        if (!isset($this->transactionIds[$key]))
            throw new \Exception("This user type doesn't have this transaction type.");

        return $this->transactionIds[$key];
    }

    public function getUsername()
    {
        return $this->ref_id;
    }

    /**
     * Get the name of the unique identifier for the user.
     *
     * @return string
     */
    public function getAuthIdentifierName()
    {
        return 'id';
    }

    /**
     * Get the unique identifier for the user.
     *
     * @return mixed
     */
    public function getAuthIdentifier()
    {
        return $this->id;
    }

    /**
     * Get the password for the user.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->password;
    }

    /**
     * Get the token value for the "remember me" session.
     *
     * @return string
     */
    public function getRememberToken()
    {
        // TODO: Implement getRememberToken() method.
    }

    /**
     * Set the token value for the "remember me" session.
     *
     * @param string $value
     * @return void
     */
    public function setRememberToken($value)
    {
        // TODO: Implement setRememberToken() method.
    }

    /**
     * Get the column name for the "remember me" token.
     *
     * @return string
     */
    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    public function countryGroup()
    {
        return $this->belongsTo(CountryGroup::class, 'country_group_id');
    }

    public function countryGroupHistories()
    {
        return $this->hasMany(UserCountryGroupHistory::class, 'user_id');
    }

    public function getEffectiveWalletCurrencyCodeAttribute(): string
    {
        if (!empty($this->wallet_currency_code)) {
            return $this->wallet_currency_code;
        }
        if ($this->countryGroup) {
            return $this->countryGroup->effective_wallet_currency_code;
        }
        return 'EGP';
    }

    /**
     * Get the resolved country group for this user.
     */
    public function getEffectiveCountryGroup(): ?CountryGroup
    {
        if ($this->countryGroup) {
            return $this->countryGroup;
        }
        return app(\App\Services\CountryGroupService::class)->getUserGroup($this);
    }

    /**
     * Check if voice recording is required for this user based on their country group.
     */
    public function requiresVoiceRecording(): bool
    {
        $group = $this->getEffectiveCountryGroup();
        return $group ? (bool) $group->require_voice_recording : true;
    }

    /**
     * Check if contract upload is required for this user based on their country group.
     */
    public function requiresContractUpload(): bool
    {
        $group = $this->getEffectiveCountryGroup();
        return $group ? (bool) $group->require_contract_upload : true;
    }

    /**
     * Check if the user has uploaded/provided their voice recording.
     */
    public function hasVoiceRecording(): bool
    {
        return $this->voiceRecording !== null;
    }

    /**
     * Check if the user has their contract uploaded/received.
     */
    public function hasContractUploaded(): bool
    {
        return in_array((int)$this->contract_status, [2, 4], true) || !empty($this->contract_file);
    }

    /**
     * Check whether this user can transfer money (EC).
     * Returns an array with ['allowed' => bool, 'reason' => string|null].
     */
    public function checkMoneyTransferEligibility(): array
    {
        if ($this->block == 1) {
            return ['allowed' => false, 'reason' => __('lang.account_blocked')];
        }

        if ($this->annual_expired == 1) {
            return ['allowed' => false, 'reason' => __('lang.annual_renew_expired')];
        }

        if ($this->requiresContractUpload() && !$this->hasContractUploaded()) {
            return ['allowed' => false, 'reason' => __('lang.contract_required_to_transfer')];
        }

        if ($this->requiresVoiceRecording() && !$this->hasVoiceRecording()) {
            return ['allowed' => false, 'reason' => __('lang.voice_required_to_transfer')];
        }

        return ['allowed' => true, 'reason' => null];
    }

    /**
     * Check whether this user can be activated.
     * Returns an array with ['allowed' => bool, 'reason' => string|null].
     */
    public function checkActivationEligibility(): array
    {
        if ($this->requiresVoiceRecording() && !$this->hasVoiceRecording()) {
            return ['allowed' => false, 'reason' => __('lang.voice_required_for_activation')];
        }

        if ($this->requiresContractUpload() && !$this->hasContractUploaded()) {
            return ['allowed' => false, 'reason' => __('lang.contract_required_for_activation')];
        }

        return ['allowed' => true, 'reason' => null];
    }
}
