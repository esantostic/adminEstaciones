<?php
// ---- FUNCIONES DE AYUDA ----
function redirect_to_home(): void {
    header('Location: index.php');
    exit;
}

function redirect_to_station(string $station_id): void {
    header('Location: index.php?view=station&id=' . $station_id);
    exit;
}

function validate_csrf_token(): void {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('Error de validación CSRF. Petición rechazada.');
    }
}

function sanitize_string(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// ---- MANEJADOR PRINCIPAL DE PETICIONES POST ----
function handle_post_request(): void {
    validate_csrf_token();
    
    $entity = $_POST['entity'] ?? null;
    $action = $_POST['action'] ?? null;

    if ($entity === 'station') {
        handle_station_action($action);
    } elseif ($entity === 'trama') {
        handle_trama_action($action);
    } 
    // --- NUEVO MANEJADOR PARA LA DEFINICIÓN DE ARCHIVO ---
    elseif ($entity === 'file_definition') {
        handle_file_definition_action($action);
    }
    // --- FIN DEL NUEVO MANEJADOR ---
}

// ---- LÓGICA DE ACCIONES PARA ESTACIONES ----
function handle_station_action(string $action): void {
    switch ($action) {
        case 'create':
        case 'update':
            $data = [
                'codigo' => sanitize_string($_POST['codigo']),
                'marca' => sanitize_string($_POST['marca']),
                'tipo' => sanitize_string($_POST['tipo']),
                'ubicacion' => sanitize_string($_POST['ubicacion']),
            ];
            if ($action === 'update') {
                $data['id'] = $_POST['station_id'];
            }
            save_station($data);
            break;
        case 'delete':
            delete_station($_POST['station_id']);
            break;
    }
    redirect_to_home();
}

// --- NUEVA FUNCIÓN PARA MANEJAR ACCIONES DE DEFINICIÓN DE ARCHIVO ---
function handle_file_definition_action(string $action): void {
    if ($action === 'save') {
        $data = [
            'station_id' => $_POST['station_id'],
            'name' => sanitize_string($_POST['file_name']),
            'extension' => sanitize_string($_POST['file_extension']),
        ];
        save_file_definition($data);
    }
    redirect_to_home();
}
// --- FIN DE LA NUEVA FUNCIÓN ---

// ---- LÓGICA DE ACCIONES PARA TRAMAS ----
function handle_trama_action(string $action): void {
    $station_id = $_POST['station_id'];
    switch ($action) {
        case 'create':
        case 'update':
            $data = [
                'station_id' => $station_id,
                'intervalo' => sanitize_string($_POST['intervalo']),
                'definicion' => isset($_POST['definicion']) ? array_values($_POST['definicion']) : []
            ];
            if ($action === 'update') {
                $data['id'] = $_POST['trama_id'];
            }
            save_trama($data);
            break;
        case 'delete':
            delete_trama($_POST['trama_id']);
            break;
    }
    redirect_to_station($station_id);
}