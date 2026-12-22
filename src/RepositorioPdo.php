<?php

use function Dom\import_simplexml;

    abstract class RepositorioPdo implements Repositorio {

        protected PDO $pdo;
        private string $tabla;

        public function __construct(PDO $pdo, string $tabla) {
            $this->pdo = $pdo;
            $this->tabla = $tabla;
        }

        abstract protected function crearEntidad(array $datos): Entidad;

        public function todos(): array {
            $consulta = $this->pdo->query("SELECT * FROM ($this->tabla) ORDER BY id");
            $entidades = [];
            foreach ($consulta->fetchAll() as $fila) {
                $entidades[] = $this->crearEntidad($fila);
            }
            return $entidades;
        }

        public function buscar(int $id): Entidad {
            $consulta = $this->pdo->prepare("SELECT * FROM ($this->tabla) WHERE id = :id");
            $consulta->execute(['id'=>$id]);
            $fila = $consulta->fetch();

            if ($fila === false) {
                throw new NoEncontradoException("No existe ningún registro con id $id");
            }
            return $this->crearEntidad($fila);
        }

        #[Override]
        public function guardar(Entidad $entidad): void {

            $datos = $this->prepararDatos($entidad);

            if ($entidad->getId() === null) {
                // Alta: INSERT con las columnas que devuelve toArray().
                unset($datos['id']);
                $columnas = implode(", ", array_keys($datos));
                $marcadores = ":" . implode(', :', array_keys($datos));
                $sql = "INSERT INTO {$this->tabla} ($columnas) VALUES ($marcadores)";
                $this->pdo->prepare($sql)->execute($datos);

                // La base de datos asgina el id (AUTO_IMCREMENT)
                $entidad->setId((int) $this->pdo->lastInsertId());
            } else {
                // Modificación: se comprueba que existe y se hace UPDATE
                $this->buscar($entidad->getId());

                $asignaciones = [];
                foreach (array_keys($datos) as $columna) {
                    if ($columna !== 'id') {
                        $asignaciones[] = "$columna = :$columna";
                    }
                }
                $sql = "UPDATE ($this->tabla) SET " . implode(', ', $asignaciones) . "WHERE id = :id";
                $this->pdo->prepare($sql)->execute($datos);
            }
        }

        #[Override]
        public function eliminar(int $id): void {
            $consulta = $this->pdo->prepare("DELETE FROM ($this->tabla) WHERE id = :id");
            $consulta->execute(['id' => $id]);

            if ($consulta->rowCount() === 0) {
                throw new NoEncontradoException("No existe ningún registro con id $id.");
            }
        }

        private function prepararDatos (Entidad $entidad) : array {
            // Convertir true/false en 1/0 para guardar en la base de datos
            $datos = $entidad->toArray();
            foreach ($datos as $columna => $valor){
                if (is_bool($valor)) {
                    $datos['$columna'] = $valor ? 1 : 0;
                }
            }
            return $datos;
        }

    }
?>