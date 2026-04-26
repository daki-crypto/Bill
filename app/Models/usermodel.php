<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
	public const ROLE_ADMIN = 'admin';
	public const ROLE_NORMAL = 'normal';

	protected $table = 'users';
	protected $primaryKey = 'id';
	protected $returnType = 'array';
	protected $useAutoIncrement = true;

	protected $allowedFields = [
		'name',
		'email',
		'role',
		'password',
	];

	protected $validationRules = [
		'name' => 'permit_empty|string|max_length[255]',
		'email' => 'required|valid_email|max_length[255]',
		'role' => 'required|in_list[admin,normal]',
		'password' => 'required|max_length[255]',
	];

	public static function roles(): array
	{
		return [
			self::ROLE_ADMIN,
			self::ROLE_NORMAL,
		];
	}

	public static function normalizeRole(?string $role): string
	{
		$normalizedRole = strtolower(trim((string) $role));

		return in_array($normalizedRole, self::roles(), true)
			? $normalizedRole
			: self::ROLE_NORMAL;
	}
}
