<?php

// //There are three access modifiers

// //public - the property or method can be accessed from everywhere. This is default

// //protected - the property or method can be accessed within the 
// //class and by classes derived from that class

// //private - the property or method can ONLY be accessed within the class


// class Fruits
// {
//     public $name;
//     protected $color;
//     private $weight;

//     function set_name($n)
//     {
//         $this->name = $n;
//     }

//     protected function set_color($c)
//     {
//         $this->color = $c;
//     }

//     private function set_weight($w)
//     {
//         $this->weight = $w;
//     }
// }


// $object = new Fruits();

// $object->set_name('Mango');
// echo $object->name;  //accessed
// $object->set_color('Yellow'); 
// echo $object->color;          //not allowed prot
// $object->set_weight(300);
// echo $object->weight;         //not allowed priv
?>








<?php

// class Vehicle {
//     protected $brand;

//     function __construct($brand) {
//         $this->brand = $brand;
//     }

//     protected function showBrand() {
//         return "Brand: " . $this->brand;
//     }
// }

// class Car extends Vehicle {
//     public $model;

//     function __construct($brand, $model) {
//         parent::__construct($brand);
//         $this->model = $model;
//     }

//     public function getCarInfo() {
//         return $this->showBrand() . " | Model: " . $this->model;
//     }
// }

// $myCar = new Car("Toyota", "Corolla");
// echo $myCar->getCarInfo();

// echo $myCar->brand;  // error protected property ko directly object se access nahi kar sakte
?>