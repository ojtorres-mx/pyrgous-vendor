<?php

namespace App\Models;

use CodeIgniter\Model;
use InvalidArgumentException;

class OrdersDetailModel extends Model
{
    protected $table = 'orders_detail';

    protected $primaryKey = 'detail_id';

    protected $useAutoIncrement = true;

    protected $useTimestamps = true;

    protected $updatedField  = '';

    /*
        $allowedFields is used to specify which fields in the database table can be set
        using insert(), update(), or save() methods of the Model.
    */
    protected $allowedFields =
    [
        'master_id',
        'order_number',
        'product_code',
        'qty',
        'uom',
        'returned',
        'missed',
        'rejected',
    ];


    public function insertProductInOrder($master_id, $product)
    {
        $this->db->table($this->table)
            ->where('master_id', $master_id)
            ->insert($product);

        log_message('error', '---- Validation failed'  . print_r($this->db->getLastQuery(), true));
    }


    public function updateManyRows($masterId, $data)
    {
        log_message('error', '---- data'  . print_r($data, true));
        $db = $this->db;
        $db->transStart(); // Start transaction

        foreach ($data as $detailRow) {
            // Ensure the master_id matches the expected masterId for each row
            if ($detailRow['id'] != $masterId) {
                // Optional: handle mismatch or skip
                continue;
            }

            // Get the unique ID for the detail row
            $detailRowId = $detailRow['id'];

            // Remove the ID from the data array before passing to the update method
            unset($detailRow['id']);

            // Use the built-in update method
            // It automatically adds a WHERE clause for the primary key if specified in the model
            $this->update($detailRowId, $detailRow);

            // Or use Query Builder methods:
            // $db->table($this->table)
            //    ->where('id', $detailRowId)
            //    ->update($detailRow);
        }

        $db->transComplete(); // Complete transaction

        // Check transaction status
        if ($db->transStatus() === false) {
            // Log error or perform additional error handling
            return false;
        }

        return true;
    }
}
