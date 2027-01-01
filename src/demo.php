<?php 

require_once 'classes/category.php';

$category1 = new Category(1,'devloppement web','Apprendre HTML, CSS et PHP');

$category2 = new Category(2,'design','Apprendre UI et UX');

$cours = new Courses(1,"PHP","Apprendre PHP","Hamza","debutant","fr",20,0, 4.5,10,"publie","2027-01-01",1);
// $cours1 = new Courses()



// echo $category1->name;
// echo '<br>';
// echo $category2->name;


echo $category1->getDescription();

var_dump($cours->estGratuit());

echo "<br>";

echo $cours->getPrixAffiche();








