<?php

namespace TicketFlow\Models;

class User
{
    private \TicketFlow\Utils\Storage $storage;

    public function __construct(\TicketFlow\Utils\Storage $storage)
    {
        $this->storage = $storage;
    }

    public function create(array $data): bool
    {
        return $this->storage->add('users', $data);
    }

    public function findByEmail(string $email): ?array
    {
        $users = $this->storage->get('users');
        
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                return $user;
            }
        }
        
        return null;
    }

    public function all(): array
    {
        return $this->storage->get('users');
    }
}