<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class OtpController extends Controller {

    public function before_action()
    {
        // Enable CORS for local frontend (adjust origin as needed)
        if (isset($_SERVER['HTTP_ORIGIN'])) {
            header('Access-Control-Allow-Origin: ' . $_SERVER['HTTP_ORIGIN']);
            header('Access-Control-Allow-Credentials: true');
            header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
        }

        // Handle preflight
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            exit;
        }

        // Ensure invoker is available in case Controller did not initialize it yet
        if (!isset($this->call) || $this->call === null) {
            $this->call = load_class('invoker', 'kernel');
            if (is_object($this->call) && method_exists($this->call, 'initialize')) {
                $this->call->initialize();
            }
        }

        $this->call->library('Lauth');
        $this->auth = lava_instance()->Lauth;
    }

    public function login()
    {
        $payload = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $email = $payload['email'] ?? null;
        header('Content-Type: application/json');
        if (!$email) {
            echo json_encode(['success' => false, 'message' => 'Email required']);
            return;
        }
        $res = $this->auth->send_otp($email);
        echo json_encode($res);
    }

    public function verify_otp()
    {
        $payload = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $email = $payload['email'] ?? null;
        $code = $payload['code'] ?? null;
        header('Content-Type: application/json');
        if (!$email || !$code) {
            echo json_encode(['success' => false, 'message' => 'Email and code required']);
            return;
        }
        $res = $this->auth->verify_otp($email, $code);
        echo json_encode($res);
    }

}

?>
