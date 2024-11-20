// SweetAlert para confirmar la eliminación de un usuario
document.querySelectorAll('.delete-user').forEach(button => {
    button.addEventListener('click', function() {
        const userId = this.dataset.id;
        Swal.fire({
            title: '¿Estás seguro?',
            text: "No podrás revertir esto",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-form-${userId}`).submit();
            }
        });
    });
});

// Cargar datos en el modal de edición
document.querySelectorAll('.edit-user').forEach(button => {
    button.addEventListener('click', function() {
        const userId = this.dataset.id;
        const userName = this.dataset.name;
        const userEmail = this.dataset.email;
        const userRole = this.dataset.role;
        const userDepartment = this.dataset.department;

        document.getElementById('edit-name').value = userName;
        document.getElementById('edit-email').value = userEmail;
        document.getElementById('edit-role').value = userRole;
        document.getElementById('edit-department').value = userDepartment;
        document.getElementById('edit-password').value = '';
        const form = document.getElementById('editUserForm');
        form.action = `/usuarios/${userId}`;

        const editUserModal = new bootstrap.Modal(document.getElementById('editUserModal'));
        editUserModal.show();
    });
});
