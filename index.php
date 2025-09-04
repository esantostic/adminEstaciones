<?php
/**
 * --------------------------------------------------------------------------
 * PUNTO DE ENTRADA ÚNICO (Front Controller)
 * --------------------------------------------------------------------------
 */
declare(strict_types=1);

session_start();

require_once 'app/database.php';
require_once 'app/functions.php';

// Generar token CSRF si no existe
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ---- MANEJO DE PETICIONES POST ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handle_post_request();
}

// ---- LÓGICA DE ENRUTAMIENTO (VISTAS) ----
$view = $_GET['view'] ?? 'list_stations';
$data = [];

switch ($view) {
    case 'create_station':
    case 'edit_station':
        $station_id = $_GET['id'] ?? null;
        $data['station'] = $station_id ? get_station_by_id($station_id) : null;
        if ($station_id && !$data['station']) {
            redirect_to_home();
        }
        $data['page_title'] = $station_id ? 'Editar Estación' : 'Crear Nueva Estación';
        $view_file = 'views/form_station.php';
        break;

    case 'station':
        $station_id = $_GET['id'] ?? null;
        $data['station'] = $station_id ? get_station_by_id($station_id) : null;
        if (!$data['station']) {
            redirect_to_home();
        }
        $data['tramas'] = get_tramas_by_station_id($station_id);
        $data['page_title'] = 'Detalle de Estación: ' . htmlspecialchars($data['station']['codigo']);
        $view_file = 'views/detail_station.php';
        break;

    // --- NUEVA RUTA PARA DEFINIR EL ARCHIVO ---
    case 'define_file':
        $station_id = $_GET['id'] ?? null;
        $data['station'] = $station_id ? get_station_by_id($station_id) : null;
        if (!$data['station']) {
            redirect_to_home();
        }
        $data['file_definition'] = get_file_definition_by_station_id($station_id);
        $data['page_title'] = 'Definir Archivo para ' . htmlspecialchars($data['station']['codigo']);
        $view_file = 'views/form_file_definition.php';
        break;
    // --- FIN DE LA NUEVA RUTA ---

    case 'list_stations':
    default:
        $data['stations'] = get_all_stations();
        $data['page_title'] = 'Gestor de Estaciones';
        $view_file = 'views/list_stations.php';
        break;
}

// Renderizar la vista
extract($data);
ob_start();
require $view_file;
$content = ob_get_clean();

require 'views/layout.php';