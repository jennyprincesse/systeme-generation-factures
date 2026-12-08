<?php
include('PDO.php');
header('Content-Type: application/json');

try {
    $query = $_GET['query'] ?? '';
    $response = [];

    if (!empty($query)) {
        // Modify the SQL query to handle NULL contacts
$stmt = $connexion->prepare("SELECT id, nom, COALESCE(contact, '') as contact FROM client WHERE nom LIKE ? ORDER BY nom LIMIT 10");
        $searchTerm = "%$query%";
        $stmt->bind_param("s", $searchTerm);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $clients = [];
        
        while ($row = $result->fetch_assoc()) {
            $clients[] = [
                'nom' => $row['nom'],
                'contact' => $row['contact']
            ];
        }
        
        $response = $clients;
    }
    
    echo json_encode($response);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

$stmt->close();
$connexion->close();
?>