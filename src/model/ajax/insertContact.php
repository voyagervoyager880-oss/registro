<?php
require_once __DIR__ . '/../Contactos.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        isset($_POST['nombres'], $_POST['apellidos'], $_POST['telefono'], $_POST['email'], $_POST['dui'], $_FILES['dui-documento'])
    ) {
        $archivo = $_FILES['dui-documento'];

        // 1. Validar que el archivo se subió sin errores antes de analizarlo
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            echo "Error al subir el archivo. Código de error: " . $archivo['error'];
            exit;
        }

        // 2. Validar que sea realmente un PDF
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $tipoReal = finfo_file($finfo, $archivo['tmp_name']);
        finfo_close($finfo);

        if ($tipoReal !== 'application/pdf') {
            echo "Error: El archivo subido no es un PDF válido.";
            exit;
        }

        // 3. Guardar con nombre único (ej. dui_00000000-0_674d1a.pdf) para evitar sobrescrituras
        $duiLimpio = preg_replace('/[^0-9\-]/', '', $_POST['dui']);
        $nombreArchivo = 'dui_' . $duiLimpio . '_' . uniqid() . '.pdf';
        $rutaDestino = __DIR__ . '/' . $nombreArchivo;

        if (!move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
            echo "Error al guardar el archivo. Revisa los permisos de escritura de la carpeta.";
            exit;
        }

        // 4. Instanciar respetando el orden: ($id, $nombres, $apellidos, $telefono, $email, $estado, $dui)
        $contact = new Contactos(
            null,
            trim($_POST['nombres']),
            trim($_POST['apellidos']),
            trim($_POST['telefono']),
            trim($_POST['email']),
            0,
            trim($_POST['dui'])
        );

        if ($contact->addContacto()) {
            echo 'Datos de la solicitud almacenados, muchas gracias.';
        } else {
            // Opcional: borrar el PDF si falló el guardado en BD para no dejar archivos huérfanos
            @unlink($rutaDestino);
            echo 'Error en la solicitud, intente de nuevo.';
        }
    } else {
        echo 'Faltan campos obligatorios en el formulario.';
    }
}
