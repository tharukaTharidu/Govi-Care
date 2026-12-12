
<?php

session_start();

require_once __DIR__ . "/config.php";

header("Content-Type: application/json; charset=UTF-8");

$uploadDir = dirname(__DIR__) . "/uploads/";

// JSON response
function sendResponse($data, $status = 200) {
    http_response_code($status);

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    exit;
}

// Check login session
if (!isset($_SESSION["user_id"])) {
    sendResponse([
        "success" => false,
        "error" => "Please login to access history"
    ], 401);
}

// Logged-in user ID
$userId = (int) $_SESSION["user_id"];

// GET - Load logged-in user's history
if ($_SERVER["REQUEST_METHOD"] === "GET") {

    try {

        $stmt = $pdo->prepare("
            SELECT *
            FROM scans
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT 30
        ");

        $stmt->execute([$userId]);

        $scans = $stmt->fetchAll(PDO::FETCH_ASSOC);

        sendResponse([
            "success" => true,
            "data" => $scans
        ]);

    } catch (PDOException $e) {

        error_log("History load error: " . $e->getMessage());

        sendResponse([
            "success" => false,
            "error" => "Unable to load history"
        ], 500);
    }
}

// DELETE - Remove logged-in user's history
if ($_SERVER["REQUEST_METHOD"] === "DELETE") {

    try {

        // Delete all history of current user
        if (isset($_GET["all"]) && $_GET["all"] === "1") {

            // Get only current user's images
            $stmt = $pdo->prepare("
                SELECT image_path
                FROM scans
                WHERE user_id = ?
            ");

            $stmt->execute([$userId]);

            $images = $stmt->fetchAll(PDO::FETCH_COLUMN);

            // Delete only current user's records
            $stmt = $pdo->prepare("
                DELETE FROM scans
                WHERE user_id = ?
            ");

            $stmt->execute([$userId]);

            // Delete corresponding images
            foreach ($images as $image) {

                $path = $uploadDir . basename($image);

                if (is_file($path)) {
                    @unlink($path);
                }
            }

            sendResponse([
                "success" => true,
                "message" => "Your history deleted successfully"
            ]);
        }

        // Delete one scan belonging to current user
        $id = filter_input(
            INPUT_GET,
            "id",
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {

            sendResponse([
                "success" => false,
                "error" => "Invalid scan ID"
            ], 400);
        }

        // Find image only if scan belongs to current user
        $stmt = $pdo->prepare("
            SELECT image_path
            FROM scans
            WHERE id = ?
            AND user_id = ?
            LIMIT 1
        ");

        $stmt->execute([
            $id,
            $userId
        ]);

        $image = $stmt->fetchColumn();

        if ($image === false) {

            sendResponse([
                "success" => false,
                "error" => "Scan not found"
            ], 404);
        }

        // Delete only that user's scan
        $stmt = $pdo->prepare("
            DELETE FROM scans
            WHERE id = ?
            AND user_id = ?
        ");

        $stmt->execute([
            $id,
            $userId
        ]);

        // Delete corresponding image
        $path = $uploadDir . basename($image);

        if (is_file($path)) {
            @unlink($path);
        }

        sendResponse([
            "success" => true,
            "message" => "Scan deleted successfully"
        ]);

    } catch (PDOException $e) {

        error_log("History delete error: " . $e->getMessage());

        sendResponse([
            "success" => false,
            "error" => "Unable to delete history"
        ], 500);
    }
}

// Other methods
sendResponse([
    "success" => false,
    "error" => "Method not allowed"
], 405);

?>
