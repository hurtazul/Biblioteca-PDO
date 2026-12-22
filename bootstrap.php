<?php

    // Cargar de clases. El orden importa: Lo que otras clases necesitan.
    require_once __DIR__ . '/src/excepciones.php';
    require_once __DIR__ . '/src/Entidad.php';
    require_once __DIR__ . '/src/Libro.php';
    require_once __DIR__ . '/src/Socio.php';
    require_once __DIR__ . '/src/Prestamo.php';
    require_once __DIR__ . '/src/Repositorio.php';
    require_once __DIR__ . '/src/Conexion.php';
    require_once __DIR__ . '/src/RepositorioPdo.php';
    require_once __DIR__ . '/src/RepositoriosPdo.php';
    // require_once __DIR__ . '/src/RepositorioJson.php';
    // require_once __DIR__ . '/src/RepositoriosConcretos.php';
    require_once __DIR__ . '/src/Biblioteca.php';
  
    
    // Último recurso: cualquier excepción no captura por nosotros muestra 
    // un mensaje limpio.
    set_exception_handler(
        function (Throwable $e) {
            "http_response_code(500)";
            echo "<p class='error'>Error de la aplicación: " . e($e->getMessage()) . "</p>";
        }
    );

    // Objetos compartidos por todas las páginas.
    $pdo = Conexion::obtener();
    $repoLibros = new RepositorioLibrosPdo($pdo);
    $repoSocios = new RepositorioSociosPdo($pdo);
    $repoPrestamos = new RepositorioPrestamosPdo($pdo);
    $biblioteca = new Biblioteca($repoLibros, $repoSocios, $repoPrestamos);

    // Escapa texto antes de mostrarlo en HTML (evita la inyeccion de código)
    function e(string $texto):string {
        return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
    }
?>