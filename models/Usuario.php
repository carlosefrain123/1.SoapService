<?php
    // La clase Usuario "hereda" de Conectar, por lo que puede usar conexion() y set_names()
    class Usuario extends Conectar {

        // Método para insertar un nuevo usuario/refugiado en la base de datos
        public function insert_usuario($usu_nom, $usu_ape, $usu_correo){

            // Abre la conexión a la base de datos (heredada de Conectar)
            $conectar = parent::conexion();

            // Configura la codificación de caracteres a UTF-8
            parent::set_names();

            // Plantilla de la consulta SQL con placeholders (?) para evitar inyección SQL
            // usu_id = NULL (autoincremental), est = '1' (activo) por defecto
            $sql = "INSERT INTO tm_usuario (usu_id,usu_nom,usu_ape,usu_correo,est) VALUES (NULL,?,?,?,'1');";

            // Prepara la consulta (la "redacta" sin ejecutarla aún)
            $stmt = $conectar->prepare($sql);

            // Reemplaza el primer ? con el nombre
            $stmt->bindValue(1, $usu_nom);
            // Reemplaza el segundo ? con el apellido
            $stmt->bindValue(2, $usu_ape);
            // Reemplaza el tercer ? con el correo
            $stmt->bindValue(3, $usu_correo);

            // Ejecuta la consulta: AQUÍ se guarda de verdad en la base de datos
            $stmt->execute();
        }
    }
?>