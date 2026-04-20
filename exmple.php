<?php
class Student {
    public $name;
    private $gpa;
    protected $rollNo;
    function __construct($name, $rollNo, $gpa) {
        $this->name = $name;
        $this->rollNo = $rollNo;
        $this->gpa = $gpa;          
        echo "Student {$this->name} created <br>";
    }

    public function displayInfo() {
        echo "Name: {$this->name}, Roll No: {$this->rollNo} <br>";
    }

    public function showGPA() {
        echo "GPA: {$this->gpa} <br>";
    }
    
    function __destruct() {
        echo "Student {$this->name} removed <br>";
    }
}

$s1 = new Student("Bilal", 101, 2.7);
$s1->displayInfo(); 
$s1->showGPA();

// echo $s1->gpa;    // Error: private
// echo $s1->rollNo; // Error: protected
echo $s1->name;   // Works because it's public
?>
