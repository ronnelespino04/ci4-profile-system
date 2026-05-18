<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    public function index()
    {
        $model = new UserModel();

        $keyword = $this->request->getGet('search');

        if ($keyword) {
            $model->like('name', $keyword);
        }

        $data = [
            'users' => $model->paginate(5),
            'pager' => $model->pager
        ];

        return view('users/index', $data);
    }

    public function create()
    {
        return view('users/create');
    }

    public function store()
    {
        try {

            // 1. Validate input
            $rules = [
                'avatar' => [
                    'rules' => 'uploaded[avatar]'
                        . '|max_size[avatar,2048]'
                        . '|is_image[avatar]'
                        . '|mime_in[avatar,image/jpg,image/jpeg,image/png]',
                    'errors' => [
                        'uploaded' => 'Please upload an image.'
                    ]
                ]
            ];

            if (! $this->validate($rules)) {
                return redirect()->back()->withInput();
            }

            // 2. Get file
            $file = $this->request->getFile('avatar');

            if (!$file || !$file->isValid()) {
                throw new \Exception("Invalid file upload or file missing");
            }

            // 3. Generate safe file name
            $newName = $file->getRandomName();

            // 4. Ensure upload folder exists (IMPORTANT FIX)
            if (!is_dir(FCPATH . 'uploads')) {
                mkdir(FCPATH . 'uploads', 0777, true);
            }

            // 5. Move file safely
            $file->move(FCPATH . 'uploads', $newName);

            // 6. Save data
            $model = new UserModel();

            $data = [
                'name'   => $this->request->getPost('name'),
                'avatar' => $newName
            ];

            if (! $model->insert($data)) {
                throw new \Exception(json_encode($model->errors()));
            }

            return redirect()->to('/users');

        } catch (\Throwable $e) {
            echo "<pre>";
            echo "ERROR:\n";
            echo $e->getMessage();
            echo "\n\nTRACE:\n";
            echo $e->getTraceAsString();
            exit;
        }
    }
}