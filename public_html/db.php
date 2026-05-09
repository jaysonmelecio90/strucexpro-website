<?php
header("Content-Type: application/json");

// Database credentials
$host = "srv1409.hstgr.io";
$dbname = "u525234982_StrucExData";
$username = "u525234982_user";
$password = "Myhome031090";

// Connect to MySQL
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit;
}

// Get the request method (GET, POST, PUT, DELETE)
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case "GET":  // ✅ SELECT QUERY
        if (!isset($_GET['query'])) {
            echo json_encode(["error" => "Query parameter is missing"]);
            exit;
        }

        $query = $_GET['query'];

        // Prevent SQL injection by allowing only SELECT queries
        if (!preg_match("/^SELECT\s/i", trim($query))) {
            echo json_encode(["error" => "Invalid query"]);
            exit;
        }

        $result = $conn->query($query);
        $data = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
            echo json_encode($data ?: ["error" => "No data found"]);
        } else {
            echo json_encode(["error" => "Query failed: " . $conn->error]);
        }
        break;

    case "POST":  // ✅ INSERT QUERY
        $input = json_decode(file_get_contents("php://input"), true);
        if (!isset($input['table']) || !isset($input['data'])) {
            echo json_encode(["error" => "Missing table or data"]);
            exit;
        }

        $table = $input['table'];
        $data = $input['data'];
        
        $columns = implode(", ", array_keys($data));
        $values = implode(", ", array_fill(0, count($data), "?"));

        $stmt = $conn->prepare("INSERT INTO $table ($columns) VALUES ($values)");
        $stmt->bind_param(str_repeat("s", count($data)), ...array_values($data));

        if ($stmt->execute()) {
            echo json_encode(["success" => "Record inserted successfully"]);
        } else {
            echo json_encode(["error" => "Insert failed: " . $stmt->error]);
        }
        $stmt->close();
        break;

    case "PUT":  // ✅ UPDATE QUERY
        $input = json_decode(file_get_contents("php://input"), true);
        if (!isset($input['table']) || !isset($input['data']) || !isset($input['where'])) {
            echo json_encode(["error" => "Missing table, data, or where condition"]);
            exit;
        }

        $table = $input['table'];
        $data = $input['data'];
        $where = $input['where'];

        $setClause = implode(" = ?, ", array_keys($data)) . " = ?";
        $whereClause = implode(" = ? AND ", array_keys($where)) . " = ?";

        $stmt = $conn->prepare("UPDATE $table SET $setClause WHERE $whereClause");
        $stmt->bind_param(str_repeat("s", count($data) + count($where)), ...array_merge(array_values($data), array_values($where)));

        if ($stmt->execute()) {
            echo json_encode(["success" => "Record updated successfully"]);
        } else {
            echo json_encode(["error" => "Update failed: " . $stmt->error]);
        }
        $stmt->close();
        break;

    case "DELETE":  // ✅ DELETE QUERY
        $input = json_decode(file_get_contents("php://input"), true);
        if (!isset($input['table']) || !isset($input['where'])) {
            echo json_encode(["error" => "Missing table or where condition"]);
            exit;
        }

        $table = $input['table'];
        $where = $input['where'];

        $whereClause = implode(" = ? AND ", array_keys($where)) . " = ?";

        $stmt = $conn->prepare("DELETE FROM $table WHERE $whereClause");
        $stmt->bind_param(str_repeat("s", count($where)), ...array_values($where));

        if ($stmt->execute()) {
            echo json_encode(["success" => "Record deleted successfully"]);
        } else {
            echo json_encode(["error" => "Delete failed: " . $stmt->error]);
        }
        $stmt->close();
        break;

    default:
        echo json_encode(["error" => "Invalid request method"]);
}

$conn->close();
?>
