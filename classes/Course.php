<?php
class Course {
    private $conn;
    private $table_name = "courses";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT courses.*, users.name as instructor_name 
                  FROM " . $this->table_name . " 
                  JOIN users ON courses.instructor_id = users.id 
                  ORDER BY created_at DESC";
        $result = $this->conn->query($query);
        return $result;
    }

    public function getByInstructorID($instructor_id) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE instructor_id = ? 
                  ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $instructor_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function countByInstructor($instructor_id) {
        $result = $this->getByInstructorID($instructor_id);
        return $result->num_rows;
    }

    public function create($instructor_id, $title, $desc, $price, $image) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (instructor_id, title, description, price, image) 
                  VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);
          $stmt->bind_param("issds", $instructor_id, $title, $desc, $price, $image);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function isEnrolled($user_id, $course_id) {
        $query = "SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $user_id, $course_id);
        $stmt->execute();
        if($stmt->get_result()->num_rows > 0) {
            return true;
        }
        return false;
    }

    public function enroll($user_id, $course_id) {
            if($this->isEnrolled($user_id, $course_id)) {
            return false; 
        }

        $query = "INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $user_id, $course_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getEnrolledCourses($user_id) {
        $query = "SELECT courses.*, users.name as instructor_name 
                  FROM courses 
                  JOIN enrollments ON courses.id = enrollments.course_id 
                  JOIN users ON courses.instructor_id = users.id
                  WHERE enrollments.user_id = ?
                  ORDER BY enrollments.enroll_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $title, $description, $price, $image) {
        if(empty($image)) {
            $query = "UPDATE " . $this->table_name . " 
                      SET title=?, description=?, price=? 
                      WHERE id=?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("ssdi", $title, $description, $price, $id);
        } else {
            $query = "UPDATE " . $this->table_name . " 
                      SET title=?, description=?, price=?, image=? 
                      WHERE id=?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("ssdsi", $title, $description, $price, $image, $id);
        }

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function countStudents($instructor_id) {
        $query = "SELECT COUNT(DISTINCT enrollments.user_id) as total 
                  FROM enrollments 
                  JOIN courses ON enrollments.course_id = courses.id 
                  WHERE courses.instructor_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $instructor_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row['total'];
    }

    public function countEarnings($instructor_id) {
        $query = "SELECT SUM(courses.price) as total 
                  FROM enrollments 
                  JOIN courses ON enrollments.course_id = courses.id 
                  WHERE courses.instructor_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $instructor_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row['total'] ?? 0; 
    }

    public function getMyStudents($instructor_id) {
        $query = "SELECT users.name as student_name, users.email, courses.title as course_title, enrollments.enroll_date
                  FROM enrollments
                  JOIN users ON enrollments.user_id = users.id
                  JOIN courses ON enrollments.course_id = courses.id
                  WHERE courses.instructor_id = ?
                  ORDER BY enrollments.enroll_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $instructor_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function search($keyword) {
        $keyword = "%{$keyword}%"; 
        $query = "SELECT courses.*, users.name as instructor_name 
                  FROM " . $this->table_name . " 
                  JOIN users ON courses.instructor_id = users.id 
                  WHERE title LIKE ? OR description LIKE ?
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $keyword, $keyword);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>