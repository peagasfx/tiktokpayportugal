<?php
// --- CONFIGURAÇÕES ---
$config = [
    'utmify_token'   => 'DnovaZ75b6HfZSPz7gWp5vlWJPfm2lkUtYZv', // Insira seu token Utmify
    'cooud_token'    => 'orbit_at_xBS9HAaps30EIHMRHJXNEj5-Wz7NN9v16DAzRQ5V8kU',
    'cooud_product'  => '01KKY6D35WY9V38PY68Q0PRKTS',
    'waymb_id'       => 'carloseduardo66699_98cdfe91',
    'waymb_secret'   => 'c38d3914-47d1-4221-b82a-2291dc976d6c',
    'waymb_email'    => 'carloseduardo66699@gmail.com'
];

$data = $_POST;
$orderId = "ORD-" . time();

// --- FUNÇÃO DE DISPARO API ---
function callCooud($url, $token, $payload) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload)); // Cooud aceita form_params ou JSON, vamos de URL encoded para evitar erro de parser
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $token,
        'Content-Type: application/x-www-form-urlencoded'
    ]);
    $res = curl_exec($ch);
    curl_close($ch);
    return json_decode($res, true);
}

// --- 1. CARTÃO DE CRÉDITO (COOUD) ---
if ($data['payment_method'] === 'credit_card') {
    
    $payload = [
        "success_url" => "https://seusite.com/sucesso.php?id=" . $orderId,
        "cancel_url"  => "https://seusite.com/index.php",
        "mode"        => "payment",
        "line_items"  => [
            [
                "price"    => $config['cooud_price_id'],
                "quantity" => 1
            ]
        ],
        "customer_email" => $data['email'],
        "metadata" => [
            "order_id" => $orderId,
            "utm_source" => $data['utm_source'] ?? ""
        ]
    ];

    // Endpoint oficial da documentação de Checkout Sessions
    $res = callCooud('https://api.cooud.com/v1/checkout/sessions', $config['cooud_token'], $payload);

    if (isset($res['url'])) {
        header("Location: " . $res['url']);
        exit();
    } else {
        echo "ERRO COOUD: " . ($res['error']['message'] ?? "Verifique se o ID do preço está correto no painel.");
        print_r($res); // Debug para você ver o retorno real
        exit();
    }

// --- 2. MB WAY / MULTIBANCO (WAYMB) ---
} else {
    $waymbPayload = [
        "client_id"     => $config['waymb_id'],
        "client_secret" => $config['waymb_secret'],
        "account_email" => $config['waymb_email'],
        "amount"        => 12.97,
        "method"        => $data['payment_method'],
        "payer"         => [
            "email"    => $data['email'],
            "name"     => $data['name'],
            "document" => $data['document'],
            "phone"    => $data['phone']
        ],
        "callbackUrl"   => "https://seusite.com/webhook.php"
    ];

    $ch = curl_init('https://api.waymb.com/transactions/create');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($waymbPayload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $resWay = json_decode(curl_exec($ch), true);

    if ($resWay['statusCode'] == 200) {
        $urlParams = http_build_query([
            'method' => $data['payment_method'],
            'ent'    => $resWay['referenceData']['entity'] ?? '',
            'ref'    => $resWay['referenceData']['reference'] ?? '',
            'id'     => $resWay['id']
        ]);
        header("Location: success.php?" . $urlParams);
    } else {
        echo "ERRO WAYMB: " . $resWay['message'];
    }
}