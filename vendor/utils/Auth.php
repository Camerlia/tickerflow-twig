<?php

namespace TicketFlow\Utils;

class Auth
{
    private Storage $storage;
    private string $sessionPath;

    public function __construct(Storage $storage, string $sessionPath)
    {
        $this->storage = $storage;
        $this->sessionPath = $sessionPath;
        
        if (!is_dir($this->sessionPath)) {
            mkdir($this->sessionPath, 0755, true);
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_save_path($this->sessionPath);
            session_start();
        }
    }

    public function attemptLogin(string $email, string $password): bool
    {
        $users = $this->storage->get('users');
        
        foreach ($users as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'token' => bin2hex(random_bytes(32))
                ];
                return true;
            }
        }
        
        return false;
    }

    public function register(string $name, string $email, string $password): bool
    {
        $users = $this->storage->get('users');
        
        // Check if user already exists
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                return false;
            }
        }

        $newUser = [
            'id' => time(),
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'created_at' => date('Y-m-d H:i:s')
        ];

        if ($this->storage->add('users', $newUser)) {
            return $this->attemptLogin($email, $password);
        }

        return false;
    }

    public function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public function logout(): void
    {
        session_destroy();
        $_SESSION = [];
    }

    public function redirectIfNotAuthenticated(): void
    {
        if (!$this->check()) {
            header('Location: /auth/login');
            exit;
        }
    }

    public function redirectIfAuthenticated(): void
    {
        if ($this->check()) {
            header('Location: /dashboard');
            exit;
        }
    }
}