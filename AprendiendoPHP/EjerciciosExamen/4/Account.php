<?php

class Account{

    public string $username, $email, $password;
    public bool $active;

    public function __construct(string $username, string $email, bool $active, string $password){
        $this->username = $username;
        $this->email = $email;
        $this->active = $active;
        $this->password = $password;
    }


    public function activate(){
        if (!$this->active) {
            $this->active = true;
        }
    }

    public function verifyPassword($input) {
        //return password_verify($input, $this->password);
        return ($input === $this->password);
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }




}