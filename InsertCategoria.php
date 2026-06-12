<?php
// Ruta de la clase econea/nusoap (librería para crear servicios SOAP en PHP)
require_once "vendor/econea/nusoap/src/nusoap.php";

// Nombre/identificador del namespace del servicio (debe ser único)
$namespace = "InsertCategoriaSOAP";

// Crea el objeto servidor SOAP
$server = new soap_server();

// Configura el WSDL: nombre del servicio + namespace
$server->configureWSDL("InsertCategoria", $namespace);

// Define el namespace objetivo del esquema XML
$server->wsdl->schemaTargetNamespace = $namespace;

// Estructura de datos de ENTRADA del servicio (parámetros que recibe)
$server->wsdl->addComplexType(
    'InsertCategoria',   // Nombre del tipo
    'complexType',       // Es un tipo complejo (estructura con varios campos)
    'struct',            // Se comporta como un struct/objeto
    'all',               // Todos los campos son obligatorios y sin orden fijo
    '',                  // Sin tipo base adicional
    array(
        'usu_nom'    => array('name' => 'usu_nom', 'type' => 'xsd:string'),    // Nombre del usuario
        'usu_ape'    => array('name' => 'usu_ape', 'type' => 'xsd:string'),    // Apellido del usuario
        'usu_correo' => array('name' => 'usu_correo', 'type' => 'xsd:string'), // Correo del usuario
    )
);

// Estructura de datos de SALIDA (lo que devuelve el servicio)
$server->wsdl->addComplexType(
    'response',
    'complexType',
    'struct',
    'all',
    '',
    array(
        'Resultado' => array('name' => 'Resultado', 'type' => 'xsd:boolean'), // true/false
    )
);

// Registra el método/operación del servicio SOAP
$server->register(
    "InsertCategoriaService",                       // Nombre de la función PHP que ejecuta la lógica
    array("InsertCategoria" => "tns:InsertCategoria"), // Tipo de entrada esperado
    array("InsertCategoria" => "tns:response"),       // Tipo de salida devuelto
    $namespace,                                     // Namespace del servicio
    false,                                           // SOAPAction (false = automático)
    "rpc",                                           // Estilo de mensaje SOAP: RPC
    "encoded",                                       // Uso de codificación SOAP encoded
    "Inserta una categoria"                          // Descripción del servicio (aparece en el WSDL)
);

// Función que ejecuta la lógica del servicio cuando se invoca "InsertCategoriaService"
function InsertCategoriaService($request){
    // Aquí debería ir la lógica real (ej. insertar en base de datos)
    // De momento solo retorna un resultado fijo en true
    return array(
        "Resultado" => true
    );
}

// Captura el contenido crudo (XML SOAP) enviado por el cliente vía POST
$POST_DATA = file_get_contents("php://input");

// Procesa la petición SOAP y genera/envía la respuesta correspondiente
$server->service($POST_DATA);

// Finaliza la ejecución del script
exit();
?>