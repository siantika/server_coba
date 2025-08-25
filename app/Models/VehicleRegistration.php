<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleRegistration extends Model
{
        protected $fillable = [
        'ticket_number',
        'service_name',
        'price',
        'registration_date',
    ];
}
