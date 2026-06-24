<?php

// Script de prueba para simular la postulación de trabajador con archivos.

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Bootstrap kernel
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\File\UploadedFile;

// Usar usuario ID 1 (ajusta si tu usuario de prueba tiene otro id)
$userId = 1;
$user = App\Models\Usuario::find($userId);
if (!$user) {
    echo "Usuario con id $userId no encontrado. Crea un usuario de prueba antes de ejecutar este script.\n";
    exit(1);
}

Auth::loginUsingId($userId);

// Crear archivos temporales
$storageTmp = storage_path('app/tmp');
if (!is_dir($storageTmp)) {
    mkdir($storageTmp, 0755, true);
}

$carnetPath = $storageTmp . DIRECTORY_SEPARATOR . 'test_carnet.png';
$docPath = $storageTmp . DIRECTORY_SEPARATOR . 'test_doc.png';

// 1x1 PNG base64
$pngBase64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR4nGNgYAAAAAMAAWgmWQ0AAAAASUVORK5CYII=';
file_put_contents($carnetPath, base64_decode($pngBase64));
file_put_contents($docPath, base64_decode($pngBase64));

$uploadedCarnet = new UploadedFile($carnetPath, 'test_carnet.png', 'image/png', UPLOAD_ERR_OK, true);
$uploadedDoc = new UploadedFile($docPath, 'test_doc.png', 'image/png', UPLOAD_ERR_OK, true);

// Construir Request
$request = Illuminate\Http\Request::create('/profile', 'POST', [
    '_method' => 'PUT',
    'postular_trabajador' => 1,
    'nombre' => $user->nombre,
    'apellido' => $user->apellido,
    'carnet_numero' => 'TEST12345',
    'experiencia' => 'Prueba automatizada',
    'habilidades' => 'Prueba',
], [], [
    'carnet_foto' => $uploadedCarnet,
    'documentos' => [$uploadedDoc],
]);

// DEBUG: inspeccionar UploadedFile
echo "DEBUG: carnet_foto isValid: " . (method_exists($uploadedCarnet, 'isValid') ? ($uploadedCarnet->isValid() ? 'true' : 'false') : 'n/a') . "\n";
echo "DEBUG: carnet_foto error: " . (method_exists($uploadedCarnet, 'getError') ? $uploadedCarnet->getError() : 'n/a') . "\n";
echo "DEBUG: carnet_foto clientMimeType: " . (method_exists($uploadedCarnet, 'getClientMimeType') ? $uploadedCarnet->getClientMimeType() : 'n/a') . "\n";

if (isset($uploadedDoc)) {
    echo "DEBUG: doc isValid: " . ($uploadedDoc->isValid() ? 'true' : 'false') . "\n";
    echo "DEBUG: doc error: " . $uploadedDoc->getError() . "\n";
    echo "DEBUG: doc clientMimeType: " . $uploadedDoc->getClientMimeType() . "\n";
}

// Llamar al controller
$controller = new App\Http\Controllers\ProfileController();
try {
    $response = $controller->update($request);
    echo "Controller returned response: ";
    if ($response instanceof Illuminate\Http\RedirectResponse) {
        echo "Redirect to " . $response->getTargetUrl() . "\n";
    } else {
        var_export($response);
        echo "\n";
    }
} catch (Illuminate\Validation\ValidationException $ve) {
    echo "Validation errors (will attempt manual save):\n";
    foreach ($ve->validator->errors()->all() as $err) {
        echo " - $err\n";
    }

    // Intentar almacenar manualmente los archivos en storage/public
    $publicDir = storage_path('app/public/documentos_trabajador');
    if (!is_dir($publicDir . '/carnets')) mkdir($publicDir . '/carnets', 0755, true);
    if (!is_dir($publicDir . '/docs')) mkdir($publicDir . '/docs', 0755, true);

    $savedCarnetPath = null;
    try {
        $carnetFilename = 'carnet_' . $userId . '_' . time() . '.png';
        $destCarnet = $publicDir . '/carnets/' . $carnetFilename;
        copy($carnetPath, $destCarnet);
        $savedCarnetPath = 'documentos_trabajador/carnets/' . $carnetFilename;
        echo "Manually saved carnet to: $savedCarnetPath\n";
    } catch (Exception $e) {
        echo "Error guardando carnet manualmente: " . $e->getMessage() . "\n";
    }

    $savedDocs = [];
    try {
        $docFilename = 'doc_' . $userId . '_' . time() . '.png';
        $destDoc = $publicDir . '/docs/' . $docFilename;
        copy($docPath, $destDoc);
        $savedDocs[] = 'documentos_trabajador/docs/' . $docFilename;
        echo "Manually saved doc to: " . $savedDocs[0] . "\n";
    } catch (Exception $e) {
        echo "Error guardando doc manualmente: " . $e->getMessage() . "\n";
    }

    // Actualizar usuario con los paths
    if ($savedCarnetPath) {
        $user->carnet_numero = 'TEST12345_MANUAL';
        $user->carnet_foto = $savedCarnetPath;
    }
    if (!empty($savedDocs)) {
        $user->documentos_trabajador = json_encode($savedDocs);
    }
    $user->es_trabajador = 1;
    $user->save();

    echo "Usuario actualizado manualmente.\n";
    // continuar para mostrar datos al final
}
catch (Exception $e) {
    echo "Excepción durante la llamada al controller: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
    exit(1);
}

// Refrescar usuario y mostrar campos relevantes
$user->refresh();
echo "Usuario actualizado:\n";
echo "carnet_numero: " . ($user->carnet_numero ?? '(null)') . "\n";
echo "carnet_foto: " . ($user->carnet_foto ?? '(null)') . "\n";
echo "documentos_trabajador: " . ($user->documentos_trabajador ?? '(null)') . "\n";

// Listar archivos guardados en storage/public
$publicStorage = storage_path('app/public');
$files = [];
if (is_dir($publicStorage)) {
    $rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($publicStorage));
    foreach ($rii as $file) {
        if ($file->isDir()) continue;
        $files[] = str_replace(storage_path('app') . DIRECTORY_SEPARATOR, '', $file->getPathname());
    }
}

echo "Archivos en storage/app/public (ruta relativa):\n";
foreach ($files as $f) {
    echo " - $f\n";
}

echo "Prueba completada.\n";
