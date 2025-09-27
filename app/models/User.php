<?php

/**
 * User class
 */
class User {

  use Model;

  protected $table = 'users';
  protected $allowedColumns = [
    'name',
    'contact',
    'address',
    'email',
    'password'
  ];
  
  public function validate($data) {

    $this->errors = [];

    if(empty($data['name'])) {
      $this->errors['name'] = "Username is required";
    }

    if(empty($data['contact'])) {
      $this->errors['contact'] = "Contact is required";
    }

    if(empty($data['address'])) {
      $this->errors['address'] = "Address is required";
    }

    if(empty($data['email'])) {
      $this->errors['email'] = "Email is required";
    }else if(!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
      $this->errors['email'] = "Email is not valid";
    }

    if(empty($data['password'])) {
      $this->errors['password'] = "Password is required";
    }

    if(empty($this->errors)) {
      return true;
    }

    return false;
  }

}