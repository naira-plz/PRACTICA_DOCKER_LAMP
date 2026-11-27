
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Servidor LAMP - Naira Pérez</title>
    <link rel="stylesheet" href="/assets/css/bulma.min.css">
</head>

<body>

<section class="hero is-info is-bold">
    <div class="hero-body">
        <div class="container has-text-centered">
            <h1 class="title">Mi servidor LAMP</h1>
            <h2 class="subtitle">
                Infraestructura web desplegada con Docker Compose
            </h2>
            <p>Proyecto realizado por Naira Pérez López</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="columns">

            <div class="column">
                <h3 class="title is-3 has-text-centered">
                    Información del servidor
                </h3>
                <hr>

                <div class="content">
                    <ul>
                        <li>
                            <strong>Servidor web:</strong>
                            <?= htmlspecialchars(apache_get_version()); ?>
                        </li>

                        <li>
                            <strong>Versión PHP:</strong>
                            <?= htmlspecialchars(phpversion()); ?>
                        </li>

                        <li>
                            <strong>Base de datos:</strong>
                            MySQL
                        </li>

                        <li>
                            <strong>Proyecto:</strong>
                            Docker Compose LAMP
                        </li>
                    </ul>
                </div>
            </div>

            <div class="column">
                <h3 class="title is-3 has-text-centered">
                    Conexión a MySQL
                </h3>
                <hr>

                <div class="content">
                    <?php
                    mysqli_report(MYSQLI_REPORT_OFF);

                    $link = mysqli_connect(
                        "database",
                        getenv("MYSQL_USER"),
                        getenv("MYSQL_PASSWORD"),
                        getenv("MYSQL_DATABASE")
                    );

                    if (!$link) {
                        echo '<div class="notification is-danger">';
                        echo 'Error de conexión con MySQL: ';
                        echo htmlspecialchars(mysqli_connect_error());
                        echo '</div>';
                    } else {
                        echo '<div class="notification is-success">';
                        echo 'Conexión con MySQL establecida correctamente.';
                        echo '</div>';

                        echo '<p><strong>Base de datos:</strong> ';
                        echo htmlspecialchars(getenv("MYSQL_DATABASE"));
                        echo '</p>';

                        echo '<p><strong>Versión MySQL:</strong> ';
                        echo htmlspecialchars(mysqli_get_server_info($link));
                        echo '</p>';

                        mysqli_close($link);
                    }
                    ?>
                </div>
            </div>

        </div>

        <div class="has-text-centered">
            <h3 class="title is-4">Herramientas del entorno</h3>
            <a class="button is-info"
               href="/phpinfo.php">Información PHP</a>

            <a class="button is-link"
               href="http://localhost:8082">phpMyAdmin</a>

            <a class="button is-primary"
               href="/test_db.php">Prueba MySQLi</a>

            <a class="button is-success"
               href="/test_db_pdo.php">Prueba PDO</a>
        </div>

    </div>
</section>

<footer class="footer">
    <div class="content has-text-centered">
        <p>
            <strong>Práctica de Sistemas Microinformáticos y Redes</strong>
        </p>
        <p>Despliegue y administración de un servidor LAMP con Docker Compose</p>
        <p>2026 - Naira Pérez López</p>
    </div>
</footer>

</body>
</html>
