<?php

class QuotationItem {

    use Model;

    protected $table = 'quotation_items';

    protected $allowedColumns = [
        'prescription_id',
        'drug',
        'unit_price',
        'quantity'
    ];

    public $errors = [];

    public function validate($data) {
        $this->errors = [];

        if(empty($data['prescription_id'])) {
            $this->errors['prescription_id'] = "Prescription ID is required";
        }

        if(empty($data['drug'])) {
            $this->errors['drug'] = "Drug name is required";
        }

        if(empty($data['unit_price'])) {
            $this->errors['unit_price'] = "Unit Price is required";
        }

        if(empty($data['quantity'])) {
            $this->errors['quantity'] = "Quantity is required";
        }

        return empty($this->errors);
    }

    public function add($data) {
        return $this->insert($data);
    }

    public function getByPrescription($prescription_id) {
        return $this->where(['prescription_id' => $prescription_id]);
    }

    public function get($id) {
        return $this->first(['id' => $id]);
    }

    public function updateQuotationItem($id, $data) {
        return $this->update($id, $data);
    }

}
