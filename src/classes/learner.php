<?php

declare(strict_types=1);

class Learner extends User {

    public function getHomePage(): string {
    return '/course.php';
    }

}