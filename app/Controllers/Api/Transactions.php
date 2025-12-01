<?php namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class Transactions extends ResourceController
{
    protected $modelName    = 'App\Models\TransactionModel';
    protected $format       = 'json';
    protected $validation;
    protected $security;

    public function __construct(){
        $this->validation = \Config\Services::validation();
        $this->security = \Config\Services::security();
        $this->userModel = new \App\Models\UserModel;
    }

    public function add($userID){
        if ($this->request->is('post')) {
        	$validationRules = array(
                'customer_name'     => ['label' => 'Full Name', 'rules' => 'required|string'],
                'phone'             => ['label' => 'Phone Number', 'rules' => 'required|numeric|exact_length[10]', 'errors' => ['exact_length'  => 'Enter a Valid 10 Digit Phone Number!']],
                'adhar'     		=> ['label' => 'Aadhaar', 'rules' => 'required|numeric|exact_length[12]', 'errors' => ['exact_length' => 'Enter a Valid 12 Digit Aadhaar Number!']],
                'transaction_mode'  => ['label' => 'Mode of Transaction', 'rules' => 'required|string'],
                'transaction_type'  => ['label' => 'Type of Transaction', 'rules' => 'required|string'],
                'amount'            => ['label' => 'Transaction Amount', 'rules' => 'required|numeric'],
            );
            if($this->validate($validationRules)){
	        	$post = $this->request->getPost();
                $post['userID'] = $userID;
	        	$this->model->save($post);

        		$data = array('message' => 'Transaction Added Successfully!', 'success' => true);
        	}else{
        		$errors = $this->validation->getErrors();
                $data = array('message' => reset($errors), 'success' => false);
        	}
        }else{
            $data = array('message' => 'Wrong Methode!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function edit($transactionID = NULL){
        if ($this->request->is('post')) {
            $validationRules = array(
                'remarks'     => ['label' => 'Remarks', 'rules' => 'string']
            );
            if($this->validate($validationRules)){
                $post = $this->request->getPost();
                $post['ID'] = $transactionID;
                $this->model->save($post);

                $data = array('message' => 'Transaction Updated Successfully!', 'success' => true);
            }else{
                $errors = $this->validation->getErrors();
                $data = array('message' => reset($errors), 'success' => false);
            }
        }else{
            $data = array('message' => 'OK!', 'success' => true);
        }
        $data['details'] = $this->model->find($transactionID);

        return $this->respond($data);
    }

    public function delete_record($transactionID){
        $this->model->delete($transactionID, TRUE);
        $data = array('message' => 'Deleted Successfully!', 'success' => true);
        return $this->respond($data);
    }

    public function view_all($userID, $offset = 0){
        if ($offset == 0) {
            $offset = 0;
        }else{
            $offset = 20 * ($offset - 1);
        }
        $allData = $this->model->where('userID',$userID)->limit(20, $offset)->orderBy('created_at','DESC')->get()->getResult();

        if(!empty($allData)){
            $data = array('data' => $allData, 'success' => true);
        }else{
            $data = array('message' => 'No Results Found!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function newacs($userID, $offset = 0){
        if ($offset == 0) {
            $offset = 0;
        }else{
            $offset = 20 * ($offset - 1);
        }
        $allData = $this->model->where(['userID'=>$userID, 'transaction_mode'=>'NEW A/C'])->whereNotIn('status', ['Informed','Delivered','A/C Generated'])->limit(20, $offset)->orderBy('created_at','DESC')->get()->getResult();

        if(!empty($allData)){
            $data = array('data' => $allData, 'success' => true);
        }else{
            $data = array('message' => 'No Results Found!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function generated_acs($userID, $offset = 0){
        if ($offset == 0) {
            $offset = 0;
        }else{
            $offset = 20 * ($offset - 1);
        }
        $allData = $this->model->where(['userID'=>$userID, 'transaction_mode'=>'NEW A/C'])->whereNotIn('status', ['Informed','Delivered','Processing'])->limit(20, $offset)->orderBy('updated_at','DESC')->get()->getResult();

        if(!empty($allData)){
            $data = array('data' => $allData, 'success' => true);
        }else{
            $data = array('message' => 'No Results Found!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function delivered_acs($userID, $offset = 0){
        if ($offset == 0) {
            $offset = 0;
        }else{
            $offset = 20 * ($offset - 1);
        }
        $allData = $this->model->where(['userID'=>$userID, 'transaction_mode'=>'NEW A/C'])->whereNotIn('status', ['Informed','A/C Generated','Processing'])->limit(20, $offset)->orderBy('created_at','DESC')->get()->getResult();

        if(!empty($allData)){
            $data = array('data' => $allData, 'success' => true);
        }else{
            $data = array('message' => 'No Results Found!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function informed_acs($userID, $offset = 0){
        if ($offset == 0) {
            $offset = 0;
        }else{
            $offset = 20 * ($offset - 1);
        }
        $allData = $this->model->where(['userID'=>$userID, 'transaction_mode'=>'NEW A/C'])->whereNotIn('status', ['A/C Generated','Processing','Delivered'])->limit(20, $offset)->orderBy('created_at','DESC')->get()->getResult();

        if(!empty($allData)){
            $data = array('data' => $allData, 'success' => true);
        }else{
            $data = array('message' => 'No Results Found!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function apy_list($userID, $offset = 0){
        if ($offset == 0) {
            $offset = 0;
        }else{
            $offset = 20 * ($offset - 1);
        }
        $allData = $this->model->where(['userID'=>$userID, 'transaction_mode'=>'APY'])->limit(20, $offset)->orderBy('created_at','DESC')->get()->getResult();

        if(!empty($allData)){
            $data = array('data' => $allData, 'success' => true);
        }else{
            $data = array('message' => 'No Results Found!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function pmsby_list($userID, $offset = 0){
        if ($offset == 0) {
            $offset = 0;
        }else{
            $offset = 20 * ($offset - 1);
        }
        $allData = $this->model->where(['userID'=>$userID, 'transaction_mode'=>'PMSBY'])->limit(20, $offset)->orderBy('created_at','DESC')->get()->getResult();

        if(!empty($allData)){
            $data = array('data' => $allData, 'success' => true);
        }else{
            $data = array('message' => 'No Results Found!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function pmjby_list($userID, $offset = 0){
        if ($offset == 0) {
            $offset = 0;
        }else{
            $offset = 20 * ($offset - 1);
        }
        $allData = $this->model->where(['userID'=>$userID, 'transaction_mode'=>'PMJJBY'])->limit(20, $offset)->orderBy('created_at','DESC')->get()->getResult();

        if(!empty($allData)){
            $data = array('data' => $allData, 'success' => true);
        }else{
            $data = array('message' => 'No Results Found!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function search($userID, $offset = 0){
        if ($offset == 0) {
            $offset = 0;
        }else{
            $offset = 20 * ($offset - 1);
        }
        if ($this->request->is('post')) {
            $post = $this->request->getPost();

            $query = $post['query'];
            $field = $post['field'];

            $modeOfTransaction = $post['modeOfTransaction'];
            $typeOfTransaction = $post['typeOfTransaction'];

            if($modeOfTransaction == 'ANY' && $typeOfTransaction == 'ANY'){

                $allData = $this->model->where(['userID' => $userID, $field => $query])->limit(20, $offset)->orderBy('created_at','DESC')->get()->getResult();

            }elseif($modeOfTransaction != 'ANY' && $typeOfTransaction == 'ANY'){

                $allData = $this->model->where(['userID' => $userID, $field => $query, 'transaction_mode' => $modeOfTransaction])->limit(20, $offset)->orderBy('created_at','DESC')->get()->getResult();

            }elseif($modeOfTransaction == 'ANY' && $typeOfTransaction != 'ANY'){

                $allData = $this->model->where(['userID' => $userID, $field => $query, 'transaction_type' => $typeOfTransaction])->limit(20, $offset)->orderBy('created_at','DESC')->get()->getResult();

            }else{

                $allData = $this->model->where(['userID' => $userID, $field => $query, 'transaction_mode' => $modeOfTransaction, 'transaction_type' => $typeOfTransaction])->limit(20, $offset)->orderBy('created_at','DESC')->get()->getResult();

            }

            if(!empty($allData)){
                $data = array('data' => $allData, 'success' => true);
            }else{
                $data = array('message' => 'No Results Found!', 'success' => false);
            }
        }else{
            $data = array('message' => 'Wrong Methode!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function report($userID){
        if ($this->request->is('post')) {
            $post = $this->request->getPost();
            $date = date('Y-m-d', strtotime($post['date']));
        }else{
            $date = date('Y-m-d');
        }
        // $date = '2021-06-30';

        $data['savings'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$date)->findAll());
        
        $data['savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$date)->findAll();

        $data['apy'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'APY'])->like('created_at',$date)->findAll());
        $data['pmjjby'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'PMJJBY'])->like('created_at',$date)->findAll());
        $data['pmsby'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'PMSBY'])->like('created_at',$date)->findAll());

        $data['aeps_DEPOSITs'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$date)->findAll());
        $data['aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$date)->get()->getResult();

        $data['aeps_withdrawal'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$date)->findAll());
        $data['aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$date)->get()->getResult();

        $data['card_DEPOSITs'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$date)->findAll());
        $data['card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$date)->get()->getResult();

        $data['card_withdrawal'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$date)->findAll());
        $data['card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$date)->get()->getResult();

        $data['money_transfer'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$date)->findAll());
        $data['money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$date)->get()->getResult();

        $data['othersTransaction'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$date)->findAll());
        $data['othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$date)->get()->getResult();
        return $this->respond($data);
    }

    public function monthly_report($userID){
        if ($this->request->is('post')) {
            $post = $this->request->getPost();
            $startdate = date('Y-m-d 00:00:00', strtotime($post['startdate']));
            $enddate = date('Y-m-d 00:00:00', strtotime($post['enddate']));
        }else{
            $startdate = date('Y-m-1 00:00:00');
            $enddate = date('Y-m-d 00:00:00', strtotime("+1 day"));
        }

        $data['savings'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C', 'created_at >' => $startdate, 'created_at <' => $enddate])->findAll());

        $data['savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C', 'created_at >' => $startdate, 'created_at <' => $enddate])->findAll();

        $data['apy'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'APY', 'created_at >' => $startdate, 'created_at <' => $enddate])->findAll());
        $data['pmjjby'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'PMJJBY', 'created_at >' => $startdate, 'created_at <' => $enddate])->findAll());
        $data['pmsby'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'PMSBY', 'created_at >' => $startdate, 'created_at <' => $enddate])->findAll());

        $data['aeps_DEPOSITs'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT', 'created_at >' => $startdate, 'created_at <' => $enddate])->findAll());
        $data['aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT', 'created_at >' => $startdate, 'created_at <' => $enddate])->get()->getResult();

        $data['aeps_withdrawal'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL', 'created_at >' => $startdate, 'created_at <' => $enddate])->findAll());
        $data['aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL', 'created_at >' => $startdate, 'created_at <' => $enddate])->get()->getResult();

        $data['card_DEPOSITs'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT', 'created_at >' => $startdate, 'created_at <' => $enddate])->findAll());
        $data['card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT', 'created_at >' => $startdate, 'created_at <' => $enddate])->get()->getResult();

        $data['card_withdrawal'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL', 'created_at >' => $startdate, 'created_at <' => $enddate])->findAll());
        $data['card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL', 'created_at >' => $startdate, 'created_at <' => $enddate])->get()->getResult();

        $data['money_transfer'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER', 'created_at >' => $startdate, 'created_at <' => $enddate])->findAll());
        $data['money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER', 'created_at >' => $startdate, 'created_at <' => $enddate])->get()->getResult();

        $data['othersTransaction'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'OTHERS', 'created_at >' => $startdate, 'created_at <' => $enddate])->findAll());
        $data['othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS', 'created_at >' => $startdate, 'created_at <' => $enddate])->get()->getResult();

        return $this->respond($data);
    }

    public function previous_monthly_report($userID){

        if ($this->request->is('post')) {
            $post = $this->request->getPost();
            $date = $post['year'].'-'.$post['month'];
        }else{
            $date = date('Y-m', strtotime(date('Y-m')." -1 month"));
        }

        $data['savings'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$date)->findAll());

        $data['savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$date)->findAll();

        $data['apy'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'APY'])->like('created_at',$date)->findAll());
        $data['pmjjby'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'PMJJBY'])->like('created_at',$date)->findAll());
        $data['pmsby'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'PMSBY'])->like('created_at',$date)->findAll());

        $data['aeps_DEPOSITs'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$date)->findAll());
        $data['aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$date)->get()->getResult();

        $data['aeps_withdrawal'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$date)->findAll());
        $data['aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$date)->get()->getResult();

        $data['card_DEPOSITs'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$date)->findAll());
        $data['card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$date)->get()->getResult();

        $data['card_withdrawal'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$date)->findAll());
        $data['card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$date)->get()->getResult();

        $data['money_transfer'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$date)->findAll());
        $data['money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$date)->get()->getResult();

        $data['othersTransaction'] = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$date)->findAll());
        $data['othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$date)->get()->getResult();

        return $this->respond($data);
    }

    public function six_month_report($userID){
        $month1 = date('Y-m');
        $month2 = date('Y-m', strtotime(date('Y-m')." -1 month"));
        $month3 = date('Y-m', strtotime(date('Y-m')." -2 month"));
        $month4 = date('Y-m', strtotime(date('Y-m')." -3 month"));
        $month5 = date('Y-m', strtotime(date('Y-m')." -4 month"));
        $month6 = date('Y-m', strtotime(date('Y-m')." -5 month"));
        $month7 = date('Y-m', strtotime(date('Y-m')." -6 month"));
        $month8 = date('Y-m', strtotime(date('Y-m')." -7 month"));
        $month9 = date('Y-m', strtotime(date('Y-m')." -8 month"));
        $month10 = date('Y-m', strtotime(date('Y-m')." -9 month"));
        $month11 = date('Y-m', strtotime(date('Y-m')." -10 month"));
        $month12 = date('Y-m', strtotime(date('Y-m')." -11 month"));

        // Month 1
        $data['month1savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$month1)->findAll();
        $data['month1aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$month1)->get()->getResult();
        $data['month1aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month1)->get()->getResult();
        $data['month1card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$month1)->get()->getResult();
        $data['month1card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month1)->get()->getResult();
        $data['month1money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$month1)->get()->getResult();
        $data['month1othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$month1)->get()->getResult();

        // Month 2
        $data['month2savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$month2)->findAll();
        $data['month2aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$month2)->get()->getResult();
        $data['month2aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month2)->get()->getResult();
        $data['month2card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$month2)->get()->getResult();
        $data['month2card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month2)->get()->getResult();
        $data['month2money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$month2)->get()->getResult();
        $data['month2othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$month2)->get()->getResult();

        // Month 3
        $data['month3savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$month3)->findAll();
        $data['month3aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$month3)->get()->getResult();
        $data['month3aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month3)->get()->getResult();
        $data['month3card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$month3)->get()->getResult();
        $data['month3card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month3)->get()->getResult();
        $data['month3money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$month3)->get()->getResult();
        $data['month3othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$month3)->get()->getResult();

        // Month 4
        $data['month4savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$month4)->findAll();
        $data['month4aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$month4)->get()->getResult();
        $data['month4aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month4)->get()->getResult();
        $data['month4card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$month4)->get()->getResult();
        $data['month4card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month4)->get()->getResult();
        $data['month4money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$month4)->get()->getResult();
        $data['month4othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$month4)->get()->getResult();

        // Month 5
        $data['month5savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$month5)->findAll();
        $data['month5aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$month5)->get()->getResult();
        $data['month5aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month5)->get()->getResult();
        $data['month5card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$month5)->get()->getResult();
        $data['month5card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month5)->get()->getResult();
        $data['month5money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$month5)->get()->getResult();
        $data['month5othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$month5)->get()->getResult();

        // Month 6
        $data['month6savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$month6)->findAll();
        $data['month6aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$month6)->get()->getResult();
        $data['month6aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month6)->get()->getResult();
        $data['month6card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$month6)->get()->getResult();
        $data['month6card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month6)->get()->getResult();
        $data['month6money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$month6)->get()->getResult();
        $data['month6othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$month6)->get()->getResult();

        // Month 7
        $data['month7savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$month7)->findAll();
        $data['month7aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$month7)->get()->getResult();
        $data['month7aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month7)->get()->getResult();
        $data['month7card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$month7)->get()->getResult();
        $data['month7card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month7)->get()->getResult();
        $data['month7money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$month7)->get()->getResult();
        $data['month7othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$month7)->get()->getResult();

        // Month 8
        $data['month8savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$month8)->findAll();
        $data['month8aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$month8)->get()->getResult();
        $data['month8aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month8)->get()->getResult();
        $data['month8card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$month8)->get()->getResult();
        $data['month8card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month8)->get()->getResult();
        $data['month8money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$month8)->get()->getResult();
        $data['month8othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$month8)->get()->getResult();

        // Month 9
        $data['month9savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$month9)->findAll();
        $data['month9aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$month9)->get()->getResult();
        $data['month9aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month9)->get()->getResult();
        $data['month9card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$month9)->get()->getResult();
        $data['month9card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month9)->get()->getResult();
        $data['month9money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$month9)->get()->getResult();
        $data['month9othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$month9)->get()->getResult();

        // Month 10
        $data['month10savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$month10)->findAll();
        $data['month10aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$month10)->get()->getResult();
        $data['month10aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month10)->get()->getResult();
        $data['month10card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$month10)->get()->getResult();
        $data['month10card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month10)->get()->getResult();
        $data['month10money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$month10)->get()->getResult();
        $data['month10othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$month10)->get()->getResult();

        // Month 11
        $data['month11savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$month11)->findAll();
        $data['month11aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$month11)->get()->getResult();
        $data['month11aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month11)->get()->getResult();
        $data['month11card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$month11)->get()->getResult();
        $data['month11card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month11)->get()->getResult();
        $data['month11money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$month11)->get()->getResult();
        $data['month11othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$month11)->get()->getResult();

        // Month 12
        $data['month12savingsDEPOSITs'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$month12)->findAll();
        $data['month12aeps_DEPOSITAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$month12)->get()->getResult();
        $data['month12aeps_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month12)->get()->getResult();
        $data['month12card_DEPOSITsAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$month12)->get()->getResult();
        $data['month12card_withdrawalAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$month12)->get()->getResult();
        $data['month12money_transferAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$month12)->get()->getResult();
        $data['month12othersTransactionAmount'] = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'OTHERS'])->like('created_at',$month12)->get()->getResult();

        return $this->respond($data);
    }

    public function send_email($userID){
        $email = \Config\Services::email();


        if ($this->request->is('post')) {
            $post = $this->request->getPost();
            if(!empty($post['date'])){
                $date = date('Y-m-d', strtotime($post['date']));
            }else{
                $date = date('Y-m-d');
            }
        }else{
            $date = date('Y-m-d');
        }

        $savings = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$date)->findAll());
        
        $savingsDEPOSITs = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'NEW A/C'])->like('created_at',$date)->findAll();

        $apy = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'APY'])->like('created_at',$date)->findAll());
        $pmjjby = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'PMJJBY'])->like('created_at',$date)->findAll());
        $pmsby = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'PMSBY'])->like('created_at',$date)->findAll());

        $aeps_DEPOSITs = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$date)->findAll());
        $aeps_DEPOSITAmount = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'DEPOSIT'])->like('created_at',$date)->get()->getResult();

        $aeps_withdrawal = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$date)->findAll());
        $aeps_withdrawalAmount = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'WITHDRAWAL'])->like('created_at',$date)->get()->getResult();

        $card_DEPOSITs = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$date)->findAll());
        $card_DEPOSITsAmount = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'DEPOSIT'])->like('created_at',$date)->get()->getResult();

        $card_withdrawal = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$date)->findAll());
        $card_withdrawalAmount = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'ATM','transaction_type'=>'WITHDRAWAL'])->like('created_at',$date)->get()->getResult();

        $money_transfer = count($this->model->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$date)->findAll());
        $money_transferAmount = $this->model->selectSum('amount')->where(['userID'=>$userID,'transaction_mode'=>'AEPS','transaction_type'=>'FUND TRANSFER'])->like('created_at',$date)->get()->getResult();

        $message = "<p>Savings a/c: $savings</p>";
        $message .= "<p>Savings a/c DEPOSITs: ".$savingsDEPOSITs[0]->amount."</p>";

        $message .= "<p>AEPS Deposit customer count: $aeps_DEPOSITs</p>";
        $message .= "<p>AEPS Total deposit amount: ".$aeps_DEPOSITAmount[0]->amount."</p>";

        $message .= "<p>AEPS withdrawal customer count: $aeps_withdrawal\n\n";
        $message .= "<p>AEPS total withdrawal amount: ".$aeps_withdrawalAmount[0]->amount."</p>";

        $message .= "<p>Card Deposit customer count: $card_DEPOSITs</p>";
        $message .= "<p>Card Total deposit amount: ".$card_DEPOSITsAmount[0]->amount."</p>";

        $message .= "<p>Card withdrawal customer count: $card_withdrawal</p>";
        $message .= "<p>Card total withdrawal amount: ".$card_withdrawalAmount[0]->amount."</p>";

        $message .= "<p>APY: $apy</p>";
        $message .= "<p>PMJJBY: $pmjjby</p>";
        $message .= "<p>PMSBY: $pmsby</p>";

        $message .= "<p>Money transfer customer count: $money_transfer</p>";
        $message .= "<p>Money transfer total amount: ".$money_transferAmount[0]->amount."</p>";

        $email->setTo('support2.east2@ipsindia.co.in');
        // $email->setTo('admin@erisetechnology.com');
        $email->setCC('tyson.granger181@gmail.com');
        $email->setReplyTo('tyson.granger181@gmail.com');
        $email->setSubject("Tribeni Kalitala CSP Daily Report: $date");
        $email->setMessage($message);
        
        if($email->send()){
            $data = array('message' => 'Email Sent Successfully!', 'success' => true);
            return $this->respond($data);
        }else{
            $data = array('message' => 'Email Sent Successfully!', 'success' => false);
            return $this->respond($data);
        }

    }
}

?>