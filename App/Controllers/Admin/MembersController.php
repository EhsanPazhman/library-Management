<?php 
namespace App\Controllers\Admin;

use App\Utils\Validator;
use App\Models\UserModel;

class MembersController {
    private $membersModel;
    private $request;

    public function __construct()
    {
        $this->membersModel = new UserModel();
        global $request;
        $this->request = $request;
    }
    public function index() {
        $members = $this->membersModel->findAll();
        $data = [
            'members' => $members,
        ];
        view('admin.sections.members',$data);
    }
    public function addMember()
{
    if ($this->request->method() === 'post') {
        $data = [
            'first_name'   => trim($this->request->input('first_name')),
            'last_name'    => trim($this->request->input('last_name')),
            'phone_number' => trim($this->request->input('phone')),
            'email'        => trim($this->request->input('email')),
            'password'     => $this->request->input('password'),
            'role'         => $this->request->input('role') 
        ];

        $errors = Validator::validateRegister($data);
        if (!empty($errors)) {
            return view('admin.sections.members', ['errors' => $errors, 'old' => $data]);
        }

        $this->membersModel->createUser($data, $data['role']);
        $_SESSION['success'] = "Member added successfully!";
        return $this->request->redirect('dashboard/members');
    }

    view('admin.sections.members');
}
public function editMember()
{
    if ($this->request->method() === 'post') {
        $id = $this->request->input('user_id'); 
        if (!$id) {
            $_SESSION['error'] = "User ID is required!";
            return $this->request->redirect('dashboard/members');
        }

        $member = $this->membersModel->findById($id);
        if (!$member) {
            $_SESSION['error'] = "User not found!";
            return $this->request->redirect('dashboard/members');
        }

        // دریافت مقادیر جدید از فرم
        $updatedData = [];
        $fields = ['first_name', 'last_name', 'phone_number', 'email', 'role'];

        foreach ($fields as $field) {
            $newValue = trim($this->request->input($field));
            if ($newValue !== $member->$field) { // فقط مقدارهای تغییر کرده را ذخیره کن
                $updatedData[$field] = $newValue;
            }
        }

        // بررسی ایمیل تکراری
        if (isset($updatedData['email']) && $this->membersModel->existsByEmail($updatedData['email'])) {
            $_SESSION['error'] = "This email is already taken!";
            return $this->request->redirect('dashboard/members');
        }

        // بررسی شماره تلفن تکراری
        if (isset($updatedData['phone_number']) && $this->membersModel->existsByPhone($updatedData['phone_number'])) {
            $_SESSION['error'] = "This phone number is already taken!";
            return $this->request->redirect('dashboard/members');
        }

        // اگر هیچ تغییری صورت نگرفته باشد، نیازی به اجرای کوئری نیست
        if (empty($updatedData)) {
            $_SESSION['info'] = "No changes were made.";
            return $this->request->redirect('dashboard/members');
        }

        // اگر پسورد جدید وارد شده باشد، اضافه کن
        if ($this->request->input('password')) {
            $updatedData['password'] = password_hash($this->request->input('password'), PASSWORD_DEFAULT);
        }
        // به‌روزرسانی فقط مقادیر تغییر کرده
        $this->membersModel->update($id, $updatedData);
        $_SESSION['success'] = "Member updated successfully!";
        return $this->request->redirect('dashboard/members');
    }

    return view('admin.sections.members');
}
public function deleteMember()
{
    $id = $this->request->get_route_param('id');
    $this->membersModel->delete($id);
    $_SESSION['success'] = "Member Successfully Deleted!";
    return $this->request->redirect('dashboard/members');
}

}
