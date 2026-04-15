<?php
require_once __DIR__ . '/config.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = getDB();
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// ── /api/settings/store-status ──────────────────────────────
if (strpos($uri, 'store-status') !== false) {
    if ($method === 'GET') {
        $result = $db->query("SELECT value FROM papwens_settings WHERE `key`='store_status' LIMIT 1");
        $row = $result->fetch_assoc();
        sendJSON(['status' => isset($row['value']) ? $row['value'] : 'open']);
    } elseif ($method === 'PUT') {
        $body = getBody();
        $status = (isset($body['status']) && in_array($body['status'], ['open', 'close'])) ? $body['status'] : 'open';
        $db->query("INSERT INTO papwens_settings (`key`, value) VALUES ('store_status', '$status') ON DUPLICATE KEY UPDATE value='$status'");
        sendJSON(['success' => true, 'status' => $status]);
    }
    sendJSON(['error' => 'Method not allowed'], 405);
}

// ── /api/settings/contact ───────────────────────────────────
if (strpos($uri, 'contact') !== false) {
    if ($method === 'GET') {
        $result = $db->query("SELECT * FROM papwens_contacts WHERE id=1 LIMIT 1");
        $row = $result->fetch_assoc();
        if (!$row) {
            sendJSON([
                'address' => 'Jl. Katamso No.31, Bandung, Jawa Barat 40132',
                'whatsapp' => '6281323331212',
                'email' => 'hello@papwens.com',
                'mapsEmbed' => '',
                'socialMedia' => [
                    ['id' => '1', 'platform' => 'Instagram', 'url' => 'https://www.instagram.com/papwens/'],
                    ['id' => '2', 'platform' => 'Facebook', 'url' => ''],
                ]
            ]);
        }
        $socialMedia = isset($row['social_media']) ? json_decode($row['social_media'], true) : [];
        sendJSON([
            'address'     => $row['address'],
            'whatsapp'    => $row['whatsapp'],
            'email'       => $row['email'],
            'mapsEmbed'   => isset($row['maps_embed']) ? $row['maps_embed'] : '',
            'socialMedia' => $socialMedia,
        ]);
    } elseif ($method === 'PUT') {
        $body = getBody();
        $address     = $db->real_escape_string(isset($body['address']) ? $body['address'] : '');
        $whatsapp    = $db->real_escape_string(isset($body['whatsapp']) ? $body['whatsapp'] : '');
        $email       = $db->real_escape_string(isset($body['email']) ? $body['email'] : '');
        $mapsEmbed   = $db->real_escape_string(isset($body['mapsEmbed']) ? $body['mapsEmbed'] : '');
        $socialMedia = $db->real_escape_string(json_encode(isset($body['socialMedia']) ? $body['socialMedia'] : []));

        $check = $db->query("SELECT id FROM papwens_contacts WHERE id=1 LIMIT 1");
        if ($check->num_rows > 0) {
            $db->query("UPDATE papwens_contacts SET address='$address', whatsapp='$whatsapp', email='$email', maps_embed='$mapsEmbed', social_media='$socialMedia' WHERE id=1");
        } else {
            $db->query("INSERT INTO papwens_contacts (id, address, whatsapp, email, maps_embed, social_media) VALUES (1, '$address', '$whatsapp', '$email', '$mapsEmbed', '$socialMedia')");
        }
        sendJSON(['success' => true]);
    }
    sendJSON(['error' => 'Method not allowed'], 405);
}

// ── /api/settings/web ───────────────────────────────────────
if (strpos($uri, 'web') !== false) {
    if ($method === 'GET') {
        $result = $db->query("SELECT value FROM papwens_settings WHERE `key`='web_settings' LIMIT 1");
        $row = $result->fetch_assoc();
        sendJSON($row ? json_decode($row['value'], true) : []);
    } elseif ($method === 'PUT') {
        $body = getBody();
        $value = $db->real_escape_string(json_encode($body));
        $db->query("INSERT INTO papwens_settings (`key`, value) VALUES ('web_settings', '$value') ON DUPLICATE KEY UPDATE value='$value'");
        sendJSON(['success' => true]);
    }
    sendJSON(['error' => 'Method not allowed'], 405);
}

sendJSON(['error' => 'Unknown settings endpoint'], 404);
$db->close();
