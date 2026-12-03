<?php

namespace App\Controllers;

use App\Models\User;

class UsersController
{
    private function findUserFromQuery()
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id) {
            return null;
        }
        return User::find($id);
    }

    public function index()
    {
        $title = 'Users';
        $users = User::all();
        view('users/index', compact('title', 'users'));
    }

    public function create()
    {
        $title = 'New User';
        view('users/create', compact('title'));
    }

    public function store()
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        $existing = User::where('email', $email);
        if ($existing || $password === '' || $password !== $passwordConfirm) {
            return redirect('/admin/users/create');
        }

        $user = new User();
        $user->name = $name;
        $user->email = $email;
        $user->password = password_hash($name . $email . $password . md5('yolo'), PASSWORD_BCRYPT);
        $user->save();
        return redirect('/admin/users');
    }

    public function view()
    {
        $user = $this->findUserFromQuery();
        if ($user) {
            $title = $user->name;
            return view('users/view', compact('title', 'user'));
        }
        echo 404;
    }

    public function edit()
    {
        $user = $this->findUserFromQuery();
        if ($user) {
            $title = 'Edit User';
            return view('users/edit', compact('title', 'user'));
        }
        echo 404;
    }

    public function update()
    {
        $user = $this->findUserFromQuery();
        if ($user) {
            $user->name = $_POST['name'] ?? $user->name;
            $user->email = $_POST['email'] ?? $user->email;
            if (!empty($_POST['password'])) {
                $user->password = password_hash($user->name . $user->email . $_POST['password'] . md5('yolo'), PASSWORD_BCRYPT);
            }
            $user->save();
            return redirect('/admin/users');
        }
        echo 404;
    }

    public function delete()
    {
        $user = $this->findUserFromQuery();
        if ($user) {
            $user->delete();
            return redirect('/admin/users');
        }
        echo 404;
    }
}
