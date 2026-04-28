<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlantCare</title>
</head>

<body>
    <header>

    </header>
    <main>
        <section>
            <form action="../controller/usercontroller.php" autocomplete="on" method="get">
            <form>
                <!--CASILLA NOMBRE USUARIO -->
                <label>
                    Nombre
                </label>
                <input type="text" id="name" name="name" required placeholder="Escribe aqui tu nombre"/>
                <!--CASILLA CORREO USUARIO -->               
                <label>
                    Correo electrónico
                </label>
                <input type="email" id="email" name="email" required placeholder="Escribe tu correo registrado" />
                <!--CASILLA CONTRASEÑA USUARIO // mirar para depende como sea la contraseña, marcar segura poco segura nada segura -->
                <label>
                    Nueva Contraseña
                </label>
                <input type="password" id="password" name="password" required placeholder="Escribe tu contraseña" />
                <!--CASILLA REPETIR CONTRASEÑA (HAY QUE VALIDAR) -->
                <label>
                    Repite tu Contraseña
                </label>
                <input type="passwordRepeat" id="passwordRepeat" name="passwordRepeat" required placeholder="Repite una contraseña" />
                <button type="submit">Iniciar sesión</button>
        </section>
    </main>
</body>

</html>