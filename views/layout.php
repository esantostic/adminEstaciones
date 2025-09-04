<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Gestor de Estaciones' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .item-row {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body class="font-sans antialiased">

    <div class="container my-4 my-md-5">
        <?= $content ?? '' ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const tramaModalEl = document.getElementById('trama-modal');
        if (tramaModalEl) {
            // Crear una instancia del Modal de Bootstrap
            const tramaModal = new bootstrap.Modal(tramaModalEl);
            
            const editTramaBtns = document.querySelectorAll('.edit-trama-btn');
            const tramaForm = document.getElementById('trama-form');
            const tramaItemsContainer = document.getElementById('trama-items-container');
            const tramaItemTemplate = document.getElementById('trama-item-template');

            // Función para re-numerar los campos
            const updateTramaFieldNumbers = () => {
                const items = tramaItemsContainer.querySelectorAll('.trama-item');
                items.forEach((item, index) => {
                    item.querySelector('.order-number').textContent = `#${index + 1}`;
                    const inputs = item.querySelectorAll('[data-name]');
                    inputs.forEach(input => {
                        const name = input.dataset.name;
                        input.name = `definicion[${index}][${name}]`;
                    });
                });
            };

            const addTramaField = (data = null) => {
                const template = tramaItemTemplate.content.cloneNode(true);
                const itemDiv = template.querySelector('.trama-item');
                
                const inputs = itemDiv.querySelectorAll('[data-name]');
                inputs.forEach(input => {
                    if (data && data[input.dataset.name]) {
                        input.value = data[input.dataset.name];
                    }
                });

                itemDiv.querySelector('.remove-trama-item-btn').addEventListener('click', () => {
                    itemDiv.remove();
                    updateTramaFieldNumbers();
                });

                tramaItemsContainer.appendChild(itemDiv);
                updateTramaFieldNumbers();
            };

            // Evento para el botón "Crear Nueva Trama"
            document.getElementById('open-trama-modal-btn').addEventListener('click', () => {
                tramaForm.reset();
                tramaItemsContainer.innerHTML = '';
                document.getElementById('trama-modal-title').textContent = 'Crear Nueva Trama';
                document.getElementById('trama-form-action').value = 'create';
                document.getElementById('trama-id-input').value = '';
                tramaModal.show();
            });

            // Eventos para los botones "Editar"
            editTramaBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const data = JSON.parse(btn.dataset.trama);
                    tramaForm.reset();
                    tramaItemsContainer.innerHTML = '';

                    document.getElementById('trama-modal-title').textContent = 'Editar Trama';
                    document.getElementById('trama-form-action').value = 'update';
                    document.getElementById('trama-id-input').value = data.id;
                    document.getElementById('intervalo').value = data.intervalo;
                    
                    if (data.definicion) {
                        data.definicion.forEach(field => addTramaField(field));
                    }
                    tramaModal.show();
                });
            });

            document.getElementById('add-trama-item-btn').addEventListener('click', () => addTramaField());
        }
    });
    </script>
</body>
</html>