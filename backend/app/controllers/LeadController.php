<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Lead.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class LeadController {
    private $db;
    private $lead;
    private $userData;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->lead = new Lead($this->db);
        $this->userData = AuthMiddleware::authenticate();
    }

    // Create new lead
    public function create() {
        $data = json_decode(file_get_contents("php://input"));

        // Validation
        if(empty($data->name) || empty($data->email) || empty($data->status)) {
            http_response_code(400);
            echo json_encode(['message' => 'Please fill all required fields']);
            return;
        }

        // Validate email
        if(!filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['message' => 'Invalid email format']);
            return;
        }

        // Validate status
        $validStatuses = ['New', 'Contacted', 'Qualified', 'Converted'];
        if(!in_array($data->status, $validStatuses)) {
            http_response_code(400);
            echo json_encode(['message' => 'Invalid status']);
            return;
        }

        $this->lead->user_id = $this->userData['user_id'];
        $this->lead->name = $data->name;
        $this->lead->email = $data->email;
        $this->lead->phone = $data->phone ?? '';
        $this->lead->company = $data->company ?? '';
        $this->lead->status = $data->status;
        $this->lead->source = $data->source ?? '';
        $this->lead->notes = $data->notes ?? '';

        if($this->lead->create()) {
            http_response_code(201);
            echo json_encode([
                'message' => 'Lead created successfully',
                'lead_id' => $this->lead->id
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Failed to create lead']);
        }
    }

    // Get all leads with pagination and filtering
    public function getAll() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $status = isset($_GET['status']) ? $_GET['status'] : null;

        $this->lead->user_id = $this->userData['user_id'];
        
        $leads = $this->lead->getAll($page, $limit, $status);
        $total = $this->lead->getCount($status);

        http_response_code(200);
        echo json_encode([
            'leads' => $leads,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'total_pages' => ceil($total / $limit)
            ]
        ]);
    }

    // Get single lead
    public function getById($id) {
        $this->lead->id = $id;
        $this->lead->user_id = $this->userData['user_id'];

        if($this->lead->getById()) {
            http_response_code(200);
            echo json_encode([
                'lead' => [
                    'id' => $this->lead->id,
                    'name' => $this->lead->name,
                    'email' => $this->lead->email,
                    'phone' => $this->lead->phone,
                    'company' => $this->lead->company,
                    'status' => $this->lead->status,
                    'source' => $this->lead->source,
                    'notes' => $this->lead->notes,
                    'created_at' => $this->lead->created_at,
                    'updated_at' => $this->lead->updated_at
                ]
            ]);
        } else {
            http_response_code(404);
            echo json_encode(['message' => 'Lead not found']);
        }
    }

    // Update lead
    public function update($id) {
        $data = json_decode(file_get_contents("php://input"));

        $this->lead->id = $id;
        $this->lead->user_id = $this->userData['user_id'];

        // Check if lead exists
        if(!$this->lead->getById()) {
            http_response_code(404);
            echo json_encode(['message' => 'Lead not found']);
            return;
        }

        // Validation
        if(empty($data->name) || empty($data->email) || empty($data->status)) {
            http_response_code(400);
            echo json_encode(['message' => 'Please fill all required fields']);
            return;
        }

        // Validate email
        if(!filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['message' => 'Invalid email format']);
            return;
        }

        // Validate status
        $validStatuses = ['New', 'Contacted', 'Qualified', 'Converted'];
        if(!in_array($data->status, $validStatuses)) {
            http_response_code(400);
            echo json_encode(['message' => 'Invalid status']);
            return;
        }

        $this->lead->name = $data->name;
        $this->lead->email = $data->email;
        $this->lead->phone = $data->phone ?? '';
        $this->lead->company = $data->company ?? '';
        $this->lead->status = $data->status;
        $this->lead->source = $data->source ?? '';
        $this->lead->notes = $data->notes ?? '';

        if($this->lead->update()) {
            http_response_code(200);
            echo json_encode(['message' => 'Lead updated successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Failed to update lead']);
        }
    }

    // Delete lead
    public function delete($id) {
        $this->lead->id = $id;
        $this->lead->user_id = $this->userData['user_id'];

        if($this->lead->delete()) {
            http_response_code(200);
            echo json_encode(['message' => 'Lead deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Failed to delete lead']);
        }
    }

    // Get analytics
    public function getAnalytics() {
        $this->lead->user_id = $this->userData['user_id'];
        
        $analytics = $this->lead->getAnalytics();

        http_response_code(200);
        echo json_encode(['analytics' => $analytics]);
    }
}
