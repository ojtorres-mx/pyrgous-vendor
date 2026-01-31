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
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $this->cachePage(300);
        if (!auth()->loggedIn())  return view('admin/login');

        helper(['form']); // Load the form helper
        $model = model(VendorsModel::class);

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

        // Load the Query Builder for a specific table
        $builder = $db->table('customers');
        $builder->orderBy('name', 'ASC');
        $builder->select('code, name, location'); // Select all columns using select('*')
        // $builder->groupBy('name'); // Group the results by the specific column name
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

        return view('admin/pedido', $data);
    }



    public function lcp()
    {
        // $this->cachePage(300);
        if (!auth()->loggedIn())  return view('admin/login');

        helper(['form']); // Load the form helper
        $model = model(VendorsModel::class);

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

        // Load the Query Builder for a specific table
        $builder = $db->table('customers');
        $builder->orderBy('name', 'ASC');
        $builder->select('code, name, location'); // Select all columns using select('*')
        // $builder->groupBy('name'); // Group the results by the specific column name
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

        return view('admin/lcp', $data);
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
