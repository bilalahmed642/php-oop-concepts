<?php

// //Static methods can be called directly - 
// // without creating an instance of the class first.
// //Static methods are declared with the static keyword

// class ClassName {
//   public static function staticMethod() {
//     echo "Hello World!";
//   }
// }

// ClassName::staticMethod();
?>




<?php

// //call in a same class using self::
// class greeting {
//   public static function welcome() {
//     echo "Hello World!";
//   }

//   public function __construct() {
//     self::welcome();
//   }
// }

// new greeting();  //Anonymous Object Creation
?>



<?php
// class A {
//   public static function welcome() {
//     echo "Hello World!";
//   }
// }

// class B {
//   public function message() {
//     A::welcome();
//   }
// }

// $obj = new B();
// echo $obj->message();
?>




<?php
// class domain {
//   protected static function getWebsiteName() {
//     return "W3Schools.com";
//   }
// }

// class domainW3 extends domain {
//   public $websiteName;
//   public function __construct() {
//     $this->websiteName = parent::getWebsiteName();
//   }
// }

// $domainW3 = new domainW3;
// echo $domainW3 -> websiteName;
?>




<?php

// // self::Compile-time binding (early binding).
// //override method ignore in child class 

// //static::Runtime binding (Late Static Binding).
// //if override then updated method call in child class

// class Base {
//     public static function who() {
//         echo __CLASS__;  //Special constant → return the current name of class 
//     }
//     public static function test() {
//         static::who(); // late static binding
//     }
// }

// class Child extends Base {
//     public static function who() {
//         echo __CLASS__;
//     }
// }

// Child::test(); // Output: Child

?>









<?php

// class Base {
//     public static function who() {
//         echo __CLASS__;  //Special constant → return the current name of class 
//     }
//     public static function test() {
//         self::who(); // late static binding
//     }
// }

// class Child extends Base {
//     public static function who() {
//         echo __CLASS__;
//     }
// }

// Child::test();    // Output: Base

?>


