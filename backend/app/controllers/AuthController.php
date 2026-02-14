<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class AuthController {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    // Register new user
    public function register() {
        $data = json_decode(file_get_contents("php://input"));

        // Validation
        if(empty($data->name) || empty($data->email) || empty($data->password)) {
            http_response_code(400);
            echo json_encode(['message' => 'Please fill all required fields']);
            return;
        }

        // Validate email format
        if(!filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['message' => 'Invalid email format']);
            return;
        }

        // Validate password length
        if(strlen($data->password) < 6) {
            http_response_code(400);
            echo json_encode(['message' => 'Password must be at least 6 characters']);
            return;
        }

        $this->user->email = $data->email;

        // Check if user exists
        if($this->user->emailExists()) {
            http_response_code(409);
            echo json_encode(['message' => 'Email already exists']);
            return;
        }

        $this->user->name = $data->name;
        $this->user->password = $data->password;

        if($this->user->register()) {
            http_response_code(201);
            echo json_encode([
                'message' => 'User registered successfully',
                'user' => [
                    'name' => $data->name,
                    'email' => $data->email
                ]
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Failed to register user']);
        }
    }

    // Login user
    public function login() {
        $data = json_decode(file_get_contents("php://input"));

        // Validation
        if(empty($data->email) || empty($data->password)) {
            http_response_code(400);
            echo json_encode(['message' => 'Please provide email and password']);
            return;
        }

        $this->user->email = $data->email;

        if(!$this->user->emailExists()) {
            http_response_code(401);
            echo json_encode(['message' => 'Invalid credentials']);
            return;
        }

        // Verify password
        if(password_verify($data->password, $this->user->password)) {
            $token = AuthMiddleware::createToken($this->user->id, $this->user->email);

            http_response_code(200);
            echo json_encode([
                'message' => 'Login successful',
                'token' => $token,
                'user' => [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode(['message' => 'Invalid credentials']);
        }
    }

    // Get current user
    public function getCurrentUser() {
        $userData = AuthMiddleware::authenticate();
        
        $this->user->id = $userData['user_id'];
        
        if($this->user->getById()) {
            http_response_code(200);
            echo json_encode([
                'user' => [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                    'created_at' => $this->user->created_at
                ]
            ]);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'User not found']);
        }
    }
}
