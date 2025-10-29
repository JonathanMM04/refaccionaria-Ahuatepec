<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - POS Refaccionaria</title>

    <link rel="stylesheet" href="css/botones.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1e3a8a;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }

        .login-container h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .input-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            /* Asegura que el padding no cambie el ancho total */
        }

        .login-button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            /* Color azul, típico para botones primarios */
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }

        .login-button:hover {
            background-color: #0056b3;
        }

        .icon-refaccionaria {
            font-size: 24px;
            margin-bottom: 10px;
            color: #ff5722;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="icon-refaccionaria"></div>

        <h2>Refaccionaria Ahuatepec</h2>

        <form action="php/controlador_iniciar_sesion.php" method="POST">
            <div class="input-group">
                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario"
                    placeholder="Ingresa tu Usuario" required>
            </div>
            <div class="input-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password"
                    placeholder="Ingresa tu contraseña" required>
            </div>
            <input class='btn-login' type="submit" value="Iniciar Sesion"> <br>

        </form>

    </div>

</body>

</html>