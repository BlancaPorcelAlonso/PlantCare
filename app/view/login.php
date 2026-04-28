<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../public/assets/css/layout.css">
    <title>Iniciar sesión</title>
</head>
<body>
<div class="main-wrapper">
    <?php include 'layouts/siderbar.php'; ?>

    <main class="content">
        <section class="login-section">
            <form class="login-form" method="POST" action="">
                
                <h1>Iniciar sesión</h1>

                <label for="email">Correo electrónico</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    required 
                    placeholder="Escribe tu correo registrado"
                >

                <label for="password">Contraseña</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required 
                    placeholder="Escribe tu contraseña"
                >

                <button type="submit">Iniciar sesión</button>

            </form>
        </section>
    </main>
</div> 
</body>
</html>