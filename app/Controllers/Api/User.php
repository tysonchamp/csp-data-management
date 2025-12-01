<?php namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class User extends ResourceController
{
    protected $modelName    = 'App\Models\UserModel';
    protected $format       = 'json';
    protected $validation;
    protected $security;

    public function __construct(){
        $this->validation = \Config\Services::validation();
        $this->security = \Config\Services::security();
    }

    public function signup(){
        if ($this->request->is('post')) {
        	$validationRules = array(
                'name'      		=> ['label' => 'Full Name', 'rules' => 'required|string'],
                'email'     		=> ['label' => 'Email', 'rules' => 'required|valid_email|is_unique[users.email]', 'errors' => ['is_unique' => 'Email Already Exist!']],
                'phone'     		=> ['label' => 'Phone Number', 'rules' => 'required|numeric|exact_length[10]', 'errors' => ['exact_length' => 'Enter a Valid 10 Digit Phone Number!']],
                'shop_name'      	=> ['label' => 'Shop Name', 'rules' => 'required|string'],
                'password'      	=> ['label' => 'Password', 'rules' => 'required|string|min_length[6]', 'errors' => ['min_length' => 'Password Must Contain 6 or More character!']],
                'confirm_pass'      => ['label' => 'Password', 'rules' => 'required|string|min_length[6]|matches[password]', 'errors' => ['min_length' => 'Password Must Contain 6 or More character!', 'matches' => 'Confirm Password must match the password field!']],
            );
            if($this->validate($validationRules)){
	        	$post = $this->request->getPost();
	        	$post['password'] = md5($post['password']);
	        	$this->model->save($post);

        		$data = array('message' => 'Signup Successfully!', 'success' => true);
        	}else{
        		$errors = $this->validation->getErrors();
                $data = array('message' => reset($errors), 'success' => false);
        	}
        }else{
            $data = array('message' => 'Wrong Methode!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function login(){
        if ($this->request->getMethod() === 'POST') {
        	$validationRules = array(
                'email'     => ['label' => 'Email', 'rules' => 'required|valid_email'],
                'password'  => ['label' => 'Password', 'rules' => 'required|string|min_length[6]', 'errors' => ['min_length' => 'Password Must Contain 6 or More character!']],
            );
            if($this->validate($validationRules)){
	        	$post = $this->request->getPost();
	        	$post['password'] = md5($post['password']);
	        	$userData = $this->model->where($post)->findAll();
                if(!empty($userData)){
        	        $data = array('userData' => $userData, 'success' => true);
                }else{
                    $data = array('message' => 'Invalid Login Details', 'success' => false);
                }
        	}else{
        		$errors = $this->validation->getErrors();
                $data = array('message' => reset($errors), 'success' => false);
        	}
        }else{
            $data = array('message' => 'Wrong Methode!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function forget_pass(){
        if ($this->request->getMethod() === 'post') {
        	$validationRules = array(
                'email'     => ['label' => 'Email', 'rules' => 'required|valid_email|is_not_unique[users.email]', 'errors' => ['is_not_unique' => 'Email does not Exist!']],
            );
            if($this->validate($validationRules)){
	        	$post = $this->request->getPost();
	        	$password = md5(rand(11111,99999));
	        	$this->model->set('password', $password)->where($post)->update();

        		$data = array('message' => 'Signup Successfully!', 'success' => true);
        	}else{
        		$errors = $this->validation->getErrors();
                $data = array('message' => reset($errors), 'success' => false);
        	}
        }else{
            $data = array('message' => 'Wrong Methode!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function get_data($id){
        $userData = $this->model->find($id);
        $data = array('data' => $userData, 'success' => false);
        return $this->respond($data);
    }

    public function update_profile($userID){
        if ($this->request->getMethod() === 'post') {
            $validationRules = array(
                'phone'             => ['label' => 'Phone Number', 'rules' => 'required|numeric|exact_length[10]', 'errors' => ['exact_length' => 'Enter a Valid 10 Digit Phone Number!']],
                'shop_name'         => ['label' => 'Shop Name', 'rules' => 'required|string'],
                'address'           => ['label' => 'Address', 'rules' => 'required|string'],
            );
            if($this->validate($validationRules)){
                $post = $this->request->getPost();
                $post['ID'] = $userID;
                $this->model->save($post);

                $data = array('message' => 'Profile Updated Successfully!', 'success' => true);
            }else{
                $errors = $this->validation->getErrors();
                $data = array('message' => reset($errors), 'success' => false);
            }
        }else{
            $data = array('message' => 'Wrong Methode!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function change_password($userID){
        if ($this->request->getMethod() === 'post') {
            $validationRules = array(
                'old_pass'      => ['label' => 'Password', 'rules' => 'required|string|min_length[6]', 'errors' => ['min_length' => 'Password Must Contain 6 or More character!']],
                'password'      => ['label' => 'Password', 'rules' => 'required|string|min_length[6]|differs[old_pass]', 'errors' => ['min_length' => 'Password Must Contain 6 or More character!', 'differs' => 'New Password should be different than!']],
            );
            if($this->validate($validationRules)){
                $post = $this->request->getPost();

                $userDetails = $this->model->where(['ID'=>$userID,'password'=>md5($post['old_pass'])])->get()->getResult();

                if(!empty($userDetails)){
                    $insertData['ID'] = $userID;
                    $insertData['password'] = md5($post['password']);
                    $this->model->save($post);

                    $data = array('message' => 'Password Updated Successfully!', 'success' => true);
                }else{
                    $data = array('message' => 'Old Password did not matched!', 'success' => false);
                }
            }else{
                $errors = $this->validation->getErrors();
                $data = array('message' => reset($errors), 'success' => false);
            }
        }else{
            $data = array('message' => 'Wrong Methode!', 'success' => false);
        }
        return $this->respond($data);
    }

    public function view_members($refferID, $offset = 0){
        if ($offset == 0) {
            $offset = 0;
        }else{
            $offset = 20 * ($offset - 1);
        }
        $allData = $this->model->where('upline',$refferID)->limit(20, $offset)->orderBy('created_at','DESC')->get()->getResult();
        $totalMembers = count($this->model->where('upline',$refferID)->get()->getResult());

        if(!empty($allData)){
            $data = array('data' => $allData, 'totalMembers' => $totalMembers, 'success' => true);
        }else{
            $data = array('message' => 'No Results Found!', 'totalMembers' => $totalMembers, 'success' => false);
        }
        return $this->respond($data);
    }

}

?>