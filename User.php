<?php
class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // ─── REGISTER ──────────────────────────────────────────────
    public function register($data) {
        $this->db->query('INSERT INTO users 
            (full_name, email, password, user_type, university, academic_year, phone_number) 
            VALUES 
            (:full_name, :email, :password, :user_type, :university, :academic_year, :phone_number)');

        $this->db->bind(':full_name',     $data['full_name']);
        $this->db->bind(':email',         $data['email']);
        $this->db->bind(':password',      $data['password']); // already hashed in controller
        $this->db->bind(':user_type',     $data['user_type']);
        $this->db->bind(':university',    $data['university']    ?? null);
        $this->db->bind(':academic_year', $data['academic_year'] ?? null);
        $this->db->bind(':phone_number',  $data['phone_number']  ?? null);

        return $this->db->execute();
    }

    // ─── CHECK EMAIL EXISTS ────────────────────────────────────
    public function findUserByEmail($email) {
        $this->db->query('SELECT id FROM users WHERE email = :email');
        $this->db->bind(':email', $email);
        $this->db->single();
        return $this->db->rowCount() > 0;
    }

    // ─── LOGIN ─────────────────────────────────────────────────
    public function login($email, $password) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);
        $row = $this->db->single();

        if ($row) {
            if (password_verify($password, $row->password)) {
                return $row;
            }
        }
        return false;
    }

    // ─── GET BY ID ─────────────────────────────────────────────
    public function getUserById($id) {
        $this->db->query('SELECT * FROM users WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
    // Update user profile
public function updateProfile($data){
  if(!empty($data['password'])){
    // Update with password change
    $this->db->query('UPDATE users SET 
                      full_name = :full_name, 
                      email = :email, 
                      phone_number = :phone_number, 
                      academic_year = :academic_year, 
                      university = :university,
                      password = :password 
                      WHERE id = :id');
    $this->db->bind(':password', $data['password']);
  } else {
    // Update without password change
    $this->db->query('UPDATE users SET 
                      full_name = :full_name, 
                      email = :email, 
                      phone_number = :phone_number, 
                      academic_year = :academic_year, 
                      university = :university 
                      WHERE id = :id');
  }
  
  $this->db->bind(':full_name', $data['full_name']);
  $this->db->bind(':email', $data['email']);
  $this->db->bind(':phone_number', $data['phone_number']);
  $this->db->bind(':academic_year', $data['academic_year']);
  $this->db->bind(':university', $data['university']);
  $this->db->bind(':id', $data['id']);

  return $this->db->execute();
}
}