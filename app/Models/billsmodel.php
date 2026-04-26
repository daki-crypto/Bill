<?php

namespace App\Models;

use CodeIgniter\Model;

class BillsModel extends Model
{
	private const RATE_TIER_ONE_MAX = 200.0;
	private const RATE_TIER_TWO_MAX = 500.0;
	private const RATE_TIER_ONE = 10.0;
	private const RATE_TIER_TWO = 13.0;
	private const RATE_TIER_THREE = 15.0;

	protected $table = 'bills';

	protected $allowedFields = [
		'user_id',
		'name',
		'billing_month',
		'units_consumed',
		'rate_per_unit',
		'total_amount',
	];

	public function computeBill(array $payload): array
	{
		$clientName = trim((string) ($payload['client_name'] ?? ''));
		$clientAddress = trim((string) ($payload['client_address'] ?? ''));
		$meterNumber = trim((string) ($payload['meter_number'] ?? ''));
		$billingMonth = trim((string) ($payload['billing_month'] ?? ''));
		$unitsConsumed = max(0, (float) ($payload['units_consumed'] ?? 0));
		$serviceFee = max(0, (float) ($payload['service_fee'] ?? 0));
		$energyCharge = $this->calculateTieredEnergyCharge($unitsConsumed);
		$ratePerUnit = $this->resolveTierRate($unitsConsumed);
		$totalAmount = $energyCharge + $serviceFee;

		return [
			'client_name' => $clientName !== '' ? $clientName : 'Unnamed client',
			'client_address' => $clientAddress,
			'meter_number' => $meterNumber,
			'billing_month' => $billingMonth !== '' ? $billingMonth : 'No billing period selected',
			'units_consumed' => $unitsConsumed,
			'rate_per_unit' => $ratePerUnit,
			'service_fee' => $serviceFee,
			'energy_charge' => $energyCharge,
			'total_amount' => $totalAmount,
		];
	}

	public function saveComputedBill(int $userId, array $computedBill): bool
	{
		if ($userId <= 0 || ! $this->db->tableExists($this->table)) {
			return false;
		}

		return $this->insert([
			'user_id' => $userId,
			'name' => $computedBill['client_name'] ?? 'Unnamed client',
			'billing_month' => $computedBill['billing_month'] ?? 'No billing period selected',
			'units_consumed' => $computedBill['units_consumed'] ?? 0,
			'rate_per_unit' => $computedBill['rate_per_unit'] ?? self::RATE_TIER_ONE,
			'total_amount' => $computedBill['total_amount'] ?? 0,
		]) !== false;
	}

	private function calculateTieredEnergyCharge(float $unitsConsumed): float
	{
		$firstTierUnits = min($unitsConsumed, self::RATE_TIER_ONE_MAX);
		$secondTierUnits = min(max($unitsConsumed - self::RATE_TIER_ONE_MAX, 0), self::RATE_TIER_TWO_MAX - self::RATE_TIER_ONE_MAX);
		$thirdTierUnits = max($unitsConsumed - self::RATE_TIER_TWO_MAX, 0);

		return ($firstTierUnits * self::RATE_TIER_ONE)
			+ ($secondTierUnits * self::RATE_TIER_TWO)
			+ ($thirdTierUnits * self::RATE_TIER_THREE);
	}

	private function resolveTierRate(float $unitsConsumed): float
	{
		if ($unitsConsumed > self::RATE_TIER_TWO_MAX) {
			return self::RATE_TIER_THREE;
		}

		if ($unitsConsumed > self::RATE_TIER_ONE_MAX) {
			return self::RATE_TIER_TWO;
		}

		return self::RATE_TIER_ONE;
	}
}
