<?php 

require_once __DIR__ . '/studentManager.php';



$student_manager = new \StudentManager();

echo "welcome to student manager" . "\n";
while(true) {
    echo "1. Add Student" . "\n";
    echo "2. Remove Student" . "\n";
    echo "3. Update Student Grade" . "\n";
    echo "4. Display Students" . "\n";
    echo "5. Exit" . "\n";
    echo "Choose an option: " . "\n";

    $choice = fgets(STDIN);

    switch($choice) {
        case 1:
            echo "Enter Student Name : ";
            $name = fgets(STDIN);
            echo "Enter Student Grade : ";
            $grade = fgets(STDIN);
            
            $student_manager->add_student($name, $grade);
            break;

        case 2:
            echo "Enter Student Name To Remove : ";
            $name = fgets(STDIN);
            $student_manager->remove_student($name);
            break;
        case 3:
            echo "Enter Student Name To Update : ";
            $name = fgets(STDIN);
            echo "Enter Student Grade To Update : ";
            $grade = fgets(STDIN);
            
            $student_manager->update_grade($name, $grade);
            break;
        case 4:
            $student_manager->display_students();
            break;
        case 5:
            echo "Exiting...";
            exit;
    }
}
?>