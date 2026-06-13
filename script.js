const frm = document.getElementById('frm');
const resultado = document.getElementById('resultado');
const registrar = document.getElementById('registrar');
const idp = document.getElementById('idp');
const codigo = document.getElementById('codigo');
const producto = document.getElementById('producto');
const precio = document.getElementById('precio');
const cantidad = document.getElementById('cantidad');
const buscar = document.getElementById('buscar');

// Inicializa listado
ListarProductos();
function ListarProductos(busqueda) {
    const fd = new FormData();
    fd.append('Accion', 'Listar');
    if (busqueda) fd.append('buscar', busqueda);
    fetch("registrar.php", {
        method: "POST",
        body: fd
    }).then(response => response.text()).then(response => {
        resultado.innerHTML = response;
    }).catch(err => console.error(err));
}
registrar.addEventListener("click", () => {
    // Validación cliente antes de enviar
    const errores = [];
    if (!codigo.value || codigo.value.trim() === '') errores.push('Código es requerido');
    if (!producto.value || producto.value.trim() === '') errores.push('Producto es requerido');
    if (precio.value === '' || isNaN(Number(precio.value))) errores.push('Precio inválido');
    if (cantidad.value === '' || isNaN(Number(cantidad.value))) errores.push('Cantidad inválida');
    if (errores.length > 0) {
        Swal.fire({ icon: 'error', title: 'Errores', html: errores.join('<br>') });
        return;
    }

    const form = new FormData(frm);
    // Determinar acción según si hay id (usar switch)
    const isEdit = (idp.value && idp.value !== '');
    let accion;
    switch (isEdit) {
        case true:
            accion = 'Modificar';
            break;
        default:
            accion = 'Guardar';
            break;
    }
    form.append('Accion', accion);

    fetch("registrar.php", {
        method: "POST",
        body: form
    }).then(response => response.json()).then(json => {
        if (json.success) {
            Swal.fire({
                icon: 'success',
                title: json.message || 'OK',
                showConfirmButton: false,
                timer: 1500
            });
            frm.reset();
            idp.value = "";
            registrar.value = "Registrar";
            ListarProductos();
        } else {
            // mostrar errores de validación si existen
            if (json.errors) {
                const msgs = Object.values(json.errors).join('<br>');
                Swal.fire({icon: 'error', title: 'Errores', html: msgs});
            } else {
                Swal.fire({icon: 'error', title: json.message || 'Error'});
            }
        }
    }).catch(err => {
        Swal.fire({icon: 'error', title: 'Error en la petición'});
        console.error(err);
    });
});
function Eliminar(id) {
    Swal.fire({
        title: 'Esta seguro de eliminar?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si!',
        cancelButtonText: 'NO'
    }).then((result) => {
        if (result.isConfirmed) {
            const fd = new FormData();
            fd.append('Accion', 'Eliminar');
            fd.append('id', id);
            fetch("registrar.php", { method: 'POST', body: fd })
                .then(resp => resp.json()).then(json => {
                    if (json.success) {
                        ListarProductos();
                        Swal.fire({ icon: 'success', title: json.message || 'Eliminado', showConfirmButton: false, timer: 1500 })
                    } else {
                        Swal.fire({ icon: 'error', title: json.message || 'No eliminado' })
                    }
                }).catch(err => console.error(err));
            
        }
    })
}
function Editar(id) {
    const fd = new FormData();
    fd.append('Accion', 'Obtener');
    fd.append('id', id);
    fetch('registrar.php', { method: 'POST', body: fd })
        .then(resp => resp.json()).then(response => {
            if (response) {
                idp.value = response.id;
                codigo.value = response.codigo;
                producto.value = response.producto;
                precio.value = response.precio;
                cantidad.value = response.cantidad;
                registrar.value = "Actualizar";
            }
        }).catch(err => console.error(err));
}
buscar.addEventListener("keyup", () => {
    const valor = buscar.value;
    if (valor == "") {
        ListarProductos();
    }else{
        ListarProductos(valor);
    }
});
