<?php
  class ClinicalCase {
    private $db;

    public function __construct(){
      $this->db = new Database;
    }

    // Get all open cases
    public function getCases(){
      // Changed 'users.name' to 'users.full_name' because the column is 'full_name'
      $this->db->query('SELECT clinical_cases.*, users.full_name as patient_name 
                        FROM clinical_cases 
                        INNER JOIN users ON clinical_cases.patient_id = users.id 
                        WHERE clinical_cases.status = "open" 
                        ORDER BY clinical_cases.created_at DESC');

      $results = $this->db->resultSet();
      return $results;
    }

    // Add a case with optional image
public function addCase($data){
  $this->db->query('INSERT INTO clinical_cases (patient_id, specialty, description, location, image_path) 
                    VALUES(:patient_id, :specialty, :description, :location, :image_path)');
  
  $this->db->bind(':patient_id', $data['patient_id']);
  $this->db->bind(':specialty', $data['specialty']);
  $this->db->bind(':description', $data['description']);
  $this->db->bind(':location', $data['location']);
  $this->db->bind(':image_path', $data['image_path'] ?? null);

  return $this->db->execute();
}

    // Get Case by ID
    public function getCaseById($id){
      $this->db->query('SELECT * FROM clinical_cases WHERE id = :id');
      $this->db->bind(':id', $id);

      $row = $this->db->single();

      return $row;
    }

    // Assign Case to Student
    public function assignCase($case_id, $student_id){
      $this->db->query('UPDATE clinical_cases SET student_id = :student_id, status = "assigned" WHERE id = :id');
      $this->db->bind(':id', $case_id);
      $this->db->bind(':student_id', $student_id);

      if($this->db->execute()){
        return true;
      } else {
        return false;
      }
    }
  }
?>