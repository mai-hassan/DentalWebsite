<?php
  class MarketplaceController extends Controller {
    
    private $toolModel;
    
    public function __construct(){
      // Doesn't require login for viewing, only for posting
      $this->toolModel = $this->model('Tool');
    }

    public function index(){
      // Check for POST to add tool
      if($_SERVER['REQUEST_METHOD'] == 'POST'){
        // Require login for adding tools
        if(!isLoggedIn() || $_SESSION['user_type'] !== 'student'){
            flash('login_required', 'Please login as student to sell tools', 'alert alert-danger');
            header('Location: ' . URLROOT . '/auth/login');
            exit;
        }

        // Sanitize POST data
        $name = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $price = trim($_POST['price'] ?? '');
        
        $errors = [];
        
        if(empty($name)) {
          $errors['name'] = 'Tool name is required';
        }
        if(empty($category)) {
          $errors['category'] = 'Category is required';
        }
        if(empty($price) || $price <= 0) {
          $errors['price'] = 'Valid price is required';
        }
        
        if(empty($errors)) {
          $data = [
            'user_id' => $_SESSION['user_id'],
            'name' => $name,
            'category' => $category,
            'price' => $price,
            'type' => 'sale',
            'image_path' => 'https://loremflickr.com/400/300/dental,tool'
          ];

          if($this->toolModel->addTool($data)){
            flash('tool_added', 'Your tool has been listed in the marketplace.');
            header('Location: ' . URLROOT . '/marketplace');
            exit;
          } else {
            die('Something went wrong with database');
          }
        } else {
          // Show errors
          $tools = $this->toolModel->getTools();
          $data = [
            'title' => 'Marketplace',
            'tools' => $tools,
            'errors' => $errors
          ];
          $this->view('marketplace/index', $data);
        }
      } else {
        // GET request - show all tools
        $tools = $this->toolModel->getTools();

        $data = [
          'title' => 'Marketplace',
          'tools' => $tools
        ];

        $this->view('marketplace/index', $data);
      }
    }
  }
?>