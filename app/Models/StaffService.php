<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffService extends Model
{
    protected $table = 'staff_services';

    protected $fillable =
    [
        'staff_id',
        'service_id',

    ];

    public $incrementing = true;

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
