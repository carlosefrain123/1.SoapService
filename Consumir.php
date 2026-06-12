<?php
// Dirección del servicio SOAP (el bunker) al que se conecta, apuntando a su WSDL
$location = "http://localhost/1.SopaService/InsertCategoria.php?wsdl";

// Cuerpo de la petición: el "sobre" XML en formato SOAP Envelope
$request = "
<soapenv:Envelope xmlns:xsi=\"http://www.w3.org/2001/XMLSchema-instance\" xmlns:xsd=\"http://www.w3.org/2001/XMLSchema\" xmlns:soapenv=\"http://schemas.xmlsoap.org/soap/envelope/\" xmlns:ins=\"InsertCategoriaSOAP\">
   <soapenv:Header/>
   <soapenv:Body>
      <ins:InsertCategoriaService soapenv:encodingStyle=\"http://schemas.xmlsoap.org/soap/encoding/\">
         <InsertCategoria xsi:type=\"ins:InsertCategoria\">
            <!-- Los 3 campos pueden ir en cualquier orden -->
            <usu_nom xsi:type=\"xsd:string\">usua</usu_nom>          
            <usu_ape xsi:type=\"xsd:string\">rio3</usu_ape>          
            <usu_correo xsi:type=\"xsd:string\">usua3@gmail.com</usu_correo> 
         </InsertCategoria>
      </ins:InsertCategoriaService>
   </soapenv:Body>
</soapenv:Envelope>
";

// Muestra en pantalla la petición que se va a enviar (para depuración)
print("Resquest : <br>");
print("<pre>" . htmlentities($request) . "</pre>");

// Nombre de la acción/operación SOAP que se está invocando
$action = "InsertCategoriaService";

// Cabeceras HTTP necesarias para que el servidor entienda la petición SOAP
$headers = [
    'Method: POST',                          // Método HTTP
    'Connection: Keep-Alive',                // Mantiene la conexión abierta
    'User-Agent: PHP-SOAP-CURL',             // Identifica al cliente
    'Content-Type: text/xml; charset=utf-8', // El contenido enviado es XML
    'SOAPAction: InsertCategoriaService',    // Indica qué operación SOAP se invoca
];

// Inicializa una sesión cURL apuntando a la URL del servicio
$ch = curl_init($location);

// Indica que la respuesta debe devolverse como string (no imprimirse directo)
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Asigna las cabeceras HTTP definidas arriba
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

// Indica que la petición será de tipo POST
curl_setopt($ch, CURLOPT_POST, true);

// Define el cuerpo del POST: el XML SOAP que armamos en $request
curl_setopt($ch, CURLOPT_POSTFIELDS, $request);

// Fuerza el uso de HTTP/1.1
curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);

// Ejecuta la petición (envía la carta) y guarda la respuesta del servidor
$response = curl_exec($ch);

// Captura el código de error de cURL (0 = sin errores de conexión)
$err_status = curl_errno($ch);

// Muestra la respuesta cruda recibida del servicio SOAP
print("Resquest : <br>");
print("<pre>" . $response . "</pre>");
?>