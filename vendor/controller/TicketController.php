<?php

namespace TicketFlow\Controllers;

class TicketController
{
    private \Twig\Environment $twig;
    private \TicketFlow\Utils\Auth $auth;
    private \TicketFlow\Models\Ticket $ticket;

    public function __construct(\Twig\Environment $twig, \TicketFlow\Utils\Auth $auth, \TicketFlow\Models\Ticket $ticket)
    {
        $this->twig = $twig;
        $this->auth = $auth;
        $this->ticket = $ticket;
    }

    public function index(): string
    {
        $this->auth->redirectIfNotAuthenticated();

        $tickets = $this->ticket->all();
        $user = $this->auth->user();
        $message = '';

        // Handle form submissions
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            switch ($action) {
                case 'create':
                    $message = $this->handleCreate();
                    break;
                case 'update':
                    $message = $this->handleUpdate();
                    break;
                case 'delete':
                    $message = $this->handleDelete();
                    break;
            }

            // Refresh tickets after modification
            $tickets = $this->ticket->all();
        }

        return $this->twig->render('tickets/index.html.twig', [
            'user' => $user,
            'tickets' => $tickets,
            'message' => $message
        ]);
    }

    private function handleCreate(): string
    {
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $status = $_POST['status'] ?? 'open';
        $user = $this->auth->user();

        if (empty($title)) {
            return 'error:Title is required';
        }

        if (!in_array($status, ['open', 'in_progress', 'closed'])) {
            return 'error:Invalid status';
        }

        $data = [
            'title' => $title,
            'description' => $description,
            'status' => $status,
            'user_id' => $user['id']
        ];

        if ($this->ticket->create($data)) {
            return 'success:Ticket created successfully';
        }

        return 'error:Failed to create ticket';
    }

    private function handleUpdate(): string
    {
        $id = $_POST['id'] ?? 0;
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $status = $_POST['status'] ?? 'open';

        if (empty($title)) {
            return 'error:Title is required';
        }

        if (!in_array($status, ['open', 'in_progress', 'closed'])) {
            return 'error:Invalid status';
        }

        $data = [
            'title' => $title,
            'description' => $description,
            'status' => $status
        ];

        if ($this->ticket->update($id, $data)) {
            return 'success:Ticket updated successfully';
        }

        return 'error:Failed to update ticket';
    }

    private function handleDelete(): string
    {
        $id = $_POST['id'] ?? 0;

        if ($this->ticket->delete($id)) {
            return 'success:Ticket deleted successfully';
        }

        return 'error:Failed to delete ticket';
    }
}