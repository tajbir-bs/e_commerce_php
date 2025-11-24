<?php
class AuthController extends Controller {

    public function login() {
        if ($this->isLoggedIn()) {
            $this->redirect('home/index');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $userModel = new User();
            $user = $userModel->authenticate($username, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];

                if (isset($_POST['ajax'])) {
                    $this->jsonResponse(['success' => true, 'message' => 'User login successfull'], 200);
                }

                $this->redirect('home/index');
            } else {
                if (isset($_POST['ajax'])) {
                    $this->jsonResponse(['success' => false, 'message' => 'Invalid username or password'], 401);
                }
                $this->view('auth/login', ['error' => 'Invalid username or password']);
                return;
            }
        }

        $this->view('auth/login');
    }

    public function register() {
        if ($this->isLoggedIn()) {
            $this->redirect('home/index');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = [];

            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            $fullName = trim($_POST['full_name'] ?? '');

            if (empty($username)) {
                $errors[] = 'Username is required';
            }
            if (empty($email)) {
                $errors[] = 'Email is required';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Invalid email format';
            }
            if (empty($password)) {
                $errors[] = 'Password is required';
            } elseif (strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters';
            }
            if ($password !== $confirmPassword) {
                $errors[] = 'Passwords do not match';
            }
            if (empty($fullName)) {
                $errors[] = 'Full name is required';
            }

            if (empty($errors)) {
                $userModel = new User();

                if ($userModel->findByUsername($username)) {
                    $errors[] = 'Username already exists';
                }

                if ($userModel->findByEmail($email)) {
                    $errors[] = 'Email already exists';
                }

                if (empty($errors)) {
                    $success = $userModel->register([
                        'username' => $username,
                        'email' => $email,
                        'password' => $password,
                        'full_name' => $fullName,
                        'role' => 'customer'
                    ]);

                    if ($success) {
                        if (isset($_POST['ajax'])) {
                            $this->jsonResponse(['success' => true, 'message' => 'Registration successful']);
                        }
                        $this->redirect('auth/login');
                    } else {
                        $errors[] = 'Registration failed';
                    }
                }
            }

            if (isset($_POST['ajax'])) {
                $this->jsonResponse(['success' => false, 'errors' => $errors], 400);
            }

            $this->view('auth/register', ['errors' => $errors]);
            return;
        }

        $this->view('auth/register');
    }

    public function logout() {
        session_destroy();
        $this->redirect('home/index');
    }
}

