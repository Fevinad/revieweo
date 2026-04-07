<?php
require_once __DIR__ . '/../models/CritiqueModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../core/Session.php';

class AdminController {
    private CritiqueModel $critiqueModel;
    private UserModel $userModel;

    public function __construct() {
        Session::start();
        if (!Session::hasRole(2)) { header('Location: /'); exit; }
        $this->critiqueModel = new CritiqueModel();
        $this->userModel = new UserModel();
    }

    public function index(): void {
        $critiques = $this->critiqueModel->getAll();
        $users = $this->userModel->getAll();
        require __DIR__ . '/../views/admin/index.php';
    }

    public function epingle(): void {
        $id = (int)($_GET['id'] ?? 0);
        $this->critiqueModel->toggleEpingle($id);
        header('Location: /admin');
        exit;
    }

    public function deleteUser(): void {
        $id = (int)($_GET['id'] ?? 0);
        $this->userModel->delete($id);
        header('Location: /admin');
        exit;
    }

    public function updateRole(): void {
        $id = (int)($_POST['id'] ?? 0);
        $role = (int)($_POST['role'] ?? 0);
        $this->userModel->updateRole($id, $role);
        header('Location: /admin');
        exit;
    }
}
