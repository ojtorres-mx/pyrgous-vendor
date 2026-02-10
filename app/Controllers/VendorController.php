<?php

namespace App\Controllers;

use App\Libraries\Auth;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use Config\Database; // Import the Database configuration
use App\Models\VendorsModel; // Import the model class to handle our users details table

class VendorController extends ResourceController
{   
    /** 
     * Redirect to Vendor's dashboard by default.
     */
    public function index()
    {
        if (!auth()->loggedIn())  return view('login');
        return redirect()->to('vendor/dashboard');
    }


    /**
     * Show the 'Vendor' user dashboard.
     */
    public function submit()
    {
        log_message('info', ' ---- submit ----------> ');
        return view('/lcp');
    }

    
    
    /**
     * Show the 'Vendor' user dashboard.
     */
    public function dashboard()
    {
        if (!auth()->loggedIn())  return view('login');
       
        $this->cachePage(300);

        helper(['form']); // Load the form helper
        $model = new VendorsModel();

        $user = auth()->user();
        $user_code = $user->username;
        $user_name = '';

        $query = $model->getUserByUserCode($user_code);
        $row = $query->getRow();
        if (isset($row)) {
            $user_name = $row->first_name . ' ' . $row->last_name;
        }

        // Get a database connection instance
        $db = Database::connect();

        // Load the Query Builder for each table
        $builder = $db->table('customers');
        $builder->orderBy('name', 'ASC');
        $builder->select('code, name, location'); 
        $query = $builder->get();
        $customers = $query->getResult(); // or $query->getResultArray()

        $builder = $db->table('products');
        $builder->orderBy('name', 'ASC');
        $query = $builder->get();
        $products = $query->getResult();

        $builder = $db->table('uoms');
        $query = $builder->get();
        $uoms = $query->getResult();

        $data =
            [
                'customers' => $customers,
                'products'  => $products,
                'uoms'      => $uoms,
                'user_code' => $user_code,
                'user_name' => $user_name,
            ];
        
        //    log_message('info', '1 ---- Data ----------> '  . print_r($data, true));
        return view('/vendor_dashboard', $data);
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
        //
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
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        //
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
}
