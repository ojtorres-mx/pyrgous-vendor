<?php

namespace App\Models;

use CodeIgniter\Model;
use InvalidArgumentException;

class OrdersMasterModel extends Model
{
    protected $table = 'orders_master';

    protected $primaryKey = 'master_id';

    protected $useAutoIncrement = true;

    protected $useTimestamps = true;

    protected $updatedField  = 'updated_at';

    /*
        $allowedFields is used to specify which fields in the database table can be set
        using insert(), update(), or save() methods of the Model.
    */
    protected $allowedFields =
    [
        'status',
        'order_number',
        'requestor',
        'customer_code',
        'total_amount',
        'subtotal',
        'taxes',
        'discount',
        'vendor_code',
        'order_date',
		'delivery_date',
        'company_name',
        'contact_info',
        'billing_address',
        'shipping_address',
        'shipping_method',
        'shipping_terms',
        'payment_terms',
        'authorization',
        'has_returned_products',
        'has_missed_products',
        'has_rejected_products',
        'created_by',
        'updated_by',
    ];
}
