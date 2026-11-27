<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\User;
use App\Core\Mailer;
use App\Core\Audit;

final class AuthController
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \verify_csrf();
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = filter_var($email, FILTER_VALIDATE_EMAIL)
                ? User::findByEmail($email) : null;

            if ($user && password_verify($password, $user['password_hash'])) {
                Auth::login($user);
                Audit::log('LOGIN','users',(int)$user['id']);
                \flash('success', 'Welcome back, ' . $user['full_name'] . '.');
                \redirect('?page=dashboard');
            }

            \flash('danger', 'The email address or password is incorrect.');
            \redirect('?page=login');
        }

        require dirname(__DIR__) . '/views/auth/login.php';
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \verify_csrf();
            $name = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                strlen($password) < 10) {
                \flash('danger', 'Enter a name, valid email and password of at least 10 characters.');
                \redirect('?page=register');
            }

            try {
                $newId = User::create($name, $email, $password);
                Audit::log('REGISTER','users',$newId);
                Mailer::send($email,$name,'Welcome to SBFMS','Hello '.$name.', your School Bursary and Financial Management System account has been created.');
                \flash('success', 'Account created. Please sign in. If email is configured, a welcome message has been sent.');
                \redirect('?page=login');
            } catch (\PDOException $ex) {
                \flash('danger', 'The account could not be created. Check whether the email is already registered.');
                \redirect('?page=register');
            }
        }
        require dirname(__DIR__) . '/views/auth/register.php';
    }

    public function logout(): void
    {
        \require_post();
        \verify_csrf();
        $user=Auth::user();
        if($user) Audit::log('LOGOUT','users',(int)$user['id']);
        Auth::logout();
        \redirect('?page=login');
    }
}