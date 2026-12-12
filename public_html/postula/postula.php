<?php

// Replace with your database credentials
$servername = "www.empleago.com";
$username = "empleago_empleago";
$password = "empleaGO123";
$dbname = "empleago_anuncios";

try {
    // Create a new PDO instance
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // Set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get the JSON data from the Google Sheets API
    $json = file_get_contents('https://sheets.googleapis.com/v4/spreadsheets/1ip6UNAU9dG53GwdVuDR-B0ZvQ-r3_qHkRO0cNxcZRgc/values/Resultados%20Anuncios?key=AIzaSyCF8ijU5aohdevzn8IjONdt9S6Wgu-4a_U');
    $data = json_decode($json, true);

    if (isset($data['values'])) {
        $values = $data['values'];

        // Check and update existing rows in the database
        $selectStmt = $conn->prepare("SELECT col8 FROM anuncios");
        $selectStmt->execute();
        $existingCol8Values = $selectStmt->fetchAll(PDO::FETCH_COLUMN);

        // Loop through existing rows in the database
        foreach ($existingCol8Values as $existingCol8) {
            // Check if the col8 value from the database is not found in the Google Sheets
            if (!in_array($existingCol8, array_column($values, 7))) {
                // Delete the row from the database
                $deleteStmt = $conn->prepare("DELETE FROM anuncios WHERE col8 = :col8");
                $deleteStmt->bindParam(':col8', $existingCol8);
                $deleteStmt->execute();
            }
        }

        // Loop through the data and insert into the database
        foreach ($values as $row) {
            // Check if col8 value already exists in the database
            $existingStmt = $conn->prepare("SELECT COUNT(*) FROM anuncios WHERE col8 = :col8");
            $existingStmt->bindParam(':col8', $row[7]);
            $existingStmt->execute();
            $count = $existingStmt->fetchColumn();

            if ($count == 0) {
                $insertStmt = $conn->prepare("INSERT INTO anuncios (col1, col2, col3, col4, col5, col6, col7, col8) VALUES (:col1, :col2, :col3, :col4, :col5, :col6, :col7, :col8)");
                $insertStmt->bindParam(':col1', $row[0]);
                $insertStmt->bindParam(':col2', $row[1]);
                $insertStmt->bindParam(':col3', $row[2]);
                $insertStmt->bindParam(':col4', $row[3]);
                $insertStmt->bindParam(':col5', $row[4]);
                $insertStmt->bindParam(':col6', $row[5]);
                $insertStmt->bindParam(':col7', $row[6]);
                $insertStmt->bindParam(':col8', $row[7]);

                $insertStmt->execute();
            }
        }

        // Fetch data from the database
        $selectStmt = $conn->prepare("SELECT * FROM anuncios");
        $selectStmt->execute();
        $result = $selectStmt->fetchAll(PDO::FETCH_ASSOC);

        // Send the data as JSON
        header('Content-Type: application/json');
        echo json_encode($result);

    } else {
        echo "No data found in the Google Sheets.";
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>