<?php
include_once '../Contactos.php';

if (isset($_POST)){
  if (isset($_POST['nombres']) && isset($_POST['apellidos']) && isset($_POST['telefono']) && isset($_POST['email']) && isset($_POST['dui']) && isset($_FILES['dui-documento'])){
    $archivo = $_FILES['dui-documento'];

    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        echo("Error al subir el archivo. Código de error: " . $archivo['error']);
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $tipoReal = finfo_file($finfo, $archivo['tmp_name']);
    finfo_close($finfo);

    if ($tipoReal !== 'application/pdf') {
        echo("Error: El archivo subido no es un PDF válido.");
    }

    $nombreLimpio = basename($archivo['name']);
    $rutaDestino = __DIR__ . '/' . $nombreLimpio;

    if (move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
        echo "Archivo guardado correctamente como: " . htmlspecialchars($nombreLimpio);
    } else {
        echo "Error al guardar el archivo. Revisa los permisos de escritura de la carpeta.";
    }
    
    $contact = new Contactos(null, $_POST['nombres'], $_POST['apellidos'], $_POST['telefono'], $_POST['email'], $_POST['dui']);
    if ($reg = $contact->addContacto()){
        echo 'Datos de la solucitud almacenados, muchas gracias.';
    } else {
        echo 'Error en la solicitud, intente de nuevo.';
      }
    }
}

?>
