<?php
class Student {
    public $name;
    public $email;
    private $password;

    public function setPassword($albert)
    {
        $this->password= md5($albert);
    }
    }

    $user = new Student();
    $user->name = 'Ivan';
    $user->email = 'ashdka@gmail.com';
    $user->setPassword('11111111');
    print_r($user);

?>