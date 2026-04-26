<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Database\BaseConnection;

class Home extends BaseController
{
    private const USERS_TABLE = 'users';
    private const AUDIT_LOGS_TABLE = 'audit_logs';
    private const BOOTSTRAP_ADMIN_EMAIL = 'admin@gmail.com';
    private const BOOTSTRAP_ADMIN_PASSWORD = 'admin123';

    protected BaseConnection $db;

    public function initController($request, $response, $logger)
    {
        parent::initController($request, $response, $logger);

        $this->db = db_connect();
    }

    public function index(): string
    {
        return view('user/login');
    }

    public function login()
    {
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');
        $session = session();

        $user = $this->findUserByEmail($email);
        if ($user !== null && $this->passwordMatches($password, (string) ($user['password'] ?? ''))) {
            $session->set([
                'user_id' => (int) ($user['id'] ?? 0),
                'name' => (string) ($user['name'] ?? $this->nameFromEmail((string) ($user['email'] ?? $email))),
                'email' => (string) ($user['email'] ?? $email),
                'role' => UserModel::normalizeRole($user['role'] ?? UserModel::ROLE_NORMAL),
                'is_logged_in' => true,
            ]);

            $role = UserModel::normalizeRole($user['role'] ?? UserModel::ROLE_NORMAL);
            $this->writeAudit((int) ($user['id'] ?? 0), 'login', ucfirst($role) . ' user signed in.');

            return redirect()->to($role === UserModel::ROLE_ADMIN ? '/admin' : '/local');
        }

        $restoredAdmin = $this->restoreBootstrapAdmin($email, $password);
        if ($restoredAdmin !== null) {
            $session->set([
                'user_id' => (int) ($restoredAdmin['id'] ?? 1),
                'name' => (string) ($restoredAdmin['name'] ?? 'Administrator'),
                'email' => (string) ($restoredAdmin['email'] ?? self::BOOTSTRAP_ADMIN_EMAIL),
                'role' => UserModel::ROLE_ADMIN,
                'is_logged_in' => true,
            ]);

			$this->writeAudit((int) ($restoredAdmin['id'] ?? 1), 'login', 'Admin user signed in.');

            return redirect()->to('/admin');
        }

        return redirect()->back()->with('error', 'Invalid email or password.');

    }

    public function dashboard()
    {
        $data = [
            'total_users'   => 0,
            'total_bills'   => 0,
            'total_revenue' => 0,
            'bills'         => [],
            'logs'          => [],
        ];

        return view('dashboard/layout', $data);
    }

    public function logout()
    {
        $session = session();
        $userId = (int) ($session->get('user_id') ?? 0);

        if ($userId > 0) {
            $this->writeAudit($userId, 'logout', 'User signed out.');
        }

        $session->destroy();

        return redirect()->to('/')->with('message', 'You have been logged out.');
    }

    private function writeAudit(int $userId, string $action, string $description): void
    {
        if (! $this->db->tableExists(self::AUDIT_LOGS_TABLE)) {
            return;
        }

        $this->db->table(self::AUDIT_LOGS_TABLE)->insert([
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function findUserByEmail(string $email): ?array
    {
        if ($email === '' || ! $this->db->tableExists(self::USERS_TABLE)) {
            return null;
        }

        $user = $this->db->table(self::USERS_TABLE)
            ->where('email', $email)
            ->get()
            ->getRowArray();

        return $user === null ? null : $user;
    }

    private function passwordMatches(string $plainPassword, string $storedPassword): bool
    {
        if ($plainPassword === '' || $storedPassword === '') {
            return false;
        }

        return password_verify($plainPassword, $storedPassword) || hash_equals($storedPassword, $plainPassword);
    }

    private function restoreBootstrapAdmin(string $email, string $password): ?array
    {
        if ($email !== self::BOOTSTRAP_ADMIN_EMAIL || $password !== self::BOOTSTRAP_ADMIN_PASSWORD) {
            return null;
        }

        if (! $this->db->tableExists(self::USERS_TABLE)) {
            return [
                'id' => 1,
                'email' => self::BOOTSTRAP_ADMIN_EMAIL,
                'role' => UserModel::ROLE_ADMIN,
            ];
        }

        $existingAdmin = $this->db->table(self::USERS_TABLE)
            ->where('role', UserModel::ROLE_ADMIN)
            ->countAllResults();

        if ($existingAdmin > 0) {
            return null;
        }

        $record = [
            'name' => 'Administrator',
            'email' => self::BOOTSTRAP_ADMIN_EMAIL,
            'role' => UserModel::ROLE_ADMIN,
            'password' => password_hash(self::BOOTSTRAP_ADMIN_PASSWORD, PASSWORD_DEFAULT),
        ];

        $this->db->table(self::USERS_TABLE)->insert($record);
        $userId = (int) $this->db->insertID();

        return [
            'id' => $userId > 0 ? $userId : 1,
            'name' => 'Administrator',
            'email' => self::BOOTSTRAP_ADMIN_EMAIL,
            'role' => UserModel::ROLE_ADMIN,
        ];
    }

    private function nameFromEmail(string $email): string
    {
        $localPart = explode('@', $email)[0] ?? 'User';
        $readableName = str_replace(['.', '_', '-'], ' ', $localPart);

        return ucwords(trim($readableName)) ?: 'User';
    }

}

