<?php

    class RepositorioLibrosPdo extends RepositorioPdo {

        #[Override]
        public function __construct(PDO $pdo) {
            parent::__construct($pdo, 'libros');
        }

        #[Override]
        protected function crearEntidad(array $datos): Entidad {
            return Libro::fromArray($datos);
        }

        public function buscarPorTexto (string $texto) : array {
            $texto = trim($texto);
            if ($texto === '') {
                return $this->todos();
            }

            $consulta = $this->pdo->prepare("SELECT * FROM libros WHERE titulo LIKE :texto1 OR autor LIKE :texto2 ORDER BY id");
            $consulta->execute([
                'texto1' => "%$texto%",
                'texto2' => "%$texto%",
            ]);

            $libro = [];
            foreach ($consulta->fetchAll() as $fila) {
                $libros[] = $this->crearEntidad($fila);
            }

            return $libros;
        }

    }

    class RepositorioSociosPdo extends RepositorioPdo {

        #[Override]
        public function __construct(PDO $pdo)
        {
            return parent::__construct($pdo, 'socios');
        }

        #[Override]
        protected function crearEntidad(array $datos): Entidad {
            return Socio::fromArray($datos);
        }
    }

    class RepositorioPrestamosPdo extends RepositorioPdo {

        #[Override]
        public function __construct(PDO $pdo) {
            parent::__construct($pdo, "prestamos");
        }

        #[Override]
        protected function crearEntidad(array $datos): Entidad {
            return Prestamo::fromArray($datos);
        }
       

    }

?>