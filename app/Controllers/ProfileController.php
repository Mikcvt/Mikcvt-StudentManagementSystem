<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function show()
    {
        return redirect()->to('/profile/edit');
    }

    public function edit()
    {
        $userModel = new UserModel();
        $userId = session('user')['id'];
        $data['user'] = $userModel->find($userId);

        return view('profile/edit', $data);
    }

    public function update()
    {
        $userModel = new UserModel();
        $userId = session('user')['id'];
        $user = $userModel->find($userId);

        $rules = [
            'name'  => 'required',
            'email' => "required|valid_email|is_unique[users.email,id,$userId]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validation failed: Please check your inputs.');
        }

        $imageName = $user['profile_image'];
        $file = $this->request->getFile('profile_image');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $ext = $file->getExtension();
            $imageName = 'avatar_' . $userId . '_' . time() . '.' . $ext;

            if (!empty($user['profile_image']) && file_exists(FCPATH . 'uploads/profiles/' . $user['profile_image'])) {
                unlink(FCPATH . 'uploads/profiles/' . $user['profile_image']);
            }
            $file->move(FCPATH . 'uploads/profiles/', $imageName);
        }

        $data = [
            'name'       => $this->request->getPost('name'),
            'gender'     => $this->request->getPost('gender'),
            'email'      => $this->request->getPost('email'),
            'phone'      => $this->request->getPost('phone'),
            'address'    => $this->request->getPost('address'),
            'profile_image' => $imageName
        ];

        // Specific fields only editable if the user is a student OR they are already set
        if (session('user')['role'] === 'student') {
            $data['student_id'] = $this->request->getPost('student_id');
            $data['course']     = $this->request->getPost('course');
            $data['year_level'] = $this->request->getPost('year_level');
            $data['section']    = $this->request->getPost('section');
        }

        $userModel->update($userId, $data);

        // Update session
        $sessionData = session('user');
        $sessionData['name'] = $data['name'];
        if ($imageName) {
            $sessionData['profile_image'] = $imageName;
        }
        session()->set('user', $sessionData);

        return redirect()->to('/profile/edit')->with('success', 'Profile updated successfully.');
    }
}