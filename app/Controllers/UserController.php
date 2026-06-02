<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    public function profile($id = 1)
    {
        $model = new UserModel();

        $data = [
            'user' => $model->find($id)
        ];

        return view('profile', $data);
    }

    public function uploadAvatar($id)
    {
        $model = new UserModel();

        $rules = [
            'avatar' => [
                'label' => 'Profile Picture',
                'rules' => 'uploaded[avatar]|is_image[avatar]|mime_in[avatar,image/jpg,image/jpeg,image/png,image/webp]|max_size[avatar,2048]'
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', $this->validator->listErrors());
        }

        $file = $this->request->getFile('avatar');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads', $newName);

            $model->update($id, [
                'avatar' => $newName
            ]);

            return redirect()->to('/users')->with('success', 'Profile picture uploaded successfully.');
        }

        return redirect()->back()->with('error', 'Upload failed. Please try again.');
    }

    public function list()
    {
        $model = new UserModel();

        $data = [
            'users' => $model->paginate(5),
            'pager' => $model->pager
        ];

        return view('user_list', $data);
    }
}