<?php

namespace App\Models;

use CodeIgniter\Model;

class RakModel extends Model
{
    protected $table = 'rak';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_rak', 'lokasi'];
}
