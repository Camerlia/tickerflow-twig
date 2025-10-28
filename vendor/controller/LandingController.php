<?php

namespace TicketFlow\Controllers;

class LandingController
{
    private \Twig\Environment $twig;

    public function __construct(\Twig\Environment $twig)
    {
        $this->twig = $twig;
    }

    public function index(): string
    {
        return $this->twig->render('landing/index.html.twig');
    }
}