<?php
namespace App\Controllers;

use App\Models\CourseModel;
use App\Models\UserModel;
use App\Models\EnrollmentModel;

class Admin extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $courseModel = new CourseModel();
        $userModel   = new UserModel();

        return view('admin/index', [
            'courses'  => $courseModel->findAll(),
            'students' => $userModel->where('role', 'student')->findAll()
        ]);
    }

    public function addCourse()
    {
        $courseModel = new CourseModel();
        $courseModel->insert([
            'course_name' => $this->request->getPost('course_name'),
            'description' => $this->request->getPost('description'),
            'sks'         => $this->request->getPost('sks'),
            'created_at'  => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/admin')->with('message', 'Course berhasil ditambahkan!');
    }

    public function deleteCourse($courseId)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $courseModel = new CourseModel();
        $courseModel->delete($courseId);

        return redirect()->to('/admin')->with('message', 'Course berhasil dihapus!');
    }

    public function addStudent()
{
    if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
        return redirect()->to('/login');
    }

    $userModel = new UserModel();

    $data = [
        'full_name' => $this->request->getPost('full_name'),
        'username'  => $this->request->getPost('username'),
        'email'    => $this->request->getPost('email'),
        'password_hash'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'role'      => 'student',
        'created_at'=> date('Y-m-d H:i:s')
    ];

    try {
        $userModel->insert($data);
        return redirect()->to('/admin')->with('message', 'Mahasiswa berhasil ditambahkan!');
    } catch (\Exception $e) {
        return redirect()->to('/admin')->with('error', 'Gagal menambahkan mahasiswa: ' . $e->getMessage());
    }
}

    public function deleteStudent($userId)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $userModel       = new UserModel();
        $enrollmentModel = new EnrollmentModel();

        $user = $userModel->find($userId);
        if ($user && $user['role'] === 'student') {
            $enrollmentModel->where('user_id', $userId)->delete();
            $userModel->delete($userId);
            
            return redirect()->to('/admin')->with('message', 'Mahasiswa berhasil dihapus!');
        }

        return redirect()->to('/admin')->with('error', 'Gagal menghapus mahasiswa.');
    }
}
