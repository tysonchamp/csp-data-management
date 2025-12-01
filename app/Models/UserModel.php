<?php namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model{

    protected $table      = 'users';
    
    protected $primaryKey = 'ID';

    protected $returnType = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = ['name','email','phone','shop_name','password','address','found_via','status','valid_til','activation_date','cash_amount','enable_refer','refer_code','upline'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = true;

}