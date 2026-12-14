<?php

require_once __DIR__ . '/student.php';


class StudentManager {

    private $students = [];

    public function add_student($name, $grade) {
        $this->students[$name] = new \Student($name, $grade);
    }

    public function remove_student($name) {
        if(isset($this->students[$name])) {
            unset($this->students[$name]);
        } else {
            echo "---Student not found-----" . "\n";
        }
    }

    public function update_grade($name, $grade) {
        if (isset($this->students[$name])) {
            $this->students[$name]->setGrade($grade);
        } else {
            echo "---Student not found-----" . "\n";
        }
    }

    public function display_students()
    {
        if (empty($this->students)) {
            echo "no students found. ";
        } else {
            foreach ($this->students as $student) {
                echo "Student : " . $student->getName() . ": " . $student->getGrade() . "\n";
            }
        }
    }
}
?>