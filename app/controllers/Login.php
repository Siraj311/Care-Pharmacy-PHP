<?php

class Login {

  use Controller;

  public function index() {
    $data = [];

    if($_SERVER['REQUEST_METHOD'] == 'POST') {
      $userModel = new User();
      $arr = ['email' => $_POST['email']];

      $row = $userModel->first($arr);

      if($row && password_verify($_POST['password'], $row->password)) {
          $_SESSION['USER'] = $row;
          if($row->is_admin) {
            redirect('pharmacy');
          }else {
            redirect('user');
          }

      } else {
          $data['errors']['email'] = "Wrong email or password";
      }
    }

    $this->view('login', $data);
  }

}
