<?php

class Prescription {

  use Model;

  protected $table = 'prescriptions';

  protected $allowedColumns = [
      'user_id',
      'images',
      'note',
      'status',
      'delivery_address',
      'delivery_time',
  ];

  public $errors = [];

  public function validate($data) {
    $this->errors = [];

    if(empty($data['user_id'])) {
        $this->errors['user_id'] = "User ID is required";
    }

    if(empty($data['images']) || !is_array($data['images']) || count($data['images']) < 1) {
        $this->errors['images'] = "At least 1 image is required";
    } else if(count($data['images']) > 5) {
        $this->errors['images'] = "Maximum 5 images allowed";
    }

    if(empty($data['delivery_address'])) {
        $this->errors['delivery_address'] = "Delivery address is required";
    }

    if(empty($data['delivery_time'])) {
        $this->errors['delivery_time'] = "Delivery time is required";
    }

    return empty($this->errors);
  }

  public function add($data) {
    if(isset($data['images']) && is_array($data['images'])) {
        $data['images'] = json_encode($data['images']);
    }

    return $this->insert($data);
  }

  public function getUserPrescriptions($user_id) {
    return $this->where(['user_id' => $user_id]);
  }

  public function get($id) {
    return $this->first(['id' => $id]);
  }

  public function updatePrescription($id, $data) {
    if(isset($data['images']) && is_array($data['images'])) {
        $data['images'] = json_encode($data['images']);
    }

    return $this->update($id, $data);
  }

}
