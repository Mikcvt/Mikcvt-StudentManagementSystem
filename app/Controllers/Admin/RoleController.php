<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class RoleController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        // 1. Get Roles
        $builder = $db->table('roles');
        $builder->select('roles.*, (SELECT COUNT(id) FROM users WHERE users.role_id = roles.id) as user_count');
        $data['roles'] = $builder->get()->getResultArray();
        
        // 2. Get Users for the Dropdown Assignment Panel
        $userBuilder = $db->table('users');
        $userBuilder->select('users.id, users.name, users.email, roles.name as role_name, roles.label as role_label, users.role_id');
        $userBuilder->join('roles', 'roles.id = users.role_id', 'left');
        $data['users'] = $userBuilder->get()->getResultArray();
        
        return view('admin/roles/index', $data);
    }

    public function create()
    {
        return view('admin/roles/create');
    }

    public function store()
    {
        $db = \Config\Database::connect();
        
        $rules = [
            'name' => 'required|alpha_dash|is_unique[roles.name]',
            'label' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', 'Validation failed or Role slug already exists.');
        }

        $db->table('roles')->insert([
            'name'        => strtolower($this->request->getPost('name')),
            'label'       => $this->request->getPost('label'),
            'description' => $this->request->getPost('description'),
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/roles')->with('success', 'Role created successfully.');
    }

    public function edit($id)
    {
        $db = \Config\Database::connect();
        $data['role'] = $db->table('roles')->where('id', $id)->get()->getRowArray();
        
        if (!$data['role']) {
            return redirect()->to('/admin/roles')->with('error', 'Role not found.');
        }

        return view('admin/roles/edit', $data);
    }

    public function update($id)
    {
        $db = \Config\Database::connect();
        $role = $db->table('roles')->where('id', $id)->get()->getRowArray();
        
        // Locked slugs
        $locked = ['admin', 'teacher', 'student'];
        $newName = strtolower($this->request->getPost('name'));

        if (in_array($role['name'], $locked) && $role['name'] !== $newName) {
            return redirect()->back()->with('error', 'Cannot change the slug of a core system role.');
        }

        $db->table('roles')->where('id', $id)->update([
            'name'        => in_array($role['name'], $locked) ? $role['name'] : $newName,
            'label'       => $this->request->getPost('label'),
            'description' => $this->request->getPost('description'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/roles')->with('success', 'Role updated successfully.');
    }

    public function delete($id)
    {
        $db = \Config\Database::connect();
        $role = $db->table('roles')->where('id', $id)->get()->getRowArray();

        if ($role['name'] === 'admin') {
            return redirect()->to('/admin/roles')->with('error', 'System Admin role cannot be deleted.');
        }

        // Unassign affected users
        $db->table('users')->where('role_id', $id)->update(['role_id' => null]);
        
        // Delete
        $db->table('roles')->where('id', $id)->delete();

        return redirect()->to('/admin/roles')->with('success', 'Role deleted and users unassigned.');
    }
}
