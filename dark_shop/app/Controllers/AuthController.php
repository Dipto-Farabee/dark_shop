<?php
class AuthController extends Controller {
    private UserModel $users;

    public function __construct() {
        $this->users = new UserModel();
    }

    public function loginForm(array $p): void {
        $this->render('auth/login', ['title' => 'Login']);
    }

    public function login(array $p): void {
        if (!Auth::checkLoginRateLimit()) {
            Flash::set('error', 'Too many login attempts. Please wait 15 minutes.');
            $this->redirect('/login');
        }
        $email    = $this->input('email');
        $password = $this->input('password');
        $user     = $this->users->findByEmail($email);

        if (!$user || !$this->users->verifyPassword($password, $user['password'])) {
            Flash::set('error', 'Invalid email or password.');
            $this->redirect('/login');
        }
        if ($user['status'] === 'banned') {
            Flash::set('error', 'Your account has been suspended.');
            $this->redirect('/login');
        }
        $requireVerif = SettingModel::get('require_email_verification', '1') === '1';
        if ($requireVerif && !$user['email_verified']) {
            Flash::set('error', 'Please verify your email before logging in.');
            $this->redirect('/login');
        }
        Auth::clearLoginRateLimit();
        Auth::login($user);
        $this->redirect(Auth::isAdmin() ? '/admin' : '/dashboard');
    }

    public function registerForm(array $p): void {
        $this->render('auth/register', ['title' => 'Create Account']);
    }

    public function register(array $p): void {
        $name     = $this->input('name');
        $email    = $this->input('email');
        $password = $this->input('password');
        $confirm  = $this->input('password_confirm');
        $ref      = $this->input('ref');

        if (!$name || !$email || !$password) {
            Flash::set('error', 'All fields are required.');
            $this->redirect('/register');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Flash::set('error', 'Invalid email address.');
            $this->redirect('/register');
        }
        if (strlen($password) < 8) {
            Flash::set('error', 'Password must be at least 8 characters.');
            $this->redirect('/register');
        }
        if ($password !== $confirm) {
            Flash::set('error', 'Passwords do not match.');
            $this->redirect('/register');
        }
        if ($this->users->findByEmail($email)) {
            Flash::set('error', 'Email already registered.');
            $this->redirect('/register');
        }

        $referredBy = null;
        if ($ref) {
            $referrer = $this->users->findByReferralCode($ref);
            if ($referrer) $referredBy = $referrer['id'];
        }

        $userId = $this->users->register([
            'name'        => $name,
            'email'       => $email,
            'password'    => $password,
            'referred_by' => $referredBy,
        ]);

        $requireVerif = SettingModel::get('require_email_verification', '1') === '1';

        if ($requireVerif) {
            $token = $this->users->createVerificationToken((int)$userId);
            Mailer::sendVerification($email, $token);
            Flash::set('success', 'Account created! Please check your email to verify your account.');
            $this->redirect('/login');
        } else {
            DB::execute('UPDATE users SET email_verified = 1 WHERE id = ?', [$userId]);
            $user = $this->users->find((int)$userId);
            Auth::login($user);
            Flash::set('success', 'Account created successfully!');
            $this->redirect('/dashboard');
        }
    }

    public function logout(array $p): void {
        Auth::logout();
        $this->redirect('/login');
    }

    public function verifyEmail(array $p): void {
        $token = $_GET['token'] ?? '';
        if ($this->users->verifyEmail($token)) {
            Flash::set('success', 'Email verified! You can now log in.');
        } else {
            Flash::set('error', 'Invalid or expired verification link.');
        }
        $this->redirect('/login');
    }

    public function forgotForm(array $p): void {
        $this->render('auth/forgot', ['title' => 'Forgot Password']);
    }

    public function forgot(array $p): void {
        $email = $this->input('email');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Flash::set('error', 'Invalid email address.');
            $this->redirect('/forgot-password');
        }
        $token = $this->users->createPasswordReset($email);
        if ($token) Mailer::sendPasswordReset($email, $token);
        Flash::set('success', 'If that email exists, a reset link has been sent.');
        $this->redirect('/forgot-password');
    }

    public function resetForm(array $p): void {
        $this->render('auth/reset', ['title' => 'Reset Password', 'token' => $_GET['token'] ?? '']);
    }

    public function reset(array $p): void {
        $token    = $this->input('token');
        $password = $this->input('password');
        $confirm  = $this->input('password_confirm');

        if ($password !== $confirm || strlen($password) < 8) {
            Flash::set('error', 'Passwords do not match or too short.');
            $this->redirect('/reset-password?token=' . urlencode($token));
        }
        if ($this->users->resetPassword($token, $password)) {
            Flash::set('success', 'Password reset! You can now log in.');
            $this->redirect('/login');
        } else {
            Flash::set('error', 'Invalid or expired reset link.');
            $this->redirect('/forgot-password');
        }
    }
}
