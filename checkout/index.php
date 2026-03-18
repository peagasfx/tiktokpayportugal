<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Seguro | Verificação de Identidade</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="checkout.css">
</head>
<body>

<div class="checkout-container">
    <div class="checkout-header">
        <p>Resumo da Encomenda</p>
        <div class="amount">€12,97</div>
        <span class="badge">Pagamento Seguro</span>
    </div>

    <form action="gateway.php" method="POST" id="form-checkout">
        <div class="checkout-content">
            
            <div class="step-title">1. Dados de Faturação</div>
            <input type="text" name="name" placeholder="Nome Completo" required class="input-field">
            <input type="email" name="email" placeholder="E-mail para receber o comprovativo" required class="input-field">
            
            <div class="input-row">
                <input type="text" name="document" placeholder="NIF (Portugal)" required class="input-field">
                <input type="tel" name="phone" placeholder="Telemóvel (Ex: 912...)" required class="input-field">
            </div>

            <div class="step-title" style="margin-top: 20px;">2. Método de Pagamento</div>
            <div class="payment-grid">
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="credit_card" checked>
                    <div class="option-content">
                        <span class="icon">💳</span>
                        <span>Cartão</span>
                    </div>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="mbway">
                    <div class="option-content">
                        <span class="icon">📱</span>
                        <span>MB WAY</span>
                    </div>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="multibanco">
                    <div class="option-content">
                        <span class="icon">🏦</span>
                        <span>Ref. MB</span>
                    </div>
                </label>
            </div>

            <input type="hidden" name="utm_source" id="utm_source">
            <input type="hidden" name="utm_campaign" id="utm_campaign">
            <input type="hidden" name="order_id" value="<?php echo 'ORD' . time(); ?>">

            <button type="submit" class="btn-submit">Pagar Agora</button>

            <div class="security-info">
                🔒 Encriptação SSL de 256 bits. Processado por Cooud & WayMB.
            </div>
        </div>
    </form>
</div>

<script>
    // Captura automática de UTMs da URL para enviar à Utmify
    const urlParams = new URLSearchParams(window.location.search);
    document.getElementById('utm_source').value = urlParams.get('utm_source') || '';
    document.getElementById('utm_campaign').value = urlParams.get('utm_campaign') || '';

    // Feedback visual ao clicar
    document.getElementById('form-checkout').onsubmit = function() {
        const btn = document.querySelector('.btn-submit');
        btn.innerHTML = "A processar...";
        btn.style.opacity = "0.7";
        btn.style.pointerEvents = "none";
    };
</script>

</body>
</html>