<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class NormalizeBillsTableSchema extends Migration
{
	public function up()
	{
		if (! $this->db->tableExists('bills')) {
			$this->createBillsTable();

			return;
		}

		if ($this->db->fieldExists('bill_month', 'bills') && ! $this->db->fieldExists('billing_month', 'bills')) {
			$this->forge->modifyColumn('bills', [
				'bill_month' => [
					'name' => 'billing_month',
					'type' => 'VARCHAR',
					'constraint' => 20,
					'null' => false,
				],
			]);
		}
	}

	public function down()
	{
		if ($this->db->tableExists('bills') && $this->db->fieldExists('billing_month', 'bills') && ! $this->db->fieldExists('bill_month', 'bills')) {
			$this->forge->modifyColumn('bills', [
				'billing_month' => [
					'name' => 'bill_month',
					'type' => 'VARCHAR',
					'constraint' => 20,
					'null' => false,
				],
			]);
		}
	}

	private function createBillsTable(): void
	{
		$this->forge->addField([
			'id' => [
				'type' => 'INT',
				'constraint' => 11,
				'unsigned' => true,
				'auto_increment' => true,
			],
			'user_id' => [
				'type' => 'INT',
				'constraint' => 11,
				'null' => false,
			],
			'name' => [
				'type' => 'VARCHAR',
				'constraint' => 255,
				'null' => false,
			],
			'billing_month' => [
				'type' => 'VARCHAR',
				'constraint' => 20,
				'null' => false,
			],
			'units_consumed' => [
				'type' => 'DECIMAL',
				'constraint' => '10,2',
				'null' => false,
				'default' => 0,
			],
			'rate_per_unit' => [
				'type' => 'DECIMAL',
				'constraint' => '10,2',
				'null' => false,
				'default' => 0,
			],
			'total_amount' => [
				'type' => 'DECIMAL',
				'constraint' => '12,2',
				'null' => false,
				'default' => 0,
			],
			'created_at' => [
				'type' => 'TIMESTAMP',
				'null' => false,
				'default' => new RawSql('CURRENT_TIMESTAMP'),
			],
		]);

		$this->forge->addKey('id', true);
		$this->forge->createTable('bills', true);
	}
}