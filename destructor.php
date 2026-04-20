<?php

//destructor in php

class fruit
{
    public $name;
    public $color;

    function __construct($name, $color)
    {
        $this->name = $name;
        $this->color = $color;
    }

    function get_name()
    {
        return $this->name;
    }

    function get_color()
    {
        return $this->color;
    }

    function __destruct(){
        echo "the fruit " . $this->name . " is " . $this->color;
    }
}

$fruit1 = new fruit("Apple", "Red");
?>