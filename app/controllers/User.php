<?php

class User {

  use Controller;

  private function verifyUser() {
    if(empty($_SESSION['USER'])) {
      redirect('_error/401');
    }
  }

  public function index() {
    $this->verifyUser();

    $data = [];
    $prescriptionModel = new Prescription();

    $user_id = $_SESSION['USER']->id;
    $prescriptions = $prescriptionModel->getUserPrescriptions($user_id);

    foreach($prescriptions as $key => $presc) {
        $prescriptions[$key]->images = json_decode($presc->images, true);
    }

    $data['prescriptions'] = $prescriptions;

    $this->view('user', $data);
  }

  public function prescription($pres_id = '') {
    $this->verifyUser();
  }

  public function addPrescription() {
    $this->verifyUser();

    $data = [];
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
      $prescription = new Prescription();
      $data['user_id'] = $_SESSION['USER']->id;
      $data['note'] = $_POST['note'];
      $data['delivery_address'] = $_POST['delivery_address'];
      $data['delivery_time'] = (int)$_POST['delivery_time'];

      $uploaded_images = [];
      foreach($_FILES['prescription_images']['tmp_name'] as $key => $tmp_name) {
          if(!empty($tmp_name)) {
              $originalName = $_FILES['prescription_images']['name'][$key];
              $uniqueName = uniqid() . "_" . $originalName;
              $destination = "uploads/prescriptions/" . $uniqueName;

              if(move_uploaded_file($tmp_name, $destination)) {
                  $uploaded_images[] = $destination;
              }
          }
      }

      $data['images'] = $uploaded_images;
      if($prescription->validate($data)) {
        $prescription->add($data);
        redirect('user');
      }

      $data['errors'] = $prescription->errors;
    }


    $this->view('addPrescription', $data);
  }

}
