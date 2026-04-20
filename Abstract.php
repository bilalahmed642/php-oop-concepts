<?php
// //Basic Abstract Class Syntax
// // partial blue print
// // no direct instantiation
// //must be implemented in child class


// abstract class ParentClass {
//   abstract public function someMethod1();
//   abstract public function someMethod2($name, $color);
//   abstract public function someMethod3() : string;
// }
?>









<?php

// // Abstract Class with Child Classes

// abstract class Car {
//   public $name;
//   public function __construct($name) {
//     $this->name = $name;
//   }
//   abstract public function intro() : string;
// }

// class Audi extends Car {
//   public function intro() : string {
//     return "Choose German quality I'm an $this->name";
//   }
// }

// class Volvo extends Car {
//   public function intro() : string {
//     return "Proud to be Swedish I'm a $this->name";
//   }
// }

// class Citroen extends Car {
//   public function intro() : string {
//     return "French extravagance! I'm a $this->name";
//   }
// }

// // Create objects from the child classes
// $a = new Audi("Audi");
// echo $a->intro();
// echo "<br>";

// $v = new Volvo("Volvo");
// echo $v->intro();
// echo "<br>";

// $c = new Citroen("Citroen");
// echo $c->intro();
?>









<?php

// //abstract Methods with Logic

// abstract class ParentClass {
//   abstract protected function prefixName($name);
// }

// class ChildClass extends ParentClass {
//   public function prefixName($name) {
//     if ($name == "John Doe") {
//       $prefix = "Mr.";
//     } elseif ($name == "Jane Doe") {
//       $prefix = "Mrs.";
//     } else {
//       $prefix = "";
//     }
//     return "{$prefix} {$name}";
//   }
// }

// $class = new ChildClass;
// echo $class->prefixName("John Doe");
// echo "<br>";
// echo $class->prefixName("Jane Doe");
?>







<?php

//Optional Arguments in Child Methods

abstract class ParentClass {

  abstract protected function prefixName($name);
}

class ChildClass extends ParentClass {
  // The child class may define optional arguments that are not in the parent's abstract method
  public function prefixName($name, $separator = ".", $greet = "Dear") {
    if ($name == "John Doe") {
      $prefix = "Mr";
    } elseif ($name == "Jane Doe") {
      $prefix = "Mrs";
    } else {
      $prefix = "";
    }
    return "{$greet} {$prefix}{$separator} {$name}";
  }
}

$class = new ChildClass;
echo $class->prefixName("John Doe");
echo "<br>";
echo $class->prefixName("Jane Doe");
?>