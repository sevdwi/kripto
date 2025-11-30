<?php

namespace App\Models;

use CodeIgniter\Model;

class NoteModel extends Model
{
    protected $table      = 'notes';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'title',
        'secret_enc',
        'created_at',
    ];

    // Kita tidak pakai timestamp otomatis CI4
    protected $useTimestamps = false;
}
