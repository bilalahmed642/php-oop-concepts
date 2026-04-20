<?php

//constructor in php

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
}

$fruit1 = new fruit("Apple", "Red");
echo $fruit1->get_name();
echo "<br>";
echo $fruit1->get_color();
?>