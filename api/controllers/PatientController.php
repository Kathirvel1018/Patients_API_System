<?php

// FIX: was require_once "../api/helpers/Response.php" → wrong path, causes fatal error
require_once __DIR__ . "/../helpers/Response.php";

class PatientController
{
    private $patient;

    public function __construct($patient)
    {
        $this->patient = $patient;
    }

    // ─── Get All ─────────────────────────────────────────────────────────────
    public function index()
    {
        $data = $this->patient->getAllPatients();
        Response::send(true, "Patient Records fetched successfully...!!", $data, 200);
    }

    // ─── Get Single ──────────────────────────────────────────────────────────
    public function show($id)
    {
        $data = $this->patient->getPatientById($id);

        if ($data) {
            Response::send(true, "Patient found...!!", $data, 200);
        } else {
            Response::send(false, "Patient not found...!!", [], 404);
        }
    }

    // ─── Create ──────────────────────────────────────────────────────────────
    public function create()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        // FIX: check if $data is null (invalid JSON body sent)
        if (!$data) {
            Response::send(false, "Invalid or empty request body", [], 400);
            return;
        }

        if (empty($data['name'])) {
            Response::send(false, "Name is required", [], 400);
            return;
        }

        if (empty($data['age'])) {
            Response::send(false, "Age is required", [], 400);
            return;
        }

        if (empty($data['gender'])) {
            Response::send(false, "Gender is required", [], 400);
            return;
        }

        if (empty($data['phone'])) {
            Response::send(false, "Phone is required", [], 400);
            return;
        }

        $result = $this->patient->createPatient($data);

        if ($result) {
            Response::send(true, "Patient Added...!!", [], 201);
        } else {
            Response::send(false, "Failed to add patient", [], 400);
        }
    }

    // ─── Update ──────────────────────────────────────────────────────────────
    public function update($id)
    {
        $data = json_decode(file_get_contents("php://input"), true);

        // FIX: check if $data is null
        if (!$data) {
            Response::send(false, "Invalid or empty request body", [], 400);
            return;
        }

        $result = $this->patient->updatePatient($id, $data);

        if ($result) {
            Response::send(true, "Patient record updated", [], 200);
        } else {
            Response::send(false, "Failed to update patient", [], 400);
        }
    }

    // ─── Delete ──────────────────────────────────────────────────────────────
    public function delete($id)
    {
        $result = $this->patient->deletePatient($id);

        if ($result) {
            Response::send(true, "Patient record deleted", [], 200);
        } else {
            Response::send(false, "Failed to delete patient", [], 400);
        }
    }
}
?>