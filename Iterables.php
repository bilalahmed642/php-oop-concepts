<?php

// //Iterable as Function Argument
// function printIterable(iterable $myIterable) {
//   foreach($myIterable as $item) {
//     echo $item;
//   }
// }

// $arr = ["a", "b", "c"];
// printIterable($arr);
?>




<?php

// // Iterable as Return Type
// function getIterable():iterable {
//   return ["a", "b", "c"];
// }

// $myIterable = getIterable();
// foreach($myIterable as $item) {
//   echo $item;
// }
?>







<?php
// // Create an Iterator
// class MyIterator implements Iterator {
//   private $items = [];
//   private $pointer = 0;

//   public function __construct($items) {
//     $this->items = array_values($items);
//   }

//   // Current pointer position element value return
//   public function current() {
//     return $this->items[$this->pointer];
//   }

//   // Current element key return
//   public function key() {
//     return $this->pointer;
//   }

//   // Move pointer one step to the next element
//   public function next() {
//     $this->pointer++;
//   }

// // reset pointer to 0  (first element)
//   public function rewind() {
//     $this->pointer = 0;
//   }

// // pointer is on valid element (eg inside/outside array)  TRUE/FALSE
//   public function valid() {
//     return $this->pointer < count($this->items);
//   }
// }

// // A function that uses iterables accept only iterable type
// function printIterable(iterable $myIterable) {
//   foreach($myIterable as $item) {
//     echo $item;
//   }
// }

// $iterator = new MyIterator(["a", "b", "c"]);
// printIterable($iterator);
?>