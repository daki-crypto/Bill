<?php

namespace App\Models;

use CodeIgniter\Model;

class LogsModel extends Model
{
	protected $table = 'audit_logs';
	protected $primaryKey = 'id';
	protected $returnType = 'array';
	protected $useAutoIncrement = true;

	protected $allowedFields = [
		'user_id',
		'action',
		'description',
	];

	protected $validationRules = [
		'user_id' => 'permit_empty|integer',
		'action' => 'permit_empty|string|max_length[255]',
		'description' => 'permit_empty|string',
	];
}


