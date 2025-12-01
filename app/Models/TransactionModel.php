<?php namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model{

    protected $table      = 'transactions';
    
    protected $primaryKey = 'ID';

    protected $returnType = 'object';
    protected $useSoftDeletes = true;

    protected $allowedFields = ['customer_name','phone','adhar','transaction_mode','transaction_type','amount','remarks','userID','ac_no','ac_opening_id','status'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = true;

}