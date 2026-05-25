<?php
  class HomeController extends Controller {
    
    public function __construct(){
     
    }
    
    public function index(){
      $data = [
        'title' => 'Asnangi | Dental Excellence Bridge',
      ];
     
      $this->view('home/index', $data);
    }

    public function about() {
      $data = [
        'title' => 'About Us - Asnangi'
      ];
      $this->view('home/about', $data);  // Uncommented this line
    }
  }
?>