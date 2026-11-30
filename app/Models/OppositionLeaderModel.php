<?php

namespace App\Models;

use CodeIgniter\Model;

class OppositionLeaderModel extends Model
{
    protected $table            = 'opposition_leaders';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'mla_code',
        'profile_photo',
        'mla_name',
        'education',
        'profession',
        'dob',
        'first_elected',
        'current_term',
        'committees',
        'biography',
        'email',
        'password',
        'mobile',
        'gender',
        'party',
        'state_id',
        'district_id',
        'constituency_id',
        'address',
        'pincode',
        'aadhaar',
        'joining_date',
        'status',
        'api_token',
        'fcm_token',
        'token_expiry'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
