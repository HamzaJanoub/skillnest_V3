<?php 

require_once 'classes/category.php';

$category1 = new Category(1,'devloppement web','Apprendre HTML, CSS et PHP');

$category2 = new Category(2,'design','Apprendre UI et UX');



// echo $category1->name;
// echo '<br>';
// echo $category2->name;


echo $category1->getDescription();











