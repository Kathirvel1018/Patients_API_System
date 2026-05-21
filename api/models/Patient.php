<?php

class Patient
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // ─── Get All Patients ────────────────────────────────────────────────────
    public function getAllPatients()
    {
        $sql    = "SELECT * FROM patients ORDER BY id DESC";
        $result = mysqli_query($this->conn, $sql);

        $patients = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $patients[] = $row;
        }

        return $patients;
    }

    // ─── Get Patient By ID ───────────────────────────────────────────────────
    public function getPatientById($id)
    {
        // FIX: was directly embedding $id in query → SQL injection risk
        $sql  = "SELECT * FROM patients WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $sql);

        // i = integer
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    // ─── Create Patient ──────────────────────────────────────────────────────
    public function createPatient($data)
    {
        // FIX: was directly embedding variables in query → SQL injection risk
        $name   = $data['name'];
        $age    = $data['age'];
        $gender = $data['gender'];
        $phone  = $data['phone'];

        $sql  = "INSERT INTO patients (name, age, gender, phone) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($this->conn, $sql);

        // s = string, i = integer, s = string, s = string
        mysqli_stmt_bind_param($stmt, "siss", $name, $age, $gender, $phone);

        return mysqli_stmt_execute($stmt);
    }

    // ─── Update Patient ──────────────────────────────────────────────────────
    public function updatePatient($id, $data)
    {
        // FIX: was directly embedding variables in query → SQL injection risk
        $name   = $data['name'];
        $age    = $data['age'];
        $gender = $data['gender'];
        $phone  = $data['phone'];

        $sql  = "UPDATE patients 
                 SET name = ?, age = ?, gender = ?, phone = ?
                 WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $sql);

        // s = string, i = integer, s = string, s = string, i = integer
        mysqli_stmt_bind_param($stmt, "sissi", $name, $age, $gender, $phone, $id);

        return mysqli_stmt_execute($stmt);
    }

    // ─── Delete Patient ──────────────────────────────────────────────────────
    public function deletePatient($id)
    {
        // FIX: was directly embedding $id in query → SQL injection risk
        $sql  = "DELETE FROM patients WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $sql);

        // i = integer
        mysqli_stmt_bind_param($stmt, "i", $id);

        return mysqli_stmt_execute($stmt);
    }
}
?>