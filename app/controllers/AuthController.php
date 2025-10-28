<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class AuthController extends Controller {

    public function before_action()
    {
        // CORS for local frontend (adjust as needed). Allow credentials for session cookie.
        if (isset($_SERVER['HTTP_ORIGIN'])) {
            header('Access-Control-Allow-Origin: ' . $_SERVER['HTTP_ORIGIN']);
            header('Access-Control-Allow-Credentials: true');
            header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
        }

        // Preflight short-circuit
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            exit;
        }

        // Ensure invoker is available in case Controller did not initialize it yet
        if (!isset($this->call) || $this->call === null) {
            // load_class is available from the kernel; initialize invoker if possible
            $this->call = load_class('invoker', 'kernel');
            if (is_object($this->call) && method_exists($this->call, 'initialize')) {
                $this->call->initialize();
            }
        }

        // make sure session is loaded
        $this->call->library('session');
        // load auth library
        $this->call->library('Lauth');
        $this->auth = lava_instance()->Lauth;
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Support both JSON and form-data
            $payload = json_decode(file_get_contents('php://input'), true) ?: $_POST;
            $email = $payload['email'] ?? '';
            $username = $payload['username'] ?? '';
            $password = password_hash($payload['password'] ?? '', PASSWORD_DEFAULT);

            $this->call->model('UserModel');
            // prevent duplicate emails
            $existing = lava_instance()->UserModel->get_user_by_email($email);
            if (!empty($existing)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Email already exists']);
                return;
            }

            $userId = lava_instance()->UserModel->create_user([
                'username' => $username,
                'email' => $email,
                'password' => $password,
                'role' => 'student',
                'created_at' => date('Y-m-d H:i:s')
            ]);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Registration successful', 'user_id' => $userId]);
            return;
        }

        // GET: show register view (simple reuse login)
        try {
            $this->call->view('auth/login');
        } catch (RuntimeException $e) {
            // If no view exists (API-only backend with separate frontend), return a harmless JSON response
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Frontend handles UI — registration page']);
            return;
        }
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $res = $this->auth->send_otp($email);
            header('Content-Type: application/json');
            echo json_encode($res);
            return;
        }

        try {
            $this->call->view('auth/login');
        } catch (RuntimeException $e) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Frontend handles UI — login page']);
            return;
        }
    }

    public function verify_otp()
    {
        $payload = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $email = $payload['email'] ?? '';
        $code = $payload['code'] ?? '';
        $res = $this->auth->verify_otp($email, $code);

        header('Content-Type: application/json');
        echo json_encode($res);
    }

    public function dashboard()
    {
        $this->call->library('session');
        $user_email = $this->session->userdata('user_email');
        $user_role = $this->session->userdata('user_role');
        $user_id = $this->session->userdata('user_id');

        // If request expects JSON (AJAX from React), return JSON status
        $acceptsJson = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';
        if ($acceptsJson || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)) {
            header('Content-Type: application/json');
            if (!$user_email) {
                echo json_encode(['success' => false, 'message' => 'Not authenticated']);
                return;
            }

            echo json_encode(['success' => true, 'user' => ['id' => $user_id, 'email' => $user_email, 'role' => $user_role]]);
            return;
        }

        if (!$user_email) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }

        try {
            $this->call->view('auth/dashboard', ['email' => $user_email]);
        } catch (RuntimeException $e) {
            // For API usage, return JSON user info when frontend is taking care of UI
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'user' => ['email' => $user_email]]);
            return;
        }
    }

    public function logout()
    {
        $this->call->library('session');
        $this->session->sess_destroy();

        // If AJAX, return JSON; otherwise redirect
        $acceptsJson = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';
        if ($acceptsJson || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Logged out']);
            return;
        }

        header('Location: ' . BASE_URL . '/auth/login');
        exit;
    }

}

?>
