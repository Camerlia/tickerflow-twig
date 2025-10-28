<?php

namespace TicketFlow\Controllers;

class AuthController
{
    private \Twig\Environment $twig;
    private \TicketFlow\Utils\Auth $auth;

    public function __construct(\Twig\Environment $twig, \TicketFlow\Utils\Auth $auth)
    {
        $this->twig = $twig;
        $this->auth = $auth;
    }

    public function login(): string
    {
        $this->auth->redirectIfAuthenticated();

        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = 'Please fill in all fields';
            } elseif ($this->auth->attemptLogin($email, $password)) {
                header('Location: /dashboard');
                exit;
            } else {
                $error = 'Invalid credentials';
            }
        }

        return $this->twig->render('auth/login.html.twig', ['error' => $error]);
    }

    public function signup(): string
    {
        $this->auth->redirectIfAuthenticated();

        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($name) || empty($email) || empty($password)) {
                $error = 'Please fill in all fields';
            } elseif (strlen($password) < 6) {
                $error = 'Password must be at least 6 characters';
            } elseif ($this->auth->register($name, $email, $password)) {
                header('Location: /dashboard');
                exit;
            } else {
                $error = 'Email already exists';
            }
        }

        return $this->twig->render('auth/signup.html.twig', ['error' => $error]);
    }

    public function logout(): void
    {
        $this->auth->logout();
        header('Location: /');
        exit;
    }
}