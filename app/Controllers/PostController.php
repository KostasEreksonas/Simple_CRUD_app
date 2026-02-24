<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;

use function get_pdo;
use function require_login;

class PostController extends Controller {
    public function index(): void {
        require_login();
        $pdo = get_pdo();
        $postModel = new Post($pdo);
        $posts = $postModel->allForUser((int)$_SESSION['user_id']);
        $this->view('post/index', ['posts' => $posts]);
    }

    public function create(): void {
        require_login();
        $title = trim($_POST['title'] ?? '');
        $body  = trim($_POST['body'] ?? '');
        if ($title !== '' && $body !== '') {
            $pdo = get_pdo();
            $postModel = new Post($pdo);
            $postModel->create((int)$_SESSION['user_id'], $title, $body);
        }
        $this->redirect('/');
    }

    public function update(): void {
        require_login();
        $id    = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $body  = trim($_POST['body'] ?? '');
        if ($id > 0 && $title !== '' && $body !== '') {
            $pdo = get_pdo();
            $postModel = new Post($pdo);
            $postModel->update($id, (int)$_SESSION['user_id'], $title, $body);
        }
        $this->redirect('/');
    }

    public function delete(): void {
        require_login();
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo = get_pdo();
            $postModel = new Post($pdo);
            $postModel->delete($id, (int)$_SESSION['user_id']);
        }
        $this->redirect('/');
    }
}
