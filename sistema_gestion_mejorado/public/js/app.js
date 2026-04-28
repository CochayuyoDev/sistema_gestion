(function() {
    function confirmarEliminacion(event) {
        if (!confirm('Estas seguro de que deseas eliminar este producto? Esta accion no se puede deshacer.')) {
            event.preventDefault();
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const botonesEliminar = document.querySelectorAll('.btn-eliminar');
        botonesEliminar.forEach(function(boton) {
            boton.addEventListener('click', confirmarEliminacion);
        });

        const forms = document.querySelectorAll('form[novalidate]');
        forms.forEach(function(form) {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            });
        });

        const alertas = document.querySelectorAll('.alert-dismissible');
        alertas.forEach(function(alerta) {
            setTimeout(function() {
                const btnCerrar = alerta.querySelector('.btn-close');
                if (btnCerrar) {
                    btnCerrar.click();
                }
            }, 5000);
        });
    });
})();
