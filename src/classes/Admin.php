<?php

declare(strict_types=1);

class Admin extends User {

    public function isAdmin(): bool {
    return true;
    }

    public function getHomePage(): string {
    return '/index.php';
    }

}