<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Escáner de Fidelidad</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://unpkg.com/html5-qrcode" defer></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #111827;
            color: white;
            text-align: center;
            padding: 20px;
        }

        #reader {
            width: 320px;
            margin: auto;
        }

        .resultado {
            margin-top: 20px;
            padding: 15px;
            border-radius: 10px;
            background: #1f2937;
        }

        .ok { color: #22c55e; }
        .error { color: #ef4444; }
    </style>
</head>
<body>

<h1>☕ Escanear Cliente</h1>

<div id="reader"></div>

<div id="resultado" class="resultado">
    Esperando escaneo…
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {

    function registrarCompra(qrToken) {
        fetch("/api/fidelidad/registrar-compra", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify({
                qr_token: qrToken
            })
        })
        .then(res => res.json())
        .then(data => {
            document.getElementById("resultado").innerHTML = `
                <div class="ok">
                    ✅ ${data.mensaje}<br>
                    Cliente: ${data.cliente}<br>
                    Progreso: ${data.compras_ciclo}/7<br>
                    Cafés gratis: ${data.recompensas_disponibles}
                </div>
            `;
        })
        .catch(() => {
            document.getElementById("resultado").innerHTML = `
                <div class="error">❌ Error al registrar compra</div>
            `;
        });
    }

    function onScanSuccess(decodedText) {
        registrarCompra(decodedText);
    }

    const html5QrCode = new Html5Qrcode("reader");

    Html5Qrcode.getCameras().then(cameras => {
        if (cameras.length) {
            html5QrCode.start(
                cameras[0].id,
                { fps: 10, qrbox: 250 },
                onScanSuccess
            );
        }
    }).catch(err => {
        console.error(err);
    });

});
</script>

</body>
</html>