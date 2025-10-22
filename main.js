if (e.target.closest('.btn-delete')) {
    const codigo = card.dataset.id;
    fetch('eliminar.php', {
        method: 'POST',
        body: new URLSearchParams({ codigo })
    }).then(() => card.remove());
}

if (e.target.closest('.btn-edit')) {
    // Abrir modal
    modal.style.display = 'flex';
    modal.querySelector('h2').textContent = 'Editar Activo';
    modal.querySelector('input[name="nombre"]').value = card.querySelector('h3').textContent;
    modal.querySelector('input[name="codigo"]').value = card.dataset.id;
    modal.querySelector('input[name="ubicacion"]').value = card.querySelector('.fa-map-marker-alt').nextSibling.textContent.trim();
    modal.querySelector('textarea[name="descripcion"]').value = card.querySelector('.fa-info-circle').nextSibling.textContent.trim();

    const guardarBtn = modal.querySelector('button[name="registro"]');
    guardarBtn.onclick = (event) => {
        event.preventDefault();
        const formData = new URLSearchParams({
            codigo: card.dataset.id,
            nombre: modal.querySelector('input[name="nombre"]').value,
            ubicacion: modal.querySelector('input[name="ubicacion"]').value,
            descripcion: modal.querySelector('textarea[name="descripcion"]').value
        });
        fetch('editar.php', { method: 'POST', body: formData })
            .then(() => {
                card.querySelector('h3').textContent = formData.get('nombre');
                card.querySelector('.fa-map-marker-alt').nextSibling.textContent = ' ' + formData.get('ubicacion');
                card.querySelector('.fa-info-circle').nextSibling.textContent = ' ' + formData.get('descripcion');
                modal.style.display = 'none';
            });
    };
}

const eliminarModal = document.getElementById('eliminarModal');
const inputCodigoEliminar = document.getElementById('codigoEliminar');

document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', () => {
        const card = btn.closest('.activo-card');
        const codigo = card.dataset.id; // Tomamos el código del activo
        inputCodigoEliminar.value = codigo; // Lo pasamos al input hidden
        eliminarModal.style.display = 'flex'; // Abrimos modal
    });
});

// Cerrar modales
document.querySelectorAll('.modal .close, .modal .btn-secondary').forEach(btn => {
    btn.addEventListener('click', () => {
        // Buscar el modal más cercano del botón y cerrarlo
        const modal = btn.closest('.modal');
        if(modal) modal.style.display = 'none';
    });
});

