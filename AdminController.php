<?php
  class AdminController extends Controller {
    
    public function __construct(){
      if(!isLoggedIn() || $_SESSION['user_type'] !== 'admin'){
        header('Location: ' . URLROOT . '/auth/login');
        exit;
      }
    }

    public function index(){
      $data = [
        'title' => 'Admin Dashboard'
      ];
      $this->view('admin/index', $data);
    }
  }
?>