<?php

declare(strict_types=1);

class user {

private int $id;
private string $name;
private string $email;
private string $password_hash;
 
public function __construct(int $id,string $name,string $email,string $password_hash) {
    $this->id = $id;
    $this->name = $name;
    $this->email = $email;
    $this->password_hash = $password_hash;
}

public function getId(): int {
    return $this->id;
}

public function getName(): string {
    return $this->name;
}

public function getEmail(): string {
    return $this->email;
}

public function checkPassword(string $password): bool {
    return password_verify($password, $this->password_hash);
}

public function isAdmin(): bool {
    return false;
}

public function getHomePage(): string {
    return '/index.php';
}

}

















































?>