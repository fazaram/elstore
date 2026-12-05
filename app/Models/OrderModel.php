<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'invoice_no', 'user_id', 'product_id', 'payment_method_id',
        'game_user_id', 'game_server', 'price', 'service_fee',
        'payment_fee', 'total', 'status','snap_token'
    ];
}