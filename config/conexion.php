<?php
    // Clase base que maneja la conexión a la base de datos
    class Conectar{
        // Propiedad protegida: solo esta clase y sus "hijas" (como Usuario) pueden usarla
        protected $dbh;

        // Método para abrir la conexión a la base de datos
        protected function conexion(){
            try{
                // Crea una conexión PDO a MySQL
                // host: localhost, base de datos: soap, usuario: root, sin contraseña
                $conectar = $this->dbh = new PDO("mysql:host=127.0.0.1;port=3305;dbname=soap", "root", "");
                return $conectar;
            }catch(Exception $e){
                // Si falla la conexión, muestra el error y detiene el script
                print "¡Error!: " . $e->getMessage() . "<br/>";
                die();
            }
        }

        // Configura el set de caracteres a UTF-8 (para tildes, ñ, etc.)
        public function set_names(){
            return $this->dbh->query("SET NAMES 'utf8'");
        }
    }
?>