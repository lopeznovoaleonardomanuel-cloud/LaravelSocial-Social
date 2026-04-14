<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pro </title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #1f293a;
        }

        /* --- ESTILOS DE LA ANIMACIÓN (FALTABAN) --- */
        .container {
            position: relative;
            width: 256px;
            height: 256px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container span {
            position: absolute;
            left: 250px; /* Ajusta la distancia del centro */
            width: 32px;
            height: 6px;
            background: #2c4766;
            border-radius: 8px;
            transform-origin: -100px; /* Esto crea el radio del círculo */
            transform: scale(2.2) rotate(calc(var(--i) * (360deg / 50)));
            animation: animateBlink 3s linear infinite;
            animation-delay: calc(var(--i) * (3s / 50));
        }

        @keyframes animateBlink {
            0% {
                background: #0ef;
                box-shadow: 0 0 10px #0ef, 0 0 20px #0ef;
            }
            25% {
                background: #2c4766;
                box-shadow: none;
            }
        }

        /* --- ESTILOS DEL LOGIN --- */
        .login-box {
            position: absolute; /* Cambiado a absolute para que flote sobre la animación */
            width: 400px;
            padding: 40px;
            background: #1c2733;
            border-radius: 20px;
            box-shadow: 0 15px 25px rgba(0,0,0,.6);
            border: 1px solid rgba(14, 239, 255, 0.1);
            z-index: 10; /* Asegura que esté por encima de los spans */
        }

        h2 {
            margin-bottom: 30px;
            color: #0ef;
            text-align: center;
            font-size: 2em;
        }

        .input-box {
            position: relative;
            width: 100%;
            margin-bottom: 25px;
        }

        .input-box input {
            width: 100%;
            padding: 10px 20px;
            font-size: 16px;
            color: #fff;
            background: transparent;
            border: 2px solid #2c4766;
            outline: none;
            border-radius: 40px;
            transition: .5s;
        }

        .input-box label {
            position: absolute;
            top: 50%;
            left: 20px;
            transform: translateY(-50%);
            color: #fff;
            font-size: 1em;
            pointer-events: none;
            transition: .5s;
        }

        .input-box input:focus ~ label,
        .input-box input:valid ~ label {
            top: -10px;
            left: 20px;
            font-size: 12px;
            color: #0ef;
            background: #1c2733;
            padding: 0 10px;
        }

        .input-box input:focus {
            border-color: #0ef;
        }

        .forgot-pass {
            margin: -15px 0 20px;
            text-align: right;
        }

        .forgot-pass a {
            color: #fff;
            font-size: 13px;
            text-decoration: none;
        }

        .forgot-pass a:hover {
            text-decoration: underline;
            color: #0ef;
        }

        .btn {
            width: 100%;
            height: 45px;
            background: #0ef;
            border: none;
            outline: none;
            border-radius: 40px;
            cursor: pointer;
            font-size: 1em;
            color: #1f293a;
            font-weight: 600;
            transition: .3s;
        }

        .btn:hover {
            box-shadow: 0 0 15px #0ef;
        }

        .signup-link {
            margin: 20px 0 10px;
            text-align: center;
            font-size: 14px;
            color: #fff;
        }

        .signup-link a {
            color: #0ef;
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="login-box">
      <div class="login-box">
    <form action="#">
        <h2>Login</h2>
        
        <div class="input-box">
            <input type="email" required>
            <label>Email</label>
        </div>
        
        <div class="input-box">
            <input type="password" required>
            <label>Password</label>
        </div>
        
        <div class="forgot-pass">
            <a href="#">¿Olvidaste tu contraseña?</a>
        </div>
        
        <a href="/auth/google/redirect" class="btn" style="text-decoration:none; display:flex; align-items:center; justify-content:center; background:#fff; color:#1f293a; margin-bottom:15px;">
            <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg" style="width:18px; margin-right:10px;">
            Entrar con Google
        </a>

        <button type="submit" class="btn">Ingresar</button>

        <div class="signup-link">
            <p>¿No tienes cuenta? <a href="#">Registrarse</a></p>
        </div>
    </form>
</div>

    <span style="--i:0;"></span>
    <span style="--i:1;"></span>
    <span style="--i:2;"></span>
    <span style="--i:3;"></span>
    <span style="--i:4;"></span>
    <span style="--i:5;"></span>
    <span style="--i:6;"></span>
    <span style="--i:7;"></span>
    <span style="--i:8;"></span>
    <span style="--i:9;"></span>
    <span style="--i:10;"></span>
    <span style="--i:11;"></span>
    <span style="--i:12;"></span>
    <span style="--i:13;"></span>
    <span style="--i:14;"></span>
    <span style="--i:15;"></span>
    <span style="--i:16;"></span>
    <span style="--i:17;"></span>
    <span style="--i:18;"></span>
    <span style="--i:19;"></span>
    <span style="--i:20;"></span>
    <span style="--i:21;"></span>
    <span style="--i:22;"></span>
    <span style="--i:23;"></span>
    <span style="--i:24;"></span>
    <span style="--i:25;"></span>
    <span style="--i:26;"></span>
    <span style="--i:27;"></span>
    <span style="--i:28;"></span>
    <span style="--i:29;"></span>
    <span style="--i:30;"></span>
    <span style="--i:31;"></span>
    <span style="--i:32;"></span>
    <span style="--i:33;"></span>
    <span style="--i:34;"></span>
    <span style="--i:35;"></span>
    <span style="--i:36;"></span>
    <span style="--i:37;"></span>
    <span style="--i:38;"></span>
    <span style="--i:39;"></span>
    <span style="--i:40;"></span>
    <span style="--i:41;"></span>
    <span style="--i:42;"></span>
    <span style="--i:43;"></span>
    <span style="--i:44;"></span>
    <span style="--i:45;"></span>
    <span style="--i:46;"></span>
    <span style="--i:47;"></span>
    <span style="--i:48;"></span>
    <span style="--i:49;"></span>
</div>

</body>
</html>