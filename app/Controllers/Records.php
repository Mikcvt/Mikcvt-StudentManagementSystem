<?php

namespace App\Controllers;

use App\Models\StudentModel;

class Records extends BaseController
{

    public function index()
    {
        $model = new StudentModel();

        $data['records'] = $model->paginate(5);
        $data['pager'] = $model->pager;

        return view('records/index', $data);
    }

    public function create()
    {
        return view('records/create');
    }

    public function store()
    {
        $model = new StudentModel();

        $model->insert([
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'gender' => $this->request->getPost('gender'),
        ]);

        return redirect()->to('/records')->with('success','Student Created');
    }

    public function edit($id)
    {
        $model = new StudentModel();

        $data['record'] = $model->find($id);

        return view('records/edit',$data);
    }

    public function update($id)
    {
        $model = new StudentModel();

        $model->update($id,[
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'gender' => $this->request->getPost('gender'),
        ]);

        return redirect()->to('/records')->with('success','Student Updated');
    }

    public function delete($id)
    {
        $model = new StudentModel();

        $model->delete($id);

        return redirect()->to('/records')->with('success','Student Deleted');
    }
}