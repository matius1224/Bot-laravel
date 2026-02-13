<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detector de Citas</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            margin-top: 50px;
        }
        button {
            background: #ff6600;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
            display: none;
        }
        button:hover {
            background: #ff8533;
        }
    </style>
</head>
<body>

    <h1>🕓 Monitoreo de Citas</h1>
    <p id="estado">Esperando detección...</p>

    <button id="autollenar">🧠 Autollenar y abrir cita</button>

    {{-- <audio id="alertaAudio">
        <source src="https://actions.google.com/sounds/v1/alarms/alarm_clock.ogg" type="audio/ogg">
    </audio> --}}

    <script>
        function verificarEstado() {
            $.get('/estado-alerta', function(data) {
                if (data.estado === 'disponible') {
                    $('#estado').html(`✅ Citas disponibles<br>${data.pagina}<br>${data.fecha}`);
                    // $('#alertaAudio')[0].play();
                    $('#autollenar').fadeIn();
                } else {
                    $('#estado').text('⏳ Sin disponibilidad detectada...');
                    $('#autollenar').hide();
                }
            });
        }

        // Revisar cada 5 segundos
        setInterval(verificarEstado, 5000);
        verificarEstado();
    </script>
</body>
</html>
