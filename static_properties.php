<?php
// //basic syntax and access static properties
// class ClassName {
//   public static $staticProp = "W3Schools";
// }
// echo ClassName::$staticProp;

?>



<?php
// class pi {
//   public static $value = 3.14159;    // static property 
// }

// // Get static property
// echo pi::$value;     // Access without creating object
?>




<?php
// class pi {
//   public static $value=3.14159;
//   public function staticValue() {
//     return self::$value;
//   }
// }

// $pi = new pi();
// echo $pi->staticValue();
?>




<?php
// class pi {
//   public static $value=3.14159;
// }

// class x extends pi {
//   public function xStatic() {
//     return parent::$value;
//   }
// }

// // Get value of static property directly via child class
// echo x::$value;

// // or get value of static property via xStatic() method
// $x = new x();
// echo $x->xStatic();
?>



<?php

// class Counter {
//     public static $count = 0;

//     public function __construct() {
//         self::$count++;
//     }
// }

// $a = new Counter();
// $b = new Counter();
// $c = new Counter();

// echo Counter::$count;

?>




<?php

// class Math {
//     public static $pi = 3.14159;
//     const E = 2.718;

//     public static function circleArea($r) {
//         return self::$pi * $r * $r;
//     }
// }

// echo Math::circleArea(5); // 78.53975

?>