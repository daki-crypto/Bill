<?php

namespace App\Controllers;

use App\Models\BillsModel;
use App\Models\ClientsModel;
use App\Models\UserModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface as HttpResponseInterface;
use Psr\Log\LoggerInterface;

class LocalController extends BaseController
{
	private const BILLS_TABLE = 'bills';
	private const AUDIT_LOGS_TABLE = 'audit_logs';

	protected BaseConnection $db;
	protected BillsModel $billsModel;
	protected ClientsModel $clientsModel;

	public function initController(RequestInterface $request, HttpResponseInterface $response, LoggerInterface $logger)
	{
		parent::initController($request, $response, $logger);

		$this->db = db_connect();
		$this->billsModel = new BillsModel();
		$this->clientsModel = new ClientsModel();
	}

	public function index(): string|RedirectResponse
	{
		$guard = $this->requireUser();
		if ($guard instanceof RedirectResponse) {
			return $guard;
		}

		$this->writeAudit('view_local_dashboard', 'Viewed the normal-user dashboard.');

		return $this->renderLocalDashboard();
	}

	public function compute(): string|RedirectResponse
	{
		$guard = $this->requireUser();
		if ($guard instanceof RedirectResponse) {
			return $guard;
		}

		$formInput = $this->request->getPost([
			'client_name',
			'client_address',
			'meter_number',
			'billing_month',
			'units_consumed',
			'rate_per_unit',
			'service_fee',
		]);

		$computedBill = $this->billsModel->computeBill($formInput);
		$userId = (int) (session('user_id') ?? 0);
		$clientSaved = $this->clientsModel->saveClientProfile($computedBill);
		$billSaved = $this->billsModel->saveComputedBill($userId, $computedBill);

		$this->writeAudit(
			$billSaved ? 'compute_bill' : 'compute_bill_preview',
			($billSaved ? 'Computed and saved a bill for ' : 'Computed a bill preview for ')
			. ($computedBill['client_name'] ?? 'an unnamed client')
			. '.'
		);

		return $this->renderLocalDashboard(
			$computedBill,
			[],
			$this->buildComputeMessage($billSaved, $clientSaved)
		);
	}

	private function buildComputeMessage(bool $billSaved, bool $clientSaved): string
	{
		if ($billSaved && $clientSaved) {
			return 'Bill computed and saved. Client information was also saved.';
		}

		if ($billSaved) {
			return 'Bill computed and saved. Client information could not be saved.';
		}

		if ($clientSaved) {
			return 'Bill was computed, and client information was saved, but the bill record could not be stored.';
		}

		return 'Bill was computed, but the client and bill records could not be saved.';
	}

	private function requireUser(): bool|RedirectResponse
	{
		if (! session('is_logged_in') || session('role') !== UserModel::ROLE_NORMAL) {
			return redirect()->to('/')->with('error', 'User access only.');
		}

		return true;
	}

	private function fetchUserScopedRows(string $table, int $userId): array
	{
		if (! $this->db->tableExists($table)) {
			return [];
		}

		$rows = $this->db->table($table)->orderBy('id', 'DESC')->get()->getResultArray();

		return array_values(array_filter($rows, static function (array $row) use ($userId): bool {
			if (array_key_exists('user_id', $row)) {
				return (int) $row['user_id'] === $userId;
			}

			return true;
		}));
	}

	private function renderLocalDashboard(?array $computedBill = null, array $formInput = [], ?string $computeMessage = null): string
	{
		$userId = (int) (session('user_id') ?? 0);
		$bills = $this->fetchUserScopedRows(self::BILLS_TABLE, $userId);
		$logs = $this->fetchUserScopedRows(self::AUDIT_LOGS_TABLE, $userId);

		return view('client/local', [
			'bills' => $bills,
			'logs' => $logs,
			'computed_bill' => $computedBill,
			'compute_message' => $computeMessage,
			'form_input' => $formInput,
		]);
	}

	private function writeAudit(string $action, string $description): void
	{
		if (! $this->db->tableExists(self::AUDIT_LOGS_TABLE)) {
			return;
		}

		$this->db->table(self::AUDIT_LOGS_TABLE)->insert([
			'user_id' => session('user_id') ?? 0,
			'action' => $action,
			'description' => $description,
			'created_at' => date('Y-m-d H:i:s'),
		]);
	}
}
