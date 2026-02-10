<?php

namespace App\Models;

use CodeIgniter\Model;
use InvalidArgumentException;

class VendorsModel extends Model
{
    protected $table = 'users';

    protected $primaryKey = 'profile_id';

    protected $useAutoIncrement = true;

    protected $useTimestamps = true;

    protected $updatedField  = 'updated_at';

    protected $allowedFields =
    [
        'status',
        'profile_id',
        'user_type',
        'user_code',
        'name',
        'first_name',
        'last_name',
        'dept',
        'section',
        'position',
        'phone',
        'mobile',
        'email',
        'address',
        'creator_user',
        'updated_at'
    ];


    /**
     * @param 0|int $id
     *
     * @return Query Result object|null
     */
    public function getUserById(int $id = 0)
    {
        // This returns a Query Result object
        $query = $this->db->table('users')->where('id', $id)->get();
        return $query;
    }




    /**
     * @param 0|int $id
     *
     * @return Query Result object|null
     */
    public function getUserByUserCode(string $uc)
    {
        $query = $this->db->table('users')->where('user_code', $uc)->get();
        return $query; //  $this->getLastQuery());
    }





    /**
     * @param 0|int $id
     *
     * @return Query Result object|null
     */
    public function getUserByProfileId(int $id = 0)
    {
        // This returns a Query Result object
        $query = $this->db->table('users')->where('profile_id', $id)->get();
        return $query;
    }







    /**
     * @param 0|int $id
     *
     * @return Query Result object|null
     */
    public function getMasterId(int $id = 0)
    {
        // This returns a Query Result object
        $query = $this->db->table('users')->where('id', $id)->get();
        return $query;
    }





    /**
     * @param 0|int $id
     *
     * @return Query Result object|null
     */
    public function getUserDetailById(int $user_profile_id = 0)
    {
        // This returns a Query Result object
        $row = $this->where('profile_id', $user_profile_id)->first(); // table('users')
        return $row;
    }





    /**
     * @param string 
     *
     * @return true or false depending if the email is registered in the 'users' table.
     * 
     */
    public function is_email_registered($email = null)
    {
        if ($email === null) throw new InvalidArgumentException("A valid email parameter is required, empty.");
        $count = $this->where('email', $email)->countAllResults();
        return ($count > 0) ? true : false;
    }





    /**
     * 
     * @return Query Result object|null
     */
    public function getUsers()
    {
        return $this->findAll();
    }


    /**
     * 
     * @param 0|int $id
     *
     * @return integer|null
     */
    public function deleteRecord($id = null)
    {
        if ($id === null) {
            return redirect()->to('/users')->with('error', 'invalid ID param for delete operation.'); // or throw an exception
        }

        $this->delete($id);
        return $this->db->affectedRows();
    }


    /**
     * update detail data for the new created user
     * 
     * @param 0|int $id & array
     *
     * @return true|false
     */
    public function updateNewUserData($id, $data)
    {
        // Load the Query Builder for the 'users' table
        $builder = $this->db->table('users');

        // Specify the condition for the update
        $builder->where('id', $id);

        // Execute the update method, it will returns a boolean value (TRUE/FALSE) based on success/failure
        $result = $builder->update($data);

        // $query = $this->getLastQuery();

        return $result;
    }


    /**
     * 
     * @param 0|int $id & array
     *
     * @return true|false
     */
    public function updateUserData($id, $data)
    {
        // Load the Query Builder for the 'users' table
        $builder = $this->db->table('users');

        // Specify the condition for the update
        $builder->where('profile_id', $id);

        // Execute the update method, it will returns a boolean value (TRUE/FALSE) based on success/failure
        $result = $builder->update($data);

        // $query = $this->getLastQuery();

        return $result;
    }
}
