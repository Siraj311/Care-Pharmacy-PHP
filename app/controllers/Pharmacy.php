<?php

class Pharmacy {

  use Controller;

  private function verifyPharmacy() {
    
    if(empty($_SESSION['USER']) || !$_SESSION['USER']->is_admin) {
      redirect('_error/401');
    }
  }

  public function index() {
    $this->verifyPharmacy();

    $data = [];
    $prescriptionModel = new Prescription();

    $prescriptions = $prescriptionModel->findAll();

    foreach($prescriptions as $key => $presc) {
        $prescriptions[$key]->images = json_decode($presc->images, true);
    }

    $data['prescriptions'] = $prescriptions;

    $this->view('pharmacy', $data);
  }

  public function addQuotation($prescription_id = '') {
    $this->verifyPharmacy();

    $prescription = (new Prescription())->get($prescription_id);
    if (!$prescription) {
        redirect('error/404');
    }

    $images = json_decode($prescription->images, true);
    $quotations = (new QuotationItem())->getByPrescription($prescription_id);

    $data = [];
    $data['images'] = $images;
    $data['quotations'] = $quotations;
    $data['errors'] = [];
    $data['prescription_id'] = $prescription_id;
    $_POST['prescription_id'] = $prescription_id;

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quotation_item_add'])) {
        unset($_POST['quotation_item_add']);
        $_POST['prescription_id'] = $prescription_id;

        $quotationItem = new QuotationItem();

        if ($quotationItem->validate($_POST)) {
            $quotationItem->add($_POST);
            redirect("pharmacy/addQuotation/".$prescription_id);
        } else {
            $data['errors'] = $quotationItem->errors;
        }
    }

    $this->view('addQuotation', $data);
}

}
