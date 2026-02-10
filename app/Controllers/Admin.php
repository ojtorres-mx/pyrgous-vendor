<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Shield\Models\UserModel;  // Import the Shield model class (for auth_users table)
use CodeIgniter\Shield\Validation\ValidationRules;
use Config\Database; // Import the Database configuration

class Admin extends BaseController
{
    public function index()
    {
        if (auth()->loggedIn()) 
        {
            $user = auth()->user();

            if ($user->inGroup('vendor')) 
            {   log_message('info', '1 ---- in group vendor ----------> ' );
                return view('lcp');
            } 
            else 
            {   // Not a Vendor user
                log_message('info', '1 ---- Not a Vendor user ----------> ' );
                session()->setFlashdata('info', 'Aplicacion permitida solo a los Vendedores.');
                return view('user_info');
            }
        } 
        else return view('login');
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



    public function changePwView($user_code, $id)
    {
        helper(['form']); // Load the form helper

        if (! auth()->loggedIn()) {
            // The user is logged in, redirect to 'dashboard'
            session()->setFlashdata('error', 'Requestor User not logged in.');
            return redirect()->back()->withInput()->with('errors', 'The user is NOT logged in');
        }
        $data = ['user_code' => $user_code, 'id' => $id];
        return view('admin/change_pw', $data);
    }




    public function changePwAction()
    {
        if (! $this->request->is('post')) {
            session()->setFlashdata('error', 'Invalid Input: request is not a post.');
            return redirect()->back()->withInput()->with('errors', 'Invalid Input: request is not a post.');
        }

        $userId    = $this->request->getPost('user_id');
        $user_code = $this->request->getPost('user_code');
        $password  = $this->request->getPost('password');

        $model = model(UserModel::class);
        $user  = $model->findById($userId);
        $user->password = $password;
        $model->save($user);

        return redirect()->to('admin/users')->with('success', 'Clave/Password del usuario: <b>' . $user_code . '</b>, actualizada, Nueva: (<b>' . $user->password . '</b>) , intente Login con esta.');
    }



    public function activity($id)
    {
        // $id MUST BE the PK in auth_users table
        if (! $id) {
            session()->setFlashdata('error', 'Missing param ID: ' . $id);
            return redirect()->back()->withInput()->with('errors', 'Missing param ID.');
        }
        helper(['form']); // Load the form helper

        $model = model(UserModel::class);
        $user  = $model->findById($id);
        $data1  = $user->toRawArray();
        $data = ['user' => $data1];
        return view('admin/activity', $data);
        // return redirect()->to('/users')->with('success', 'Actividad del usuario:' . $id);
    }




    public function odp()
    {
        if (!auth()->loggedIn())  return view('admin/login');

        helper(['form']); // Load the form helper
        $user = auth()->user();
        $user_code = $user->username;
        $user_name = $user->first_name . ' ' . $user->last_name;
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




    public function underConstruction()
    {

        return view('errors/html/under_construction');
    }


    private function updateUserPassword($id, $pw)
    {
        if ($id and $pw) {
            $model = model(UserModel::class);
            $user  = $model->findById($id);
            $user->password = $pw;
            $result = $model->save($user);
            return $result ? TRUE : FALSE;
        }

        return FALSE;
    }



    public function addProductView()
    {
        helper(['form']); // Load the form helper

        if (! auth()->loggedIn()) {
            // The user is logged in, redirect to 'dashboard'
            session()->setFlashdata('error', 'Requestor User not logged in.');
            return redirect()->back()->withInput()->with('errors', 'The user is NOT logged in');
        }

        return view('admin/add_product');
    }
}



/* 
google search: best practices to authenticate users in codeigniter 4 - site: https://shield.codeigniter.com/
--------------------------------------------------------------------

The best practice for authenticating users in CodeIgniter 4 is to use the official, actively maintained CodeIgniter Shield library. This library follows modern security standards and handles the complexities of authentication for you. 
If you choose to build your own system, you must adhere to several security best practices recommended by organizations like OWASP and NIST: 
Core Technical Practices
Use CodeIgniter Shield: Avoid reinventing the wheel. Use the official CodeIgniter Shield library, which provides session-based and token-based authentication, multi-factor authentication (MFA), and email verification features out of the box.
Hash Passwords Securely: Never store passwords in plaintext. Use PHP's built-in, strong, adaptive hashing functions like password_hash() and password_verify(), which use strong algorithms (like bcrypt) and handle salting automatically.
Use Secure Communication: Always use HTTPS to encrypt all data transmitted between the client and server. This prevents credentials from being intercepted over the network.
Validate and Sanitize Input: Validate and sanitize all user input to prevent common attacks like SQL injection and Cross-Site Scripting (XSS). CodeIgniter's validation library should be used extensively.
Implement Session Management: Use CodeIgniter's built-in session management. Regenerate session IDs upon login to prevent session fixation attacks, and destroy sessions completely on logout. Use secure cookie flags like HttpOnly, Secure, and SameSite.
Use Filters for Access Control: In CodeIgniter 4, utilize filters (middleware) to restrict access to certain routes or controllers based on the user's authentication status or role. This enforces authorization in a centralized way, rather than within controller logic. 
Policy and System Practices
Implement Rate Limiting/Account Lockout: Limit the number of failed login attempts from a single IP address or user account to deter brute-force and credential stuffing attacks.
Enforce Strong but Usable Password Policies: Follow modern guidelines (like those from NIST) that prioritize minimum length (e.g., 8 characters) and checking against databases of known weak/breached passwords, rather than complex rules requiring special characters and frequent rotation.
Log and Monitor Activity: Log all authentication attempts (both successes and failures). Monitor these logs for suspicious patterns and set up alerts for potential security incidents.
Keep Everything Updated: Regularly update the CodeIgniter framework itself, along with all third-party libraries and dependencies, to patch known vulnerabilities. 
*/
