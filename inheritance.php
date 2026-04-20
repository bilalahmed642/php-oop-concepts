<?php
//Inheritance in OOP = When a class derives from another class.
//The child class will inherit all the public and protected properties and methods from the parent class. 
//In addition, it can have its own properties and methods.
//An inherited class is defined by using the extends keyword.

// class Fruit
// {
//     public $name;
//     public $color;
//     public function __construct($name, $color)
//     {
//         $this->name = $name;
//         $this->color = $color;
//     }
//     public function intro()
//     {
//         echo "The fruit is {$this->name} and the color is {$this->color}.";
//     }
// }

// class Strawberry extends Fruit
// {
//     public function message()
//     {
//         echo "Am I a fruit or a berry? ";
//     }
// }
// $strawberry = new Strawberry("Strawberry", "red");
// $strawberry->message();
// $strawberry->intro();









// // Basic Inheritance

// class Fruit
// {
//     public $name;
//     public $color;
//     public function __construct($name, $color)
//     {
//         $this->name = $name;
//         $this->color = $color;
//     }
//     protected function intro()
//     {
//         echo "The fruit is {$this->name} and the color is {$this->color}.";
//     }
// }

// class Strawberry extends Fruit
// {
//     public function message()
//     {
//         echo "Am I a fruit or a berry? ";
//         $this->intro(); // OK. intro() is called from within the child class
//     }
// }

// // Try to call all three methods from outside class
// $strawberry = new Strawberry("Strawberry", "red");
// $strawberry->message();
// $strawberry->intro(); // ERROR. intro() is protected








// //PHP - Method Overriding Inherited Methods
// // Child class can override parent methods to change behavior

// class Fruit
// {
//   public $name;
//   public $color;
//   public function __construct($name, $color)
//   {
//     $this->name = $name;
//     $this->color = $color;
//   }
//   public function intro()
//   {
//     echo "The fruit is {$this->name} and the color is {$this->color}.";
//   }
// }

// class Strawberry extends Fruit
// {
//   public $weight;
//   public function __construct($name, $color, $weight)
//   {
//     $this->name = $name;
//     $this->color = $color;
//     $this->weight = $weight;
//   }
//   public function intro()
//   {
//     // Fruit :: intro(); // calling parent method
//     echo "The fruit is {$this->name}, the color is {$this->color}, and the weight is {$this->weight} gram.";
//   }
// }

// $strawberry = new Strawberry("Strawberry", "red", 50);
// $strawberry->intro();












// // // The final keyword
// // //The final keyword can be used to prevent 
// // //class inheritance and prevent method overriding.

// class Fruit
// {
//   final public function intro()
//   {
//     echo "This cannot be overridden\n";
//   }
// }

// class Strawberry extends Fruit
// {
//   public function intro()
//   { // ERROR
//     echo "Trying to override\n";
//   }
// }





// final class Fruit
// {
//   public function intro()
//   {
//     echo "This cannot be overridden\n";
//   }
// }

// class Strawberry extends Fruit  //fatal error 
// {
//   public function intro()
//   {
//     echo "Trying to override\n";
//   }
// }
?>