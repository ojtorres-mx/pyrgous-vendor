<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\API\ResponseTrait; // Optional, for easy JSON responses
use Config\Database; // Import the Database configuration
use App\Models\OrdersMasterModel; // 
use App\Models\OrdersDetailModel; // 
use Exception;

/**
 * @property \CodeIgniter\HTTP\IncomingRequest $request
 */
class Orders extends BaseController
{
    use ResponseTrait; // Use the trait

    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        //
    }
	
	
	
    /**
	 *
     * Run the view that will get the order info from the API.
     *
     */
    public function getAndShowOrder($id = null)
    {   
		$data = ['id' => $id,];
        return view('/order', $data);
    }



    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        return view('views/order');
    }

    /**
     * Return a new resource object, with default properties.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        //
    }


    /**
     * Create a new resource object (Order), from "posted" parameters.
     *
     * Called when a New 'Products Order' is submitted
     * 
     * @return ResponseInterface
     */
    public function create()
    {
        helper(['form']); // Load the form helper

        // 1. Get the raw JSON string from the request body
        $jsonString = $this->request->getPost('order');

        // 2. Decode the JSON string into a PHP object (default) or array
        // Use true as the second parameter for an associative array
        $orderData = json_decode($jsonString, true); // true for array, false for object

        // Check if decoding was successful and if it's an array/object
        if (json_last_error() === JSON_ERROR_NONE && is_array($orderData)) 
		{
		 /* Access your data
            $items = $orderData['items'] ?? []; // Using null coalescing for safety
			
            // Example: Loop through items
            foreach ($items as $item) { log_message('info', 'Item ID: ' . ($item['id'] ?? 'N/A')); }
			log_message('info', '1 ---- orderData ----------> '  . print_r($orderData, true));
         */
        } else {
            // Handle JSON decoding errors
            log_message('error', 'Failed to decode JSON: ' . json_last_error_msg());
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid JSON received.'])
                ->setStatusCode(400); // Bad Request
        }


        // 3. Get the validation service instance
        $validation = \Config\Services::validation();

        // Define custom error messages
        $rules = // IMPORTANT check for duplicated order_number
            [
                'status_code' => [
                    'label' => 'Status Code',
                    'rules' => 'required|string|min_length[1]|max_length[1]',
                    'errors' => [
                        'string' => 'Solo una letra Mayuscula.'
                    ]
                ],
                'created_at' => [
                    'label' => 'Created at',
                    'rules' => 'required|string',
                    'errors' => [
                        'string' => 'Fecha del Pedido invalida.'
                    ]
                ],
                'delivery_date' => [
                    'label' => 'Delivery Date',
                    'rules' => 'required|regex_match[/^\d{4}[\/-]\d{2}[\/-]\d{2}$/]',
                    'errors' => [
                        'valid_date' => 'Fecha tentativa de entrega, invalida.'
                    ]
                ],
                'created_by_code' => [
                    'label' => 'created by',
                    'rules' => 'required|min_length[6]|max_length[8]|alpha_numeric',
                    'errors' => [
                        'alpha_numeric' => 'Entre 6 y 8 caracteres alphanumericos.'
                    ]
                ],
                'customer_code' => [
                    'label' => 'Customer Code',
                    'rules' => 'required|min_length[1]|max_length[20]|alpha_numeric',
                    'errors' => [
                        'alpha_numeric' => 'Hasta 20 caracteres alphanumericos.'
                    ]
                ],
                'products' => [
                    'label' => 'Products Array',
                    'rules' => 'required', // This is the actual validation rule
                    'errors' => [
                        'required' => 'The products array is required.', // This is the custom error message
                    ],
                ],
                'products.*.id' => [
                    'label' => 'Product ID',
                    'rules' => 'required',
                    'required'   => 'Product ID is required for each item.',
                    'is_natural' => 'Product ID must be a positive integer.',
                ],
                'products.*.qty' => [
                    'label' => 'Qty',
                    'rules' => 'required',
                    'required'   => 'Quantity is required for each item.',
                    'decimal'    => 'Quantity must be a positive number.',
                ],
            ];

        // Setvalidation  rules with custom error messages
        $validation->setRules($rules);

        // 5. Run the validation with the JSON data
        if ($validation->run($orderData)) {
            // Validation successful
            $status_code  = 'S'; // Server
            $status_name  = 'Enviado';
            $order_number = $this->get_next_order_number();

            $orderData['status']        = $status_code;
            $orderData['order_number']  = $order_number;
            $orderData['requestor']     = $orderData['created_by_code'];
            $orderData['created_by']    = $orderData['created_by_code'];
			$orderData['order_date'] 	= $orderData['created_at'];
			$orderData['delivery_date'] = $orderData['delivery_date'];
			$orderData['vendor_code']   = $orderData['created_by_code'];
			
            $master = model(OrdersMasterModel::class);
            $detail = model(OrdersDetailModel::class);

            // Process the data (e.g., save to the database)
            // Insert the data in 'Master' table using the model's insert() method
            $master_id = $master->insert($orderData);

            // Check the result and respond
            if ($master_id) {
                // $master_id contains the ID of the new row if master row created successful
                log_message('info', 'Order ' . $order_number . ' created successfully with ID: ' . $master_id);

                $products = $orderData['products'];

                $prod  = [];
                foreach ($products as $p) {
                    $prod =
                        [
                            'master_id'     => $master_id,
                            'order_number'  => $order_number,
                            'product_code'  => $p['id'],
                            'qty'           => $p['qty'],
                            'uom'           => $p['uom_code'],
                        ];


                    if ($detail->insert($prod))
                        continue;
                    else
                        return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to create Order.', 'order_number'  => '', 'status_code' => 'E', 'status_name' => 'error']);
                }

                return $this->response->setJSON(['status' => 'success', 'message' => 'Order processed!', 'order_number'  => $order_number, 'status_code' => $status_code, 'status_name' => $status_name]);
            } else {
                // insertion in Master failed - Send a JSON response back to the client
                return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to create Order.', 'order_number'  => '', 'status_code' => 'E', 'status_name' => 'error']);
            }
        } else {
            log_message('error', '---- Validation failed'  . print_r($this->failValidationErrors($validation->getErrors()), true));
            return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to create Order.', 'order_number'  => '', 'status_code' => 'E', 'status_name' => 'error']);
        }
    }



    /**
     * Return the editable properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function edit($id = null)
    {
        //
    }

    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        //
    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        //
    }





    /*
	*	return an 'Order' number based in the latest + 1
	*/
    # 
    private function get_next_order_number()
    {
        # regex_match[/^SDP\d{2}\d{3}$/]'

        $order_number = 'SDP' . date('y') . '001';
        $db = Database::connect();
        $builder = $db->table('orders_master');
        $totalRows = $builder->countAll();

        if ($totalRows > 0) {
            $builder->orderBy('master_id', 'DESC'); // Order by the primary key descending
            $query   = $builder->get(1);     // Limit to 1 result
            $row = $query->getRow();         // Get the single result row as an object

            if (isset($row) && $row->order_number != '' && strlen($row->order_number) == 8) {
                $order_number = $row->order_number;

                $l = strlen($row->order_number);
                if ($l == 8) {    # SDP20001
                    $last = substr($order_number, 5, 3);
                    $next = $last + 1;
                    if ($next < 10) $next = '00' . $next;
                    else
					if ($next < 100) $next = '0' . $next;

                    $sdp_yy = substr($order_number, 3, 2);
                    if ($sdp_yy != date('y')) $sdp_yy = date('y');
                    $order_number = 'SDP' . $sdp_yy . $next;
                }
            }
        }

        return $order_number;
    }


    /*
	*	Order Number Custom validation method 
	*/
    # 
    public function checkOrderNumber($order_number): bool
    {
        // The regex dynamically includes the current year
        $currentYear = date('y');
        $pattern = "/^SDP{$currentYear}\d{3}$/";

        return (bool) preg_match($pattern, $order_number);
    }




    /*
    *	Order Number Custom validation method 
    */
    # 
    function validate_data($order_number): bool
    {
        $validation = \Config\Services::validation();
        $validation->setRules(
            [
                'user_dept' => [
                    'label' => 'Departamento',
                    'rules' => 'permit_empty|min_length[5]|max_length[50]|alpha_numeric',
                    'errors' => [
                        'alpha_numeric' => 'Solo caracteres alphanumericos.'
                    ]
                ],
                'user_address' => [
                    'label' => 'Direccion',
                    'rules' => 'permit_empty|min_length[10]|max_length[150]',
                    'errors' => [
                        'alpha_numeric' => 'Hasta 150 caracteres.'
                    ]
                ],
                'user_section' => [
                    'label' => 'Seccion',
                    'rules' => 'permit_empty|min_length[2]|max_length[50]',
                    'errors' => [
                        'alpha_numeric' => 'Solo caracteres alphanumericos.'
                    ]
                ],
                'user_position' => [
                    'label' => 'Posicion',
                    'rules' => 'permit_empty|min_length[3]|max_length[50]',
                    'errors' => [
                        'alpha_numeric' => 'Solo caracteres alphanumericos.'
                    ]
                ],
                'user_type'     => 'permit_empty|min_length[2]|max_length[20]',
                'user_name'     => 'permit_empty|min_length[2]',
                'user_lastname' => 'permit_empty|min_length[2]',
                'user_mobile'   => 'permit_empty|min_length[10]',
            ]
        );
        return $validation->run();
    }


    /*
    ou can perform database joins to fetch the master record along with its associated detail records. 
    This logic is typically placed in a method within the MasterModel. 
    // In MasterModel.php
    public function getMasterWithDetails($masterId)
    {
        return $this->select('master_table.*, detail_table.*')
                    ->join('detail_table', 'detail_table.master_id = master_table.id')
                    ->where('master_table.id', $masterId)
                    ->findAll();
    }

    Fetching Data Separately in the Controller
    For simpler scenarios, you might fetch the master data and then the related detail data separately within the controller.
    // In a Controller
    public function view($masterId)
    {
        $masterModel = new \App\Models\MasterModel();
        $detailModel = new \App\Models\DetailModel();

        $data['master'] = $masterModel->find($masterId);
        $data['details'] = $detailModel->where('master_id', $masterId)->findAll();

        // Pass data to the view
        return view('master_detail_view', $data);
    }

	log_message('info', 'Received items: ' . print_r($orderData, true));
    */
}
