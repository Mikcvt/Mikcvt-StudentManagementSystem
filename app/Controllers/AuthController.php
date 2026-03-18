<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{

    public function login()
    {
        return view('auth/login');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function saveRegister()
    {
        $model = new UserModel();
        
        // newly registered users get the student role by default usually
        $db = \Config\Database::connect();
        $studentRole = $db->table('roles')->where('name', 'student')->get()->getRow();
        $roleId = $studentRole ? $studentRole->id : null;

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_BCRYPT
            ),
            'role_id' => $roleId
        ];

        $model->insert($data);

        return redirect()->to('/login')->with('success','Account Created');
    }

    public function loginUser()
    {
        $model = new UserModel();
        $session = session();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $model->select('users.*, roles.name as role_name')
                      ->join('roles', 'roles.id = users.role_id', 'left')
                      ->where('email', $email)
                      ->first();

        if($user && password_verify($password, $user['password']))
        {
            $role = $user['role_name'] ?? 'student'; // fallback

            $session->set([
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $role, 
                ],
                'logged_in' => true // Keep legacy compatibility
            ]);

            return match($role) {
                'admin' => redirect()->to('/dashboard'),
                'teacher' => redirect()->to('/dashboard'),
                'student' => redirect()->to('/student/dashboard'),
                default => redirect()->to('/login'),
            };
        }

        return redirect()->to('/login')->with('error','Invalid Login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function unauthorized()
    {
        return view('errors/unauthorized');
    }

}
