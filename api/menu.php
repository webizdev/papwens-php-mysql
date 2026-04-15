<?php
require_once __DIR__ . '/config.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();

switch ($method) {
    case 'GET':
        $result = $db->query("SELECT * FROM papwens_menu_items ORDER BY id ASC");
        $items = [];
        while ($row = $result->fetch_assoc()) {
            $row['id'] = (int)$row['id'];
            $row['numeric_price'] = (int)$row['numeric_price'];
            $row['stock'] = (int)$row['stock'];
            $items[] = $row;
        }
        sendJSON($items);
        break;

    case 'POST':
        $body = getBody();
        $name = $db->real_escape_string($body['name'] ?? '');
        $desc = $db->real_escape_string($body['description'] ?? '');
        $price = $db->real_escape_string($body['price'] ?? '');
        $numericPrice = (int)($body['numericPrice'] ?? 0);
        $category = $db->real_escape_string($body['category'] ?? '');
        $image = $db->real_escape_string($body['image'] ?? '');
        $badge = $db->real_escape_string($body['badge'] ?? '');
        $stock = (int)($body['stock'] ?? 100);

        $sql = "INSERT INTO papwens_menu_items (name, description, price, numeric_price, category, image, badge, stock)
                VALUES ('$name', '$desc', '$price', $numericPrice, '$category', '$image', " . ($badge ? "'$badge'" : "NULL") . ", $stock)";
        $db->query($sql);
        sendJSON(['success' => true, 'id' => $db->insert_id]);
        break;

    case 'PUT':
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) sendJSON(['error' => 'ID required'], 400);
        $body = getBody();
        $name = $db->real_escape_string($body['name'] ?? '');
        $desc = $db->real_escape_string($body['description'] ?? '');
        $price = $db->real_escape_string($body['price'] ?? '');
        $numericPrice = (int)($body['numericPrice'] ?? 0);
        $category = $db->real_escape_string($body['category'] ?? '');
        $image = $db->real_escape_string($body['image'] ?? '');
        $badge = $db->real_escape_string($body['badge'] ?? '');
        $stock = (int)($body['stock'] ?? 100);

        $sql = "UPDATE papwens_menu_items SET
                    name='$name', description='$desc', price='$price',
                    numeric_price=$numericPrice, category='$category',
                    image='$image', badge=" . ($badge ? "'$badge'" : "NULL") . ", stock=$stock
                WHERE id=$id";
        $db->query($sql);
        sendJSON(['success' => true]);
        break;

    case 'DELETE':
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) sendJSON(['error' => 'ID required'], 400);
        $db->query("DELETE FROM papwens_menu_items WHERE id=$id");
        sendJSON(['success' => true]);
        break;

    default:
        sendJSON(['error' => 'Method not allowed'], 405);
}
$db->close();
