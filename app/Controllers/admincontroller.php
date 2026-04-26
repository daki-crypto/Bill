<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\ResponseInterface as HttpResponseInterface;
use Psr\Log\LoggerInterface;

class AdminController extends BaseController
{
    private const USERS_TABLE = 'users';
    private const AUDIT_LOGS_TABLE = 'audit_logs';

    protected BaseConnection $db;

    public function initController(RequestInterface $request, HttpResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->db = db_connect();
    }

    public function index(): string|RedirectResponse
    {
        $guard = $this->requireAdmin();
        if ($guard instanceof RedirectResponse) {
            return $guard;
        }

        $users = $this->fetchAll(self::USERS_TABLE);
        $logs = $this->fetchAll(self::AUDIT_LOGS_TABLE);

        return view('client/admin', [
            'users' => $users,
            'logs' => $logs,
            'total_users' => count($users),
            'total_logs' => count($logs),
            'can_compute_bills' => false,
        ]);
    }

    public function users(): ResponseInterface|RedirectResponse
    {
        $guard = $this->requireAdmin();
        if ($guard instanceof RedirectResponse) {
            return $guard;
        }

        return $this->response->setJSON([
            'users' => $this->fetchAll(self::USERS_TABLE),
        ]);
    }

    public function manageUsers(): string|RedirectResponse
    {
        $guard = $this->requireAdmin();
        if ($guard instanceof RedirectResponse) {
            return $guard;
        }

        $users = $this->fetchAll(self::USERS_TABLE);

        return view('manage/m_user', [
            'users' => $users,
            'total_users' => count($users),
        ]);
    }

    public function createUser(): ResponseInterface|RedirectResponse
    {
        $guard = $this->requireAdmin();
        if ($guard instanceof RedirectResponse) {
            return $guard;
        }

        $payload = $this->request->getPost(['name', 'email', 'role', 'password']);
        if ($payload['email'] === null || $payload['password'] === null) {
            return $this->response->setStatusCode(422)->setJSON([
                'error' => 'email and password are required',
            ]);
        }

        if (! $this->db->tableExists(self::USERS_TABLE)) {
            return $this->response->setStatusCode(500)->setJSON([
                'error' => 'users table does not exist',
            ]);
        }

        $record = [
            'name' => $payload['name'] ?? null,
            'email' => $payload['email'],
            'role' => UserModel::normalizeRole($payload['role'] ?? UserModel::ROLE_NORMAL),
            'password' => password_hash($payload['password'], PASSWORD_DEFAULT),
        ];

        $this->db->table(self::USERS_TABLE)->insert($record);
        $userId = (int) $this->db->insertID();
        $this->writeAudit('create_user', 'Created user account #' . $userId);

        return $this->response->setStatusCode(201)->setJSON([
            'id' => $userId,
        ]);
    }

    public function updateUser(int $id): ResponseInterface|RedirectResponse
    {
        $guard = $this->requireAdmin();
        if ($guard instanceof RedirectResponse) {
            return $guard;
        }

        if (! $this->db->tableExists(self::USERS_TABLE)) {
            return $this->response->setStatusCode(500)->setJSON([
                'error' => 'users table does not exist',
            ]);
        }

        $currentUser = $this->findUserById($id);
        if ($currentUser === null) {
            return $this->response->setStatusCode(404)->setJSON([
                'error' => 'user not found',
            ]);
        }

        $payload = $this->request->getRawInput();
        $record = array_filter([
            'name' => $payload['name'] ?? null,
            'email' => $payload['email'] ?? null,
            'role' => array_key_exists('role', $payload) ? UserModel::normalizeRole($payload['role']) : null,
        ], static fn ($value): bool => $value !== null && $value !== '');

        if (($record['role'] ?? null) !== null
            && $currentUser['role'] === UserModel::ROLE_ADMIN
            && $record['role'] !== UserModel::ROLE_ADMIN
            && $this->isLastAdmin($id)) {
            return $this->response->setStatusCode(422)->setJSON([
                'error' => 'cannot demote the last admin account',
            ]);
        }

        if (isset($payload['password']) && $payload['password'] !== '') {
            $record['password'] = password_hash($payload['password'], PASSWORD_DEFAULT);
        }

        if ($record === []) {
            return $this->response->setStatusCode(422)->setJSON([
                'error' => 'no updatable fields provided',
            ]);
        }

        $this->db->table(self::USERS_TABLE)->where('id', $id)->update($record);
        $this->writeAudit('update_user', 'Updated user account #' . $id);

        return $this->response->setJSON([
            'updated' => true,
        ]);
    }

    public function deleteUser(int $id): ResponseInterface|RedirectResponse
    {
        $guard = $this->requireAdmin();
        if ($guard instanceof RedirectResponse) {
            return $guard;
        }

        if (! $this->db->tableExists(self::USERS_TABLE)) {
            return $this->response->setStatusCode(500)->setJSON([
                'error' => 'users table does not exist',
            ]);
        }

        $user = $this->findUserById($id);
        if ($user === null) {
            return $this->response->setStatusCode(404)->setJSON([
                'error' => 'user not found',
            ]);
        }

        if ($user['role'] === UserModel::ROLE_ADMIN && $this->isLastAdmin($id)) {
            return $this->response->setStatusCode(422)->setJSON([
                'error' => 'cannot delete the last admin account',
            ]);
        }

        $this->db->table(self::USERS_TABLE)->delete(['id' => $id]);
        $this->writeAudit('delete_user', 'Deleted user account #' . $id);

        return $this->response->setJSON([
            'deleted' => true,
        ]);
    }

    public function auditTrails(): string|RedirectResponse
    {
        $guard = $this->requireAdmin();
        if ($guard instanceof RedirectResponse) {
            return $guard;
        }

        $logs = $this->fetchAuditTrails();

        return view('logs/auditrails', [
            'logs' => $logs,
            'total_logs' => count($logs),
        ]);
    }

    private function requireAdmin(): bool|RedirectResponse
    {
        if (session('role') !== UserModel::ROLE_ADMIN) {
            return redirect()->back()->with('error', 'Admin access only.');
        }

        return true;
    }

    private function fetchAll(string $table): array
    {
        if (! $this->db->tableExists($table)) {
            return [];
        }

        return $this->db->table($table)->orderBy('id', 'DESC')->get()->getResultArray();
    }

    private function fetchAuditTrails(): array
    {
        if (! $this->db->tableExists(self::AUDIT_LOGS_TABLE)) {
            return [];
        }

        $logs = $this->fetchAll(self::AUDIT_LOGS_TABLE);
        $usersById = [];

        if ($this->db->tableExists(self::USERS_TABLE)) {
            foreach ($this->fetchAll(self::USERS_TABLE) as $user) {
                $usersById[(int) ($user['id'] ?? 0)] = $user;
            }
        }

        return array_map(static function (array $log) use ($usersById): array {
            $userId = (int) ($log['user_id'] ?? 0);
            $user = $usersById[$userId] ?? null;

            $log['actor_name'] = $user['name'] ?? 'Unknown user';
            $log['actor_role'] = $user['role'] ?? 'unknown';
            $log['actor_email'] = $user['email'] ?? '';

            return $log;
        }, $logs);
    }

    private function findUserById(int $id): ?array
    {
        $user = $this->db->table(self::USERS_TABLE)
            ->where('id', $id)
            ->get()
            ->getRowArray();

        return $user === null ? null : [
            ...$user,
            'role' => UserModel::normalizeRole($user['role'] ?? UserModel::ROLE_NORMAL),
        ];
    }

    private function isLastAdmin(int $userId): bool
    {
        $adminCount = $this->db->table(self::USERS_TABLE)
            ->where('role', UserModel::ROLE_ADMIN)
            ->countAllResults();

        if ($adminCount !== 1) {
            return false;
        }

        $user = $this->findUserById($userId);

        return $user !== null && $user['role'] === UserModel::ROLE_ADMIN;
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