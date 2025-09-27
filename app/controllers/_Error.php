<?php

class _Error {

  use Controller;

  public function index($a = '', $b = '', $c = '') {
    if($a !== '') {
      $this->view($a);
    }else {
      $this->view('404');
    }
  }

}
