<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Shield\Authentication\Authenticators\Session;
use CodeIgniter\Shield\Traits\Viewable;
use CodeIgniter\Shield\Validation\ValidationRules;
use CodeIgniter\Shield\Models\UserModel;  // Import the Shield model class (for auth_users table)

use App\Libraries\Auth;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use Config\Database; // Import the Database configuration
use App\Models\VendorsModel; // Import the model class to handle our users details table

class Login extends ResourceController
{   
    /**  
     *
     * Index Method - go to login
     */
    public function index()
    {
        return view('/login');
    }



    public function showLoginForm()
    {
        return view('/login');
    }


    
    /**
     * Login Form submmitted
     * Attempts to log the user in.
     */
    public function submitLoginForm(): RedirectResponse
    {   
        if (auth()->loggedIn()) auth()->logout();
        
        $email              = $this->request->getPost('email');
        $user_code          = $this->request->getPost('user_code');
        $password           = $this->request->getPost('password');
        $new_password       = $this->request->getPost('new_password');
        $confirmed_new_pw   = $this->request->getPost('confirm_new_password');

        // Validate here first, since some things,
        // like the password, can only be validated properly here.
        $rules = $this->getValidationRules();
        
        if (! $this->validateData($this->request->getPost(), $rules, [], config('Auth')->DBGroup)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        /** @var array $credentials */
        $credentials             = $this->request->getPost(setting('Auth.validFields')) ?? [];
        $credentials             = array_filter($credentials);
        $credentials['password'] = $this->request->getPost('password');
        $remember                = (bool) $this->request->getPost('remember');

        /** @var Session $authenticator */
        $authenticator = auth('session')->getAuthenticator();

        // Attempt to login
        $result = $authenticator->remember($remember)->attempt($credentials);
        if (! $result->isOK()) {
            return redirect()->route('login')->withInput()->with('error', $result->reason());
        }


        // check if we have to change the password.
        // ----------------------------------------
        // log_message('info', '---- request'  . print_r($this->request, true));

        $changePW = ($this->request->getPost('change_pw') == '1') ? TRUE : FALSE;
        if ($changePW) 
        {
            if ($new_password !== $confirmed_new_pw) 
            {
                session()->setFlashdata('success', 'Nuevo password a modificar no coincide con el confirmado.');
            } 
            else 
            {
                $this->changePwAction($email, $new_password);
                // $user = auth()->user();
            }
            return redirect()->route('login');
        }


        // If an action has been defined for login, start it up.
        if ($authenticator->hasAction()) {
            return redirect()->route('auth-action-show')->withCookies();
        }

        return redirect()->to('/vendor-dashboard/lcp'); // if no errors: redirect to dashboard
        return redirect()->to(config('Auth')->loginRedirect())->withCookies();
    }



    /**
     * change the user's password given the email and the new password.
     *
     * @return object|false if any error
     * 
     */
    public function changePwAction($email, $password)
    {
        if ($email == '' || $password == '') {
            session()->setFlashdata('error', 'Missing Email or New Password parameter.');
            return FALSE;
        }

        if (!$user = $this->getUserByEmail($email)) {
            session()->setFlashdata('error', 'User with Email (' . $email . ') Not found.');
            return FALSE;
        }

        $model = model(UserModel::class);
        $user->password = $password;
        $model->save($user);
        session()->setFlashdata('success', 'Password changed successfully for user: ' . $email);
        return $user;
    }



    /**
     * Show the 'Vendor' user dashboard.
     */
    public function dashboard()
    {
        log_message('info', ' ---- dashboard ----------> ');
        $this->cachePage(300);
        if (!auth()->loggedIn())  return view('login');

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

        return view('/pedido', $data);
    }




    /**
     * Find a User by email and returns the user object.
     *
     * @return object|null
     * 
     */
    public function getUserByEmail($email)
    {
        // 1. Get the User Provider (UserModel instance by default)
        $users = auth()->getProvider();

        // 2. Define the credentials array with the email
        $credentials = ['email' => $email,];

        // 3. Find the user by credentials
        // This method returns a User entity object if found, or null if not found
        $user = $users->findByCredentials($credentials);

        return $user ? $user : null;
    }




    /**
     * Returns the rules that should be used for validation.
     *
     * @return array<string, array<string, list<string>|string>>
     */
    protected function getValidationRules(): array
    {
        $rules = new ValidationRules();

        return $rules->getLoginRules();
    }

   
}
