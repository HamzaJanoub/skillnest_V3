<?php
declare(strict_types=1);

require_once 'classes/category.php';
require_once 'classes/course.php';
require_once 'classes/user.php';
require_once 'classes/learner.php';
require_once 'classes/Admin.php';


$category1 = new Category(1, 'devloppement web', 'Apprendre HTML, CSS et PHP');

$category2 = new Category(2, 'design', 'Apprendre UI et UX');

$cours = new Course(1, "PHP", "Apprendre PHP", "Hamza", "debutant", "fr", 20, 0, 4.5, 10, "publie", "2027-01-01", 1);
// ==========================================================================================
echo "<h2>Test Category</h2>";

echo $category1->getID() . "<br>";
echo $category1->getName() . "<br>";
echo $category1->getDescription() . "<br>";

echo $category2->getName() . "<br>";
// ==============================================================================
echo "<h2>Test Course</h2>";

echo $cours->getId() . "<br>";
echo $cours->getTitle() . "<br>";
echo $cours->getPrix() . " DH<br>";
echo $cours->getDuree() . " heures<br>";
echo $cours->getPrixAffiche() . "<br>";

if ($cours->estGratuit()) {
    echo "Le cours est gratuit";
} else {
    echo "Le cours est payant";
}


// ===============================================================================
echo "<h2>Test User</h2>";

$hash = password_hash('secret', PASSWORD_DEFAULT);

$user = new User(
    1,
    'Hamza',
    'hamza@example.com',
    $hash
);

echo $user->getId() . "<br>";
echo $user->getName() . "<br>";
echo $user->getEmail() . "<br>";

var_dump($user->checkPassword('secret'));

echo "<br>";

var_dump($user->checkPassword('wrong'));
// =========================================================================

echo "<h2>Test Inheritance</h2>";

$hash = password_hash('secret', PASSWORD_DEFAULT);

$learner = new Learner(2, 'Hamza', 'learner@example.com', $hash);
$admin = new Admin(1, 'Admin', 'admin@example.com', $hash);

echo $learner->getName() . "<br>";
echo $learner->getHomePage() . "<br>";
var_dump($learner->isAdmin());

echo "<hr>";

echo $admin->getName() . "<br>";
echo $admin->getHomePage() . "<br>";
var_dump($admin->isAdmin());

// =============================================

echo "<h2>Test Errors</h2>";

try {
    echo $category1->name;
} catch (Error $e) {
    echo $e->getMessage() . "<br>";
}

try {
  x  $category3 = new Category('3', 'Design', null);
} catch (TypeError $e) {
    echo $e->getMessage() . "<br>";
}








