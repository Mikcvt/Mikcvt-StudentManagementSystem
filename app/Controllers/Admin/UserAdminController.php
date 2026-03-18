<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class UserAdminController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        // Get Users with their Roles
        $builder = $db->table('users');
        $builder->select('users.id, users.name, users.email, roles.name as role_name, roles.label as role_label, users.role_id');
        $builder->join('roles', 'roles.id = users.role_id', 'left');
        $data['users'] = $builder->get()->getResultArray();

        // Get all Roles for the dropdown
        $data['roles'] = $db->table('roles')->get()->getResultArray();

        return view('admin/users/index', $data);
    }

    public function assignRole($id)
    {
        $db = \Config\Database::connect();
        $userSession = session('user');

        if ($userSession['id'] == $id) {
            return redirect()->to('/admin/users')->with('error', 'You cannot change your own role.');
        }

        $newRoleId = $this->request->getPost('role_id');
        
        $db->table('users')->where('id', $id)->update(['role_id' => $newRoleId ?: null]);

        return redirect()->to('/admin/roles')->with('success', 'User role reassigned successfully.');
    }
}
