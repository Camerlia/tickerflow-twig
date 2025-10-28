<?php

namespace TicketFlow\Models;

class Ticket
{
    private \TicketFlow\Utils\Storage $storage;

    public function __construct(\TicketFlow\Utils\Storage $storage)
    {
        $this->storage = $storage;
    }

    public function all(): array
    {
        return $this->storage->get('tickets');
    }

    public function find(int $id): ?array
    {
        $tickets = $this->storage->get('tickets');
        
        foreach ($tickets as $ticket) {
            if ($ticket['id'] == $id) {
                return $ticket;
            }
        }
        
        return null;
    }

    public function create(array $data): bool
    {
        $ticket = [
            'id' => time(),
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'status' => $data['status'],
            'priority' => $data['priority'] ?? 'medium',
            'created_by' => $data['user_id'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        return $this->storage->add('tickets', $ticket);
    }

    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->storage->update('tickets', $id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->storage->delete('tickets', $id);
    }

    public function getStats(): array
    {
        $tickets = $this->all();
        
        return [
            'total' => count($tickets),
            'open' => count(array_filter($tickets, fn($t) => $t['status'] === 'open')),
            'in_progress' => count(array_filter($tickets, fn($t) => $t['status'] === 'in_progress')),
            'closed' => count(array_filter($tickets, fn($t) => $t['status'] === 'closed'))
        ];
    }
}