<?php

class Member {
  private $name;
  private $email;
  private $memberId;

  public function __construct($name, $email, $memberId) {
    $this -> name = $name;
    $this -> email = $email;
    $this -> memberId = $memberId;
  }

  public function getProfile() {
    return "Name: " . $this -> name . "<br>Email: " . $this -> email . "<br>Member ID: " . $this -> memberId;
  }
}