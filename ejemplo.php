<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$baseDeDatos = "ejemplo";
$enlace = mysqli_connect($servidor, $usuario, $clave, $baseDeDatos);

if(!$enlace) die("Error de conexión: " . mysqli_connect_error());

// Agregar activo
if(isset($_POST['registro'])){
    $codigo = $_POST['codigo'];
    
    $check = mysqli_prepare($enlace, "SELECT * FROM activos WHERE codigo = ?");
    mysqli_stmt_bind_param($check, "i", $codigo);
    mysqli_stmt_execute($check);
    $res = mysqli_stmt_get_result($check);
    
    if(mysqli_num_rows($res) == 0){
        $nombre = $_POST['nombre'];
        $ubicacion = $_POST['ubicacion'];
        $descripcion = $_POST['descripcion'] ?? '';
        
        $stmt = mysqli_prepare($enlace, "INSERT INTO activos (nombre, codigo, ubicacion, descripcion) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "siss", $nombre, $codigo, $ubicacion, $descripcion);
        mysqli_stmt_execute($stmt);
    }
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

//Actualizar activo
if(isset($_POST['editar'])){
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $ubicacion = $_POST['ubicacion'];
    $descripcion = $_POST['descripcion'] ?? '';

    // Actualizar datos del activo
    $stmt = mysqli_prepare($enlace, "UPDATE activos SET nombre=?, ubicacion=?, descripcion=? WHERE codigo=?");
    mysqli_stmt_bind_param($stmt, "sssi", $nombre, $ubicacion, $descripcion, $codigo);
    mysqli_stmt_execute($stmt);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}


// Eliminar activo
if(isset($_POST['eliminar'])){
    $codigo = $_POST['codigo'];

    $stmt = mysqli_prepare($enlace, "DELETE FROM activos WHERE codigo = ?");
    mysqli_stmt_bind_param($stmt, "i", $codigo);
    mysqli_stmt_execute($stmt);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistema de Inventarios</title>
<link rel="stylesheet" href="stylesinv.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<header>
    <div class="header-content">
        <h1>Sistema de Control de Inventarios</h1>
    </div>
    <div class="header-buttons">
        <button class="btn-secondary" onclick="window.location.href='login.php'">
            <i class="fas fa-sign-out-alt"></i> Salir
        </button>
        <button id="btnVolverInventario" class="btn-secondary" style="display:none;" onclick="resetBusqueda()">
            <i class="fas fa-arrow-left"></i> Volver
        </button>
    </div>
</header>

<div class="search-container">
    <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Buscar activos...">
    </div>
</div>

<main class="inventory-container">
    <div id="activosContainer" class="activos-grid">
    <?php
    $result = mysqli_query($enlace, "SELECT * FROM activos");
    while($row = mysqli_fetch_assoc($result)){
        $descripcion = !empty($row['descripcion']) ? $row['descripcion'] : "Sin descripción";
        echo "
        <div class='activo-card' data-id='{$row['codigo']}'>
            <div class='activo-image'>
                <i class='fas fa-box fa-3x' style='color:#999;'></i>
            </div>
            <div class='activo-info'>
                <h3>{$row['nombre']}</h3>
                <p><i class='fas fa-barcode'></i> {$row['codigo']}</p>
                <p><i class='fas fa-map-marker-alt'></i> {$row['ubicacion']}</p>
                <p><i class='fas fa-info-circle'></i> {$descripcion}</p>
            </div>
            <div class='activo-actions'>
                <button class='btn-edit'>Editar</button>
                <button class='btn-delete'>Eliminar</button>
            </div>
        </div>";
    }
    ?>
    </div>
</main>

<!-- Modal Agregar Activo -->
<div id="activoModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Agregar Nuevo Activo</h2>
        <form method="post">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Código</label>
                <input type="number" name="codigo" required>
            </div>
            <div class="form-group">
                <label>Ubicación</label>
                <input type="text" name="ubicacion" required>
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion"></textarea>
            </div>
            <div class="form-buttons">
                <button type="submit" name="registro" class="btn-primary">Guardar</button>
                <button type="button" class="btn-secondary close">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Activo -->
<div id="editarModal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Editar Activo</h2>
        <form method="post">
            <input type="hidden" name="codigo" id="codigoEditar">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" id="nombreEditar" required>
            </div>
            <div class="form-group">
                <label>Ubicación</label>
                <input type="text" name="ubicacion" id="ubicacionEditar" required>
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" id="descripcionEditar"></textarea>
            </div>
            <div class="form-buttons">
                <button type="submit" name="editar" class="btn-primary">Guardar cambios</button>
                <button type="button" class="btn-secondary close">Cancelar</button>
            </div>
        </form>
    </div>
</div>


<!-- Modal Eliminar Activo -->
<div id="eliminarModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Eliminar Activo</h2>
        <p>¿Seguro que deseas eliminar este activo?</p>
        <form method="post">
            <input type="hidden" name="codigo" id="codigoEliminar">
            <div class="form-buttons">
                <button type="submit" name="eliminar" class="btn-primary">Sí, eliminar</button>
                <button type="button" class="btn-secondary close">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<button class="fab" id="addActivoBtn"><i class="fas fa-plus"></i></button>

<script>
// Modales
const addBtn = document.getElementById('addActivoBtn');
const modal = document.getElementById('activoModal');
const eliminarModal = document.getElementById('eliminarModal');
const inputCodigoEliminar = document.getElementById('codigoEliminar');

// Abrir modal agregar
addBtn.addEventListener('click', () => modal.style.display = 'flex');

// Cerrar modales
document.querySelectorAll('.close').forEach(btn => {
    btn.addEventListener('click', () => {
        modal.style.display = 'none';
        eliminarModal.style.display = 'none';
    });
});

// Buscador
const btnVolverInventario = document.getElementById('btnVolverInventario');
const searchInput = document.getElementById('searchInput');

searchInput.addEventListener('input', () => {
    const term = searchInput.value.toLowerCase();
    let hasResults = false;
    document.querySelectorAll('.activo-card').forEach(card => {
        if(card.textContent.toLowerCase().includes(term)){
            card.style.display = 'block';
            hasResults = true;
        } else {
            card.style.display = 'none';
        }
    });
    btnVolverInventario.style.display = term.trim() !== "" ? 'inline-block' : 'none';
});

function resetBusqueda() {
    searchInput.value = "";
    filtrarActivos();
    btnVolverInventario.style.display = 'none';
}

function filtrarActivos() {
    document.querySelectorAll('.activo-card').forEach(card => card.style.display = 'block');
}

// Editar activo
document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', e => {
        const card = e.target.closest('.activo-card');

        // Abrir modal
        modal.style.display = 'flex';
        modal.querySelector('h2').textContent = 'Editar Activo';

        // Rellenar campos del modal con los datos actuales
        modal.querySelector('input[name="nombre"]').value = card.querySelector('h3').textContent;
        modal.querySelector('input[name="codigo"]').value = card.dataset.id;
        modal.querySelector('input[name="ubicacion"]').value = card.querySelector('.fa-map-marker-alt').nextSibling.textContent.trim();
        modal.querySelector('textarea[name="descripcion"]').value = card.querySelector('.fa-info-circle').nextSibling.textContent.trim();

        // Cambiar comportamiento del botón "Guardar" solo para esta edición
        const guardarBtn = modal.querySelector('button[name="registro"]');
        guardarBtn.onclick = (event) => {
            event.preventDefault(); // Evitar que se haga submit normal

            const formData = new FormData();
            formData.append('codigo', card.dataset.id);
            formData.append('nombre', modal.querySelector('input[name="nombre"]').value);
            formData.append('ubicacion', modal.querySelector('input[name="ubicacion"]').value);
            formData.append('descripcion', modal.querySelector('textarea[name="descripcion"]').value);
            formData.append('editar', true); // Indicamos que es edición

            // Enviar datos por fetch a la misma página
            fetch('', { method: 'POST', body: formData })
                .then(() => {
                    // Actualizar datos en la tarjeta sin recargar
                    card.querySelector('h3').textContent = formData.get('nombre');
                    card.querySelector('.fa-map-marker-alt').nextSibling.textContent = ' ' + formData.get('ubicacion');
                    card.querySelector('.fa-info-circle').nextSibling.textContent = ' ' + formData.get('descripcion');

                    modal.style.display = 'none'; // Cerrar modal
                });
        };
    });
});


// Eliminar
document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', e => {
        const card = e.target.closest('.activo-card');
        inputCodigoEliminar.value = card.dataset.id;
        eliminarModal.style.display = 'flex';
    });
});
</script>
<script src="main.js"></script>
</body>
</html>
