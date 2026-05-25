<?php
  class PatientController extends Controller {
    
    private $caseModel;
    
    public function __construct(){
      if(!isLoggedIn()){
        header('Location: ' . URLROOT . '/auth/login');
        exit;
      }
      
      if($_SESSION['user_type'] !== 'patient'){
        header('Location: ' . URLROOT . '/student');
        exit;
      }
      
      $this->caseModel = $this->model('ClinicalCase');
    }

    public function index(){
      if($_SERVER['REQUEST_METHOD'] == 'POST'){
        
        $specialty = trim($_POST['specialty'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $location = trim($_POST['location'] ?? '');
        
        $errors = [];
        
        if(empty($specialty)) {
          $errors[] = 'Treatment type is required';
        }
        if(empty($description)) {
          $errors[] = 'Description is required';
        }
        if(empty($location)) {
          $errors[] = 'Location is required';
        }
        
        // Handle file upload
        $image_path = null;
        if(isset($_FILES['xray_image']) && $_FILES['xray_image']['error'] == 0) {
          $allowed = ['jpg', 'jpeg', 'png', 'gif'];
          $filename = $_FILES['xray_image']['name'];
          $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
          
          if(in_array($ext, $allowed)) {
            $upload_dir = APPROOT . '/../public/uploads/';
            if(!file_exists($upload_dir)) {
              mkdir($upload_dir, 0777, true);
            }
            
            $new_filename = time() . '_' . preg_replace('/[^a-zA-Z0-9.]/', '_', $filename);
            $destination = $upload_dir . $new_filename;
            
            if(move_uploaded_file($_FILES['xray_image']['tmp_name'], $destination)) {
              $image_path = URLROOT . '/uploads/' . $new_filename;
            }
          }
        }
        
        if(empty($errors)) {
          $data = [
            'patient_id' => $_SESSION['user_id'],
            'specialty' => $specialty,
            'description' => $description,
            'location' => $location,
            'image_path' => $image_path
          ];

          if($this->caseModel->addCase($data)){
            $_SESSION['case_added'] = true;
            header('Location: ' . URLROOT . '/patient/success');
            exit;
          } else {
            $errors[] = 'Database error. Please try again.';
            $data = [
              'title' => 'Patient Dashboard',
              'errors' => $errors
            ];
            $this->view('patient/index', $data);
          }
        } else {
          $data = [
            'title' => 'Patient Dashboard',
            'errors' => $errors
          ];
          $this->view('patient/index', $data);
        }
      } else {
        $data = [
          'title' => 'Patient Dashboard'
        ];
        $this->view('patient/index', $data);
      }
    }
    
    public function success() {
      if(isset($_SESSION['case_added'])) {
        unset($_SESSION['case_added']);
        $data = ['title' => 'Case Added Successfully'];
        $this->view('patient/success', $data);
      } else {
        header('Location: ' . URLROOT . '/patient');
      }
    }
  }
?>