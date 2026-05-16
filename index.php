<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistema de Acceso</title>

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body{
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fe4ffb, #00f2fe);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .contenedor{
            background: white;
            width: 350px;
            padding: 35px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
        }

        h1{
            color: #d400ff;
            margin-bottom: 25px;
            font-size: 38px;
        }

        input{
            width: 100%;
            padding: 12px;
            border: 2px solid #d07eff;
            border-radius: 10px;
            font-size: 16px;
            margin-bottom: 20px;
            outline: none;
        }

        input:focus{
            border-color: #cc00ff;
        }

        button{
            background: #bb00ff;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover{
            background: #d100c3;
        }

        .resultado{
            margin-top: 25px;
            font-size: 24px;
            font-weight: bold;
            color: #800071;
        }

    </style>
</head>

<body>

    <div class="contenedor">

        <h1>Sistema de Acceso</h1>

        <form method="POST">

            <input 
                type="number" 
                name="edad" 
                placeholder="Escribe tu edad"
                required
            >

            <button type="submit">
                Verificar
            </button>

        </form>

        <div class="resultado">

            <?php

                if($_SERVER["REQUEST_METHOD"] == "POST"){

                    $edad = $_POST["edad"];

                    if($edad >= 18){

                        echo "✅ ¡Bienvenido!";

                    }else{

                        echo "❌ Acceso denegado: Menor de edad";

                    }
                }

            ?>

        </div>

    </div>

</body>
</html>