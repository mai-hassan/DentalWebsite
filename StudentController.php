<?php
  class StudentController extends Controller {
    
    private $caseModel;
    private $userModel;
    
    public function __construct(){
      if(!isLoggedIn() || $_SESSION['user_type'] !== 'student'){
        header('Location: ' . URLROOT . '/auth/login');
        exit;
      }
      $this->caseModel = $this->model('ClinicalCase');
      $this->userModel = $this->model('User');
    }

    public function index(){
      $cases = $this->caseModel->getCases();

      $data = [
        'title' => 'Student Dashboard',
        'cases' => $cases
      ];

      $this->view('student/index', $data);
    }
    
    // Profile page
    public function profile(){
      // Get user data
      $user = $this->userModel->getUserById($_SESSION['user_id']);
      
      $data = [
        'title' => 'Profile Settings',
        'full_name' => $user->full_name,
        'email' => $user->email,
        'phone_number' => $user->phone_number,
        'academic_year' => $user->academic_year,
        'university' => $user->university
      ];
      
      $this->view('student/profile', $data);
    }
    
    // Update profile
    public function updateProfile(){
      if($_SERVER['REQUEST_METHOD'] == 'POST'){
        
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone_number = trim($_POST['phone_number'] ?? '');
        $academic_year = trim($_POST['academic_year'] ?? '');
        $university = trim($_POST['university'] ?? '');
        $current_password = trim($_POST['current_password'] ?? '');
        $new_password = trim($_POST['new_password'] ?? '');
        $confirm_password = trim($_POST['confirm_password'] ?? '');
        
        $errors = [];
        
        // Validate email
        if(empty($email)){
          $errors[] = 'Email is required';
        } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
          $errors[] = 'Invalid email format';
        }
        
        // Check if email is taken by another user
        $existingUser = $this->userModel->findUserByEmail($email);
        if($existingUser && $existingUser->id != $_SESSION['user_id']){
          $errors[] = 'Email is already taken by another user';
        }
        
        // Handle password change
        $password_to_save = null;
        if(!empty($current_password) || !empty($new_password)){
          // Verify current password
          $user = $this->userModel->getUserById($_SESSION['user_id']);
          if(!password_verify($current_password, $user->password)){
            $errors[] = 'Current password is incorrect';
          }
          
          if(strlen($new_password) < 6){
            $errors[] = 'New password must be at least 6 characters';
          }
          
          if($new_password !== $confirm_password){
            $errors[] = 'New passwords do not match';
          }
          
          if(empty($errors)){
            $password_to_save = password_hash($new_password, PASSWORD_DEFAULT);
          }
        }
        
        if(empty($errors)){
          // Update user data
          $updateData = [
            'id' => $_SESSION['user_id'],
            'full_name' => $full_name,
            'email' => $email,
            'phone_number' => $phone_number,
            'academic_year' => $academic_year,
            'university' => $university,
            'password' => $password_to_save
          ];
          
          if($this->userModel->updateProfile($updateData)){
            // Update session data
            $_SESSION['user_name'] = $full_name;
            $_SESSION['user_email'] = $email;
            
            flash('profile_success', 'Profile updated successfully!');
            header('Location: ' . URLROOT . '/student/profile');
            exit;
          } else {
            flash('profile_error', 'Something went wrong. Please try again.', 'alert alert-danger');
            header('Location: ' . URLROOT . '/student/profile');
            exit;
          }
        } else {
          // Show errors
          $errorMsg = implode(', ', $errors);
          flash('profile_error', $errorMsg, 'alert alert-danger');
          header('Location: ' . URLROOT . '/student/profile');
          exit;
        }
      } else {
        header('Location: ' . URLROOT . '/student/profile');
      }
    }
  }
?>