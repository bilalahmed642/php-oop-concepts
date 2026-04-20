<?php

// // interface is a pure blueprint 
// // all methods abstract by default (no body allowed)
// // only constant allowed , normal variable not allowed 
// // direct object instantiation not allowed
// // all inherit methods must be public




// //basic syntax of interfaces 
// interface InterfaceName {
//   public function someMethod1();
//   public function someMethod2($name, $color);
//   public function someMethod3() : string;
// }
?>





<?php
// interface Animal {
//   public function makeSound();
// }

// class Cat implements Animal {
//   public function makeSound() {
//     echo "Meow";
//   }
// }

// $animal = new Cat();
// $animal->makeSound();
?>




<?php

//Multiple Classes Implement Same Interface
// Interface definition
interface Animal {
  public function makeSound();
}

// Class definitions
class Cat implements Animal {
  public function makeSound() {
    echo " Meow ";
  }
}

class Dog implements Animal {
  public function makeSound() {
    echo " Bark ";
  }
}

class Mouse implements Animal {
  public function makeSound() {
    echo " Squeak ";
  }
}

// Create a list of animals
$cat = new Cat();
$dog = new Dog();
$mouse = new Mouse();

$animals = array($cat, $dog, $mouse);

// Tell the animals to make a sound
foreach($animals as $animal) {
  $animal->makeSound();
}
?>