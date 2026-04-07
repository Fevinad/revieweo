<?php
require_once __DIR__ . '/../models/CritiqueModel.php';
require_once __DIR__ . '/../models/CategorieModel.php';
require_once __DIR__ . '/../core/Session.php';

class CritiqueController {
    private CritiqueModel $model;
    private CategorieModel $catModel;

    public function __construct() {
        Session::start();
        $this->model = new CritiqueModel();
        $this->catModel = new CategorieModel();
    }

    public function index(): void {
        $search = $_GET['search'] ?? '';
        $categorieId = (int)($_GET['categorie'] ?? 0);
        $userId = (int)Session::get('user_id');
        $critiques = $this->model->getAll($search, $categorieId, $userId);
        $categories = $this->catModel->getAll();
        require __DIR__ . '/../views/user/index.php';
    }

    public function show(): void {
        $id = (int)($_GET['id'] ?? 0);
        $critique = $this->model->getById($id);
        if (!$critique) { http_response_code(404); die("Critique introuvable"); }
        require __DIR__ . '/../views/user/show.php';
    }

    public function create(): void {
        if (!Session::hasRole(1)) { header('Location: /login'); exit; }
        $categories = $this->catModel->getAll();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $image = $this->handleUpload();
            $this->model->create(
                trim($_POST['titre'] ?? ''),
                trim($_POST['contenu'] ?? ''),
                (int)($_POST['note'] ?? 10),
                (int)Session::get('user_id'),
                $_POST['categories'] ?? [],
                $image
            );
            header('Location: /dashboard');
            exit;
        }
        require __DIR__ . '/../views/critique/create.php';
    }

    public function edit(): void {
        if (!Session::hasRole(1)) { header('Location: /login'); exit; }
        $id = (int)($_GET['id'] ?? 0);
        $critique = $this->model->getById($id);
        if (!$critique) { http_response_code(404); die("Critique introuvable"); }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $image = $this->handleUpload();
            $this->model->update(
                $id,
                trim($_POST['titre'] ?? ''),
                trim($_POST['contenu'] ?? ''),
                (int)($_POST['note'] ?? 10),
                $image
            );
            header('Location: /dashboard');
            exit;
        }
        require __DIR__ . '/../views/critique/edit.php';
    }

    public function delete(): void {
        if (!Session::hasRole(1)) { header('Location: /login'); exit; }
        $id = (int)($_GET['id'] ?? 0);
        $this->model->delete($id);
        header('Location: /dashboard');
        exit;
    }

    public function like(): void {
        header('Content-Type: application/json');
        if (!Session::isLoggedIn()) { echo json_encode(['error' => 'Non connecté']); exit; }
        $data = json_decode(file_get_contents('php://input'), true);
        $result = $this->model->toggleLike((int)Session::get('user_id'), (int)($data['id'] ?? 0));
        echo json_encode($result);
    }

    public function dashboard(): void {
        if (!Session::hasRole(1)) { header('Location: /login'); exit; }
        $critiques = $this->model->getByUser((int)Session::get('user_id'));
        require __DIR__ . '/../views/critique/dashboard.php';
    }

    // ── Gestion upload image ──
    private function handleUpload(): ?string {
        if (empty($_FILES['image']['tmp_name'])) return null;
        $file = $_FILES['image'];
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $allowed)) return null;
        if ($file['size'] > 5 * 1024 * 1024) return null; // max 5MB
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('game_') . '.' . strtolower($ext);
        $dest = __DIR__ . '/../public/img/games/' . $filename;
        if (!is_dir(dirname($dest))) mkdir(dirname($dest), 0755, true);
        if (move_uploaded_file($file['tmp_name'], $dest)) return $filename;
        return null;
    }
}
