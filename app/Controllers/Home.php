<?php
namespace App\Controllers;
use \Mpdf\Mpdf;

class Home extends BaseController{

    public function __construct(){
        $this->TransactionModel = new \App\Models\TransactionModel;
    }

	public function index(){
		return view('web/report');
	}

	public function ac_opening_slip($transactionID){
		header('Content-type: application/pdf');
		$data['transactionDetails'] = $this->TransactionModel->find($transactionID);
		$viewData = view('web/table', $data);

		$mpdf = new Mpdf();
		$mpdf->WriteHTML($viewData);
		// $mpdf->Output();
		$mpdf->Output('ac-opening-reciept.pdf', 'D');
	}
}
