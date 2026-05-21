<?php

// FIX: All require_once now use __DIR__ for correct absolute paths
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/middlewares/JsonMiddleware.php";
require_once __DIR__ . "/helpers/Response.php";
require_once __DIR__ . "/models/Patient.php";
require_once __DIR__ . "/controllers/PatientController.php";

// Middleware runs first (sets Content-Type: application/json)
Json_Mid::middle();

// DB connection
$database = new Database();
$db       = $database->connect();

// Model
$patientModel = new Patient($db);

// Controller
$controller = new PatientController($patientModel);

// Read request URL
$request = isset($_GET['request']) ? $_GET['request'] : '';
$request = trim($request, '/');
$url     = explode('/', $request);  // URL to array

// HTTP method
$method = $_SERVER['REQUEST_METHOD'];

// ─── Routing ─────────────────────────────────────────────────────────────────
if ($url[0] == "patients") {

    // GET /patients
    if ($method == "GET" && count($url) == 1) {
        $controller->index();
    }

    // GET /patients/1
    elseif ($method == "GET" && count($url) == 2) {
        $controller->show($url[1]);
    }

    // POST /patients
    elseif ($method == "POST") {
        $controller->create();
    }

    // PUT /patients/1
    elseif ($method == "PUT" && count($url) == 2) {
        $controller->update($url[1]);
    }

    // DELETE /patients/1
    elseif ($method == "DELETE" && count($url) == 2) {
        $controller->delete($url[1]);
    }

    else {
        http_response_code(404);
        echo json_encode([
            "status"  => false,
            "message" => "Route not found",
            "data"    => []
        ]);
    }

} else {
    http_response_code(404);
    echo json_encode([
        "status"  => false,
        "message" => "Endpoint not found",
        "data"    => []
    ]);
}
?>