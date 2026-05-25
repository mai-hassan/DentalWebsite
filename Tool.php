<?php
  class Tool {
    private $db;

    public function __construct(){
      $this->db = new Database;
    }

    // Get all tools
    public function getTools(){
      $this->db->query('SELECT tools.*, users.full_name as student_name, users.academic_year 
                        FROM tools 
                        INNER JOIN users ON tools.user_id = users.id 
                        ORDER BY tools.created_at DESC');

      $results = $this->db->resultSet();
      return $results;
    }

    // Get tools by user
    public function getToolsByUser($user_id){
      $this->db->query('SELECT * FROM tools WHERE user_id = :user_id ORDER BY created_at DESC');
      $this->db->bind(':user_id', $user_id);
      return $this->db->resultSet();
    }

    // Add tool
    public function addTool($data){
      $this->db->query('INSERT INTO tools (user_id, name, category, price, type, image_path) 
                        VALUES(:user_id, :name, :category, :price, :type, :image_path)');
      
      $this->db->bind(':user_id', $data['user_id']);
      $this->db->bind(':name', $data['name']);
      $this->db->bind(':category', $data['category']);
      $this->db->bind(':price', $data['price']);
      $this->db->bind(':type', $data['type']);
      $this->db->bind(':image_path', $data['image_path']);

      return $this->db->execute();
    }
    
    // Delete tool
    public function deleteTool($id, $user_id){
      $this->db->query('DELETE FROM tools WHERE id = :id AND user_id = :user_id');
      $this->db->bind(':id', $id);
      $this->db->bind(':user_id', $user_id);
      return $this->db->execute();
    }
  }
?>