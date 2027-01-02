<?php

// class Category{
// public $id;
// public $name;
// public $description;

// public function __construct($id,$name,$description){
//     $this->id = $id;
//     $this->name = $name;
//     $this->description = $description;
// }
// }



class Category{
private $id;
private $name;
private $description;

public function __construct(int $id, string $name, ?string $description){
    $this->id = $id;
    $this->name = $name;
    $this->description = $description;
}
public function getID():int {
    return $this->id;
}
public function getName():string{
    return $this->name;
}
public function getDescription():string{
    return $this->description;
}
}






