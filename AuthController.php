<?php
class AuthController extends Controller {

    protected $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    // REGISTER
    public function register() {
        // Check if form is submitted
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            
            // Get form data
            $full_name = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $user_type = trim($_POST['user_type'] ?? 'student');
            $university = trim($_POST['university'] ?? '');
            $academic_year = trim($_POST['academic_year'] ?? '');
            $phone_number = trim($_POST['phone_number'] ?? '');
            
            // Initialize errors
            $errors = [];
            
            // Validate
            if (empty($full_name)) {
                $errors['full_name_err'] = 'Full name is required';
            }
            
            if (empty($email)) {
                $errors['email_err'] = 'Email is required';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email_err'] = 'Invalid email format';
            } elseif ($this->userModel->findUserByEmail($email)) {
                $errors['email_err'] = 'Email already registered';
            }
            
            if (empty($password)) {
                $errors['password_err'] = 'Password is required';
            } elseif (strlen($password) < 6) {
                $errors['password_err'] = 'Password must be at least 6 characters';
            }
            
            // If no errors, register user
            if (empty($errors)) {
                $data = [
                    'full_name' => $full_name,
                    'email' => $email,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'user_type' => $user_type,
                    'university' => $university ?: null,
                    'academic_year' => $academic_year ?: null,
                    'phone_number' => $phone_number ?: null
                ];
                
                if ($this->userModel->register($data)) {
                    flash('register_success', 'Account created successfully! You can now login.');
                    header('Location: ' . URLROOT . '/auth/login');
                    exit;
                } else {
                    die('Something went wrong');
                }
            } else {
                // Load view with errors
                $data = [
                    'full_name' => $full_name,
                    'email' => $email,
                    'full_name_err' => $errors['full_name_err'] ?? '',
                    'email_err' => $errors['email_err'] ?? '',
                    'password_err' => $errors['password_err'] ?? ''
                ];
                $this->view('auth/register', $data);
            }
        } else {
            // Load empty form
            $data = [
                'full_name' => '',
                'email' => '',
                'full_name_err' => '',
                'email_err' => '',
                'password_err' => ''
            ];
            $this->view('auth/register', $data);
        }
    }

    // LOGIN
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            
            $email = trim($_POST['email'] ?? '');
            $password = trim($_POST['password'] ?? '');
            
            $errors = [];
            
            if (empty($email)) {
                $errors['email_err'] = 'Email is required';
            }
            
            if (empty($password)) {
                $errors['password_err'] = 'Password is required';
            }
            
            if (empty($errors)) {
                $user = $this->userModel->login($email, $password);
                
                if ($user) {
                    $_SESSION['user_id'] = $user->id;
                    $_SESSION['user_email'] = $user->email;
                    $_SESSION['user_name'] = $user->full_name;
                    $_SESSION['user_type'] = $user->user_type;
                    $_SESSION['user_role'] = $user->user_type;
                    
                    if ($user->user_type == 'admin') {
                        header('Location: ' . URLROOT . '/admin');
                    } elseif ($user->user_type == 'patient') {
                        header('Location: ' . URLROOT . '/patient');
                    } else {
                        header('Location: ' . URLROOT . '/student');
                    }
                    exit;
                } else {
                    $errors['password_err'] = 'Invalid email or password';
                    $data = [
                        'email' => $email,
                        'email_err' => $errors['email_err'] ?? '',
                        'password_err' => $errors['password_err']
                    ];
                    $this->view('auth/login', $data);
                }
            } else {
                $data = [
                    'email' => $email,
                    'email_err' => $errors['email_err'] ?? '',
                    'password_err' => $errors['password_err'] ?? ''
                ];
                $this->view('auth/login', $data);
            }
        } else {
            $data = [
                'email' => '',
                'email_err' => '',
                'password_err' => ''
            ];
            $this->view('auth/login', $data);
        }
    }

    public function logout() {
        unset($_SESSION['user_id'], $_SESSION['user_email'], $_SESSION['user_name'], $_SESSION['user_type'], $_SESSION['user_role']);
        session_destroy();
        header('Location: ' . URLROOT . '/auth/login');
        exit;
    }
}
?>