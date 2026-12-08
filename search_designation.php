<?php
include('PDO.php');
header('Content-Type: application/json');

try {
    $query = $_GET['query'] ?? '';
    $response = [];

    if (!empty($query)) {
        // Corrected query for product designations
        $stmt = $connexion->prepare("SELECT DISTINCT designation FROM produit WHERE designation LIKE ? ORDER BY designation LIMIT 10");
        $searchTerm = "%$query%";
        $stmt->bind_param("s", $searchTerm);
        $stmt->execute();
        
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $response[] = $row['designation'];
        }
    }
    
    echo json_encode($response);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

$stmt->close();
$connexion->close();
?>