<?php
    class Conexion {

        private const HOST = 'localhost:8889';
        private const BASE_DATOS = 'biblioteca';
        private const USUARIO = 'root';
        private const CLAVE = 'root';

        private static ?PDO $pdo = null;

        public static function obtener() : PDO {
            if(self::$pdo === null) {
                $dsn = "mysql:host=" . self::HOST . ";dbname=" . self::BASE_DATOS . ";charset=utf8mb4";
                self::$pdo = new PDO ($dsn, self::USUARIO, self::CLAVE,[
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            }
            return self::$pdo;
        }
    }
?>