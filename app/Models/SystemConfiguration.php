<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemConfiguration extends Model
{
    use HasFactory;

    protected $table = 'system_configuration';
    protected $primaryKey = 'system_config_id';
    public $timestamps = false; // Assuming no created_at/updated_at based on typical legacy schemas

    protected $fillable = ['config_key', 'config_value', 'description'];
}