<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientsModel extends Model
{
	protected $table = 'clients';
	protected $primaryKey = 'id';
	protected $returnType = 'array';
	protected $useAutoIncrement = true;

	protected $allowedFields = [
		'name',
		'address',
		'm_num',
	];

	protected $validationRules = [
		'name' => 'permit_empty|string|max_length[100]',
		'address' => 'permit_empty|string',
		'm_num' => 'permit_empty|string|max_length[50]',
	];

	public function saveClientProfile(array $payload): bool
	{
		if (! $this->db->tableExists($this->table)) {
			return false;
		}

		$name = trim((string) ($payload['client_name'] ?? $payload['name'] ?? ''));
		$address = trim((string) ($payload['client_address'] ?? $payload['address'] ?? ''));
		$meterNumber = trim((string) ($payload['meter_number'] ?? $payload['m_num'] ?? ''));

		if ($name === '' && $meterNumber === '') {
			return false;
		}

		$record = [
			'name' => $name !== '' ? $name : 'Unnamed client',
			'address' => $address,
			'm_num' => $meterNumber,
		];

		$existingClient = null;

		if ($meterNumber !== '') {
			$existingClient = $this->where('m_num', $meterNumber)->first();
		}

		if ($existingClient === null && $name !== '') {
			$existingClient = $this->where('name', $record['name'])
				->where('address', $address)
				->first();
		}

		if (is_array($existingClient) && isset($existingClient['id'])) {
			return $this->update((int) $existingClient['id'], $record);
		}

		return $this->insert($record) !== false;
	}
}
