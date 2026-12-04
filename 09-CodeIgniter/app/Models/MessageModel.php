<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table         = 'messages';
    protected $returnType    = 'array';
    protected $allowedFields = ['name', 'email', 'whatsapp', 'topic', 'message'];
    protected $useTimestamps = true;
    protected $updatedField  = '';
}
