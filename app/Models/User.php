<?php

namespace App\Models;

 use App\Notifications\CustomResetPasswordNotification;
 use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
 use Illuminate\Support\Facades\Storage;
 use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'type',
        'email',
        'phone',
        'image',
        'cr_number',
        'vat_number',
        'self_employment_document',
        'is_active',
        'location',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];


    # USER TYPES
    const STORE = 'store';
    const SALES_REPRESENTATIVE = 'sales representative';
    const ONLINE_STORE = 'online store';

    public static array $user_types = [
      self::STORE,
      self::SALES_REPRESENTATIVE,
      self::ONLINE_STORE,
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];
    protected $appends = ['orders_count', 'image_url', 'self_employment_document_url'];
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPasswordNotification($token));
    }

    function user_address(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    public function orders(): HasMany
    {

        return $this->hasMany(Order::class, 'created_by');
    }


    /**
     * @return int
     */
    public function getOrdersCountAttribute()
    {
        return $this->orders()->count();
    }


    /**
     * @return string
     */
    public function getImageUrlAttribute(): string
    {
        return $this->image == '' ?  asset('admin/images/logo.svg') :Storage::url($this->image);
    }


    /**
     * @return string
     */
    public function getSelfEmploymentDocumentUrlAttribute(): string
    {
        return $this->self_employment_document == ''
            ?  asset('admin/images/logo.svg') :Storage::url($this->self_employment_document);
    }
}
