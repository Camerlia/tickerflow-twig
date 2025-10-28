<?php

namespace TicketFlow\Controllers;

class DashboardController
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

        $stats = $this->ticket->getStats();
        $user = $this->auth->user();

        return $this->twig->render('dashboard/index.html.twig', [
            'user' => $user,
            'stats' => $stats
        ]);
    }
}