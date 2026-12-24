<?php
$servername = "localhost";
$username = "your_user";
$password = "your_password";
$dbname = "loja";

header('Content-Type: application/json');

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit();
}

$termo = isset($_GET['termo']) ? strtolower($_GET['termo']) : "";

if ($termo !== "") {
    $sql = "SELECT titulo, url FROM paginas WHERE titulo LIKE :termo LIMIT 10";

    try {
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':termo', $termo . "%", PDO::PARAM_STR);
        $stmt->execute();

        $sugestoes = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $sugestoes[] = [
                'titulo' => $row['titulo'],
                'url' => $row['url']
            ];
        }

        echo json_encode($sugestoes);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Error running the query: ' . $e->getMessage()]);
    }
} else {
    echo json_encode([]);
}

$conn = null;
?>

