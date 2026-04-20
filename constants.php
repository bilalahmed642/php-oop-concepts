<?php

// Constants are fixed values that cannot be changed after definition.
//  accessed using :: (scope resolution operator)
// class User {
//     const ROLE = "Member";

//     public function showRole() {
//         echo "User role is: " . self::ROLE;
//     }
// }

// $user = new User();
// $user->showRole(); 

// echo "<br>";

// // Access without object
// echo User::ROLE;

?>




<?php
//example of normal and constant VAR


// class Test {
//     public $property = "I can change";
//     const CONST_VALUE = "I cannot change";
// }

// $obj = new Test();
// $obj->property = "Changed!";
// $obj->CONST_VALUE = "Error";

// echo $obj->property;     // Changed!
// echo "<br>";
// echo Test::CONST_VALUE;  // I cannot change
?>




<?php
// class ParentClass {
//     const MESSAGE = "Hello from Parent";
// }

// class ChildClass extends ParentClass {
//     public function showMessage() {
//         echo self::MESSAGE;
//     }
// }

// $child = new ChildClass();
// $child->showMessage();
?>





<?php

//Overriding Constants

// class ParentClass {
//     const ROLE = "Parent Role";
// }

// class ChildClass extends ParentClass {
//     const ROLE = "Child Role";   // override
// }

// echo ParentClass::ROLE; // Parent Role
// echo "<br>";
// echo ChildClass::ROLE;  // Child Role
?>




<?php

// //Using Constants in Logic
// class Status {
//     const ACTIVE = 1;
//     const INACTIVE = 0;
//     const PENDING = 2;
// }

// function checkStatus($status) {
//     switch ($status) {
//         case Status::ACTIVE:
//             echo "User is Active";
//             break;
//         case Status::INACTIVE:
//             echo "User is Inactive";
//             break;
//         case Status::PENDING:
//             echo "User is Pending";
//             break;
//     }
// }

// checkStatus(Status::ACTIVE); // User is Active
// checkStatus(Status::INACTIVE); // User is Inactive
// checkStatus(Status::PENDING); // User is Pending

?>
