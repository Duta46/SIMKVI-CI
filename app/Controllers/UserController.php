<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Shield\Entities\User;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        // Optimasi: Join dengan auth_groups_users untuk mengambil grup sekaligus (Cegah N+1)
        $data = [
            'users' => $this->userModel->select('users.*, auth_groups_users.group')
                                       ->join('auth_groups_users', 'auth_groups_users.user_id = users.id', 'left')
                                       ->findAll(),
        ];

        return view('dashboard/users/index', $data);
    }

    public function create()
    {
        if (! auth()->user()->can('users.create')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki izin untuk membuat pengguna.');
        }
        return view('dashboard/users/create');
    }

    public function store()
    {
        if (! auth()->user()->can('users.create')) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki izin untuk membuat pengguna.');
        }
        $rules = [
            'username' => 'required|is_unique[users.username]|max_length[30]|min_length[3]',
            'email'    => 'required|valid_email|is_unique[auth_identities.secret]',
            'password' => 'required|min_length[8]',
            'name'     => 'required|max_length[255]',
            'group'    => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = new User([
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'name'     => $this->request->getPost('name'),
            'phone'    => $this->request->getPost('phone'),
        ]);

        if (! $this->userModel->save($user)) {
            return redirect()->back()->withInput()->with('errors', $this->userModel->errors());
        }

        // Get the inserted user to add to group
        $user = $this->userModel->find($this->userModel->getInsertID());
        $user->addGroup($this->request->getPost('group'));
        $user->activate();

        return redirect()->to('/users')->with('message', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (! auth()->user()->can('users.edit')) {
            return redirect()->to('/users')->with('error', 'Anda tidak memiliki izin untuk mengubah pengguna.');
        }
        $user = $this->userModel->find($id);

        if (! $user) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $data = [
            'user' => $user,
        ];

        return view('dashboard/users/edit', $data);
    }

    public function update($id)
    {
        if (! auth()->user()->can('users.edit')) {
            return redirect()->to('/users')->with('error', 'Anda tidak memiliki izin untuk mengubah pengguna.');
        }
        $user = $this->userModel->find($id);

        if (! $user) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $rules = [
            'username' => "required|is_unique[users.username,id,{$id}]|max_length[30]|min_length[3]",
            'email'    => "required|valid_email|is_unique[auth_identities.secret,user_id,{$id}]",
            'name'     => 'required|max_length[255]',
            'group'    => 'required',
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[8]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user->fill([
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'name'     => $this->request->getPost('name'),
            'phone'    => $this->request->getPost('phone'),
        ]);

        if ($this->request->getPost('password')) {
            $user->password = $this->request->getPost('password');
        }

        if (! $this->userModel->save($user)) {
            return redirect()->back()->withInput()->with('errors', $this->userModel->errors());
        }

        // Update Group
        $user->syncGroups($this->request->getPost('group'));

        return redirect()->to('/users')->with('message', 'Pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (! auth()->user()->can('users.delete')) {
            return redirect()->to('/users')->with('error', 'Anda tidak memiliki izin untuk menghapus pengguna.');
        }
        if ($id == auth()->id()) {
            return redirect()->to('/users')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($this->userModel->delete($id, true)) {
            return redirect()->to('/users')->with('message', 'Pengguna berhasil dihapus.');
        }

        return redirect()->to('/users')->with('error', 'Gagal menghapus pengguna.');
    }
}
