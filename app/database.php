<?php
// Inicializar la "base de datos" de sesión
if (!isset($_SESSION['estaciones'])) {
    $_SESSION['estaciones'] = [];
}
if (!isset($_SESSION['tramas'])) {
    $_SESSION['tramas'] = [];
}
// --- NUEVA ENTIDAD PARA DEFINICIONES DE ARCHIVO ---
if (!isset($_SESSION['file_definitions'])) {
    $_SESSION['file_definitions'] = [];
}
// --- FIN DE LA NUEVA ENTIDAD ---

// --- FUNCIONES CRUD PARA ESTACIONES ---
function get_all_stations(): array {
    return $_SESSION['estaciones'];
}

function get_station_by_id(?string $id): ?array {
    return $_SESSION['estaciones'][$id] ?? null;
}

function save_station(array $data): void {
    if (isset($data['id']) && isset($_SESSION['estaciones'][$data['id']])) {
        // Actualizar
        $id = $data['id'];
        $_SESSION['estaciones'][$id]['codigo'] = $data['codigo'];
        $_SESSION['estaciones'][$id]['marca'] = $data['marca'];
        $_SESSION['estaciones'][$id]['tipo'] = $data['tipo'];
        $_SESSION['estaciones'][$id]['ubicacion'] = $data['ubicacion'];
    } else {
        // Crear
        $id = uniqid('st_');
        $_SESSION['estaciones'][$id] = [
            'id' => $id,
            'codigo' => $data['codigo'],
            'marca' => $data['marca'],
            'tipo' => $data['tipo'],
            'ubicacion' => $data['ubicacion'],
        ];
    }
}

function delete_station(string $id): void {
    if (isset($_SESSION['estaciones'][$id])) {
        unset($_SESSION['estaciones'][$id]);
        // Eliminar tramas asociadas
        foreach ($_SESSION['tramas'] as $trama_id => $trama) {
            if ($trama['station_id'] === $id) {
                unset($_SESSION['tramas'][$trama_id]);
            }
        }
        // --- AÑADIDO: Eliminar definición de archivo asociada ---
        if (isset($_SESSION['file_definitions'][$id])) {
            unset($_SESSION['file_definitions'][$id]);
        }
        // --- FIN DE LO AÑADIDO ---
    }
}


// --- NUEVAS FUNCIONES CRUD PARA DEFINICIÓN DE ARCHIVO ---
function get_file_definition_by_station_id(string $station_id): ?array {
    return $_SESSION['file_definitions'][$station_id] ?? null;
}

function save_file_definition(array $data): void {
    $station_id = $data['station_id'];
    $_SESSION['file_definitions'][$station_id] = [
        'name' => $data['name'],
        'extension' => $data['extension'],
    ];
}
// --- FIN DE NUEVAS FUNCIONES ---


// --- FUNCIONES CRUD PARA TRAMAS ---
function get_tramas_by_station_id(string $station_id): array {
    return array_filter($_SESSION['tramas'], fn($trama) => $trama['station_id'] === $station_id);
}

function save_trama(array $data): void {
    if (isset($data['id']) && isset($_SESSION['tramas'][$data['id']])) {
        // Actualizar
        $id = $data['id'];
        $_SESSION['tramas'][$id]['intervalo'] = $data['intervalo'];
        $_SESSION['tramas'][$id]['definicion'] = $data['definicion'];
    } else {
        // Crear
        $id = uniqid('tr_');
        $_SESSION['tramas'][$id] = [
            'id' => $id,
            'station_id' => $data['station_id'],
            'intervalo' => $data['intervalo'],
            'definicion' => $data['definicion'],
        ];
    }
}

function delete_trama(string $id): void {
    if (isset($_SESSION['tramas'][$id])) {
        unset($_SESSION['tramas'][$id]);
    }
}