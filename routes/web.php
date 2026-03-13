<?php

use App\Http\Controllers\RegPointEr26Controller;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampamentoController;
use App\Http\Controllers\LoginLogController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MensuraCocaController;
use App\Http\Controllers\UbicacionMensuraController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/mensuras/yungas', [MensuraCocaController::class, 'yungas'])->name('mensuras.yungas');
    Route::get('/mensuras/tropico', [MensuraCocaController::class, 'tropico'])->name('mensuras.tropico');
    Route::post('/mensuras/massive', [MensuraCocaController::class, 'storeMassive'])->name('mensuras.store_massive');
    Route::put('/mensuras/{id}', [MensuraCocaController::class, 'update'])->name('mensuras.update');
    Route::delete('/mensuras/{id}', [MensuraCocaController::class, 'destroy'])->name('mensuras.destroy');
    Route::post('/mensuras', [MensuraCocaController::class, 'store'])->name('mensuras.store');

    Route::resource('config-ubicaciones', UbicacionMensuraController::class)->names('ubicaciones-mensura');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Rutas de recuperación de contraseña
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->middleware('guest')->name('password.request');

Route::post('/forgot-password', [App\Http\Controllers\AuthController::class, 'sendResetLinkEmail'])
    ->middleware('guest')
    ->name('password.email');

Route::get('/reset-password/{token}', function ($token) {
    return view('auth.reset-password', ['token' => $token]);
})->middleware('guest')->name('password.reset');

Route::post('/reset-password', [App\Http\Controllers\AuthController::class, 'resetPassword'])
    ->middleware('guest')
    ->name('password.update');

Route::resource('usuarios', UserController::class)->middleware('auth');
Route::patch('usuarios/{usuario}/activar', [UserController::class, 'activate'])
    ->middleware('auth')
    ->name('usuarios.activate');

Route::resource('roles', RoleController::class)->middleware('auth');
Route::patch('roles/{role}/activar', [RoleController::class, 'activate'])
    ->middleware('auth')
    ->name('roles.activate');

Route::get('/login-logs', [LoginLogController::class, 'index'])
    ->middleware('auth')
    ->name('login-logs.index');

Route::get('/campamentos', [CampamentoController::class, 'index'])
    ->middleware('auth')
    ->name('campamentos.index');
Route::get('/campamentos/geojson', [CampamentoController::class, 'geojson'])
    ->middleware('auth')
    ->name('campamentos.geojson');
Route::post('/campamentos', [CampamentoController::class, 'store'])
    ->middleware('auth')
    ->name('campamentos.store');
Route::put('/campamentos/{id}', [CampamentoController::class, 'update'])
    ->middleware('auth')
    ->name('campamentos.update');
Route::patch('/campamentos/{id}/toggle', [CampamentoController::class, 'toggle'])
    ->middleware('auth')
    ->name('campamentos.toggle');

Route::get('/monitoreo-coca', function () {
    return view('monitoreo.index');
})->middleware(['auth', 'role:registrar_chapare,ver_chapare,operador,visor'])->name('monitoreo.coca');

Route::get('/monitoreo-coca-1', function () {
    return view('monitoreo.coca_1');
})->middleware(['auth', 'role:registrar_yungas,ver_yungas,operador,visor'])->name('monitoreo.coca_1');

Route::get('/erradicacion-coca', function () {
    return view('erradicacion.index');
})->middleware('auth')->name('erradicacion.coca');

Route::get('/wms/feature-info', function () {
    $query = request()->query();
    $allowed = [
        'bbox', 'width', 'height', 'i', 'j', 'crs', 'layer'
    ];
    $params = [
        'SERVICE' => 'WMS',
        'REQUEST' => 'GetFeatureInfo',
        'VERSION' => '1.3.0',
        'INFO_FORMAT' => 'text/html',
        'FEATURE_COUNT' => 1,
        'MAP' => '/projects/service_test.qgz'
    ];

    $layer = $query['layer'] ?? null;
    if ($layer) {
        $params['LAYERS'] = $layer;
        $params['QUERY_LAYERS'] = $layer;
    }

    foreach ($allowed as $key) {
        if (isset($query[$key]) && $key !== 'layer') {
            $params[strtoupper($key)] = $query[$key];
        }
    }

    $baseUrl = 'https://sig-vds.mingobierno.gob.bo/gisserver/';
    $response = Http::timeout(15)->get($baseUrl, $params);

    return response($response->body(), $response->status())
        ->header('Content-Type', $response->header('Content-Type', 'text/html; charset=UTF-8'));
})->middleware('auth')->name('wms.featureinfo');

Route::get('/wms/capabilities', function () {
    $layer = request()->query('layer');
    if (!$layer) {
        return response()->json(['error' => 'layer required'], 400);
    }

    $baseUrl = 'https://sig-vds.mingobierno.gob.bo/gisserver/';
    $response = Http::timeout(15)->get($baseUrl, [
        'SERVICE' => 'WMS',
        'REQUEST' => 'GetCapabilities',
        'VERSION' => '1.3.0',
        'MAP' => '/projects/service_test.qgz'
    ]);

    if (!$response->ok()) {
        return response()->json(['error' => 'wms error'], $response->status());
    }

    $xml = $response->body();
    $doc = new DOMDocument();
    $doc->loadXML($xml);
    $xpath = new DOMXPath($doc);
    $xpath->registerNamespace('wms', 'http://www.opengis.net/wms');

    $nodes = $xpath->query("//wms:Layer[wms:Name='{$layer}']");
    if ($nodes->length === 0) {
        return response()->json(['error' => 'layer not found'], 404);
    }

    $layerNode = $nodes->item(0);
    $bboxNode = $xpath->query(".//wms:EX_GeographicBoundingBox", $layerNode)->item(0);
    if ($bboxNode) {
        $west = (float) $xpath->evaluate('string(wms:westBoundLongitude)', $bboxNode);
        $east = (float) $xpath->evaluate('string(wms:eastBoundLongitude)', $bboxNode);
        $south = (float) $xpath->evaluate('string(wms:southBoundLatitude)', $bboxNode);
        $north = (float) $xpath->evaluate('string(wms:northBoundLatitude)', $bboxNode);
        return response()->json([
            'west' => $west,
            'east' => $east,
            'south' => $south,
            'north' => $north,
            'crs' => 'EPSG:4326'
        ]);
    }

    $bboxNode = $xpath->query(".//wms:BoundingBox[@CRS='EPSG:4326']", $layerNode)->item(0);
    if ($bboxNode) {
        return response()->json([
            'west' => (float) $bboxNode->getAttribute('minx'),
            'east' => (float) $bboxNode->getAttribute('maxx'),
            'south' => (float) $bboxNode->getAttribute('miny'),
            'north' => (float) $bboxNode->getAttribute('maxy'),
            'crs' => 'EPSG:4326'
        ]);
    }

    return response()->json(['error' => 'bbox not found'], 404);
})->middleware('auth')->name('wms.capabilities');

Route::get('/control-coca-yungas', function () {
    return view('control.index');
})->middleware('auth')->name('control.coca.yungas');

Route::get('/control-coca-tropico', function () {
    return view('control.tropico');
})->middleware('auth')->name('control.coca.tropico');

Route::get('/geophotos', [App\Http\Controllers\GeophotoController::class, 'index'])
    ->middleware('auth')
    ->name('geophotos.index');
Route::post('/geophotos', [App\Http\Controllers\GeophotoController::class, 'store'])
    ->middleware('auth')
    ->name('geophotos.store');

Route::post('/reg-point-er-26', [RegPointEr26Controller::class, 'store'])
    ->middleware('auth')
    ->name('reg-point-er-26.store');
Route::get('/reg-point-er-26/mapa', [RegPointEr26Controller::class, 'index'])
    ->middleware('auth')
    ->name('reg-point-er-26.map');
Route::get('/reg-point-er-26/geojson', [RegPointEr26Controller::class, 'geojson'])
    ->middleware('auth')
    ->name('reg-point-er-26.geojson');
