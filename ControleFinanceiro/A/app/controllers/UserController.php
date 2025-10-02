<?php
class UserController extends Controller {
    public function login() {
        session_start();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userModel = $this->model('User');

            // Primeiro, tenta autenticar o login
            if ($userModel->login($_POST)) {
                // Busca os dados do usuário pelo e-mail
                $userData = $userModel->getUserByEmail($_POST['email']);

                if ($userData) {
                    // Verifica se o usuário está ativo
                    if ($userData['ativo'] != 1) {
                        $this->view('user/login', ['error' => 'Usuário bloqueado.']);
                        return;
                    }

                    // Usuário autenticado e ativo, faz o login
                    $_SESSION['logged'] = true;
                    foreach ($userData as $key => $value) {
                        $_SESSION["user_$key"] = $value;
                    }
                    header('Location: ./home');
                    exit;

                } else {
                    $this->view('user/login', ['error' => 'Usuário não encontrado.']);
                }
            } else {
                $this->view('user/login', ['error' => 'Login inválido.']);
            }
        } else {
            $this->view('user/login');
        }
    }
}