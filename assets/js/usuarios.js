// Funcionalidad del módulo de Usuarios para Golvil

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar DataTable
    initializeUsersTable();
    
    // Event listeners
    document.getElementById('userForm').addEventListener('submit', handleUserSubmit);
    document.getElementById('confirmDeleteBtn').addEventListener('click', handleUserDelete);
    
    // Cargar usuarios iniciales
    loadUsers();
});

// Inicializar DataTable de usuarios
function initializeUsersTable() {
    $('#usersTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
        },
        responsive: true,
        pageLength: 25,
        order: [[0, 'desc']],
        columnDefs: [
            { orderable: false, targets: -1 }, // Columna de acciones
            { width: '80px', targets: 0 },    // ID
            { width: '120px', targets: 4 },   // Rol
            { width: '100px', targets: 5 },   // Estado
            { width: '150px', targets: 6 },   // Último login
            { width: '150px', targets: -1 }   // Acciones
        ],
        columns: [
            { data: 'id' },
            { data: 'username' },
            { data: 'full_name' },
            { data: 'email' },
            { 
                data: 'role',
                render: function(data) {
                    const roleClasses = {
                        'admin': 'role-admin',
                        'manager': 'role-manager',
                        'user': 'role-user'
                    };
                    return `<span class="role-badge ${roleClasses[data] || ''}">${data}</span>`;
                }
            },
            { 
                data: 'status',
                render: function(data) {
                    const statusClasses = {
                        'active': 'status-active',
                        'inactive': 'status-inactive',
                        'suspended': 'status-suspended'
                    };
                    return `<span class="status-badge ${statusClasses[data] || ''}">${data}</span>`;
                }
            },
            { 
                data: 'last_login',
                render: function(data) {
                    return data ? formatDate(data) : 'Nunca';
                }
            },
            { 
                data: null,
                render: function(data, type, row) {
                    return `
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="editUser(${row.id})" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteUser(${row.id}, '${row.username}')" title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                }
            }
        ]
    });
}

// Cargar usuarios desde el servidor
function loadUsers() {
    fetch('api/users.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const table = $('#usersTable').DataTable();
                table.clear();
                table.rows.add(data.users);
                table.draw();
            } else {
                showNotification('Error al cargar usuarios: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error de conexión al cargar usuarios', 'danger');
        });
}

// Abrir modal para nuevo usuario
function openUserModal() {
    clearUserForm();
    document.getElementById('userModalLabel').textContent = 'Nuevo Usuario';
    document.getElementById('passwordRequired').style.display = 'inline';
    document.getElementById('password').required = true;
    document.getElementById('confirmPassword').required = true;
}

// Abrir modal para editar usuario
function editUser(userId) {
    fetch(`api/users.php?id=${userId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const user = data.user;
                fillUserForm(user);
                document.getElementById('userModalLabel').textContent = 'Editar Usuario';
                document.getElementById('passwordRequired').style.display = 'none';
                document.getElementById('password').required = false;
                document.getElementById('confirmPassword').required = false;
                $('#userModal').modal('show');
            } else {
                showNotification('Error al cargar usuario: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Error de conexión al cargar usuario', 'danger');
        });
}

// Llenar formulario con datos del usuario
function fillUserForm(user) {
    document.getElementById('userId').value = user.id;
    document.getElementById('username').value = user.username;
    document.getElementById('email').value = user.email;
    document.getElementById('full_name').value = user.full_name;
    document.getElementById('phone').value = user.phone || '';
    document.getElementById('role').value = user.role;
    document.getElementById('status').value = user.status;
    document.getElementById('address').value = user.address || '';
    document.getElementById('password').value = '';
    document.getElementById('confirmPassword').value = '';
}

// Limpiar formulario de usuario
function clearUserForm() {
    document.getElementById('userForm').reset();
    document.getElementById('userId').value = '';
    document.getElementById('password').value = '';
    document.getElementById('confirmPassword').value = '';
    document.getElementById('userForm').querySelectorAll('.is-invalid').forEach(input => {
        input.classList.remove('is-invalid');
    });
}

// Manejar envío del formulario de usuario
function handleUserSubmit(e) {
    e.preventDefault();
    
    if (!validateUserForm()) {
        return;
    }
    
    const formData = new FormData(e.target);
    const userId = formData.get('user_id');
    const url = userId ? `api/users.php?id=${userId}` : 'api/users.php';
    const method = userId ? 'PUT' : 'POST';
    
    // Convertir FormData a JSON
    const userData = {};
    formData.forEach((value, key) => {
        if (value) userData[key] = value;
    });
    
    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(userData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            $('#userModal').modal('hide');
            loadUsers(); // Recargar tabla
        } else {
            showNotification('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión al guardar usuario', 'danger');
    });
}

// Validar formulario de usuario
function validateUserForm() {
    const form = document.getElementById('userForm');
    if (!form) {
        console.error('Formulario no encontrado');
        return false;
    }
    
    let isValid = true;
    
    // Limpiar validaciones previas
    form.querySelectorAll('.is-invalid').forEach(input => {
        input.classList.remove('is-invalid');
    });
    
    // Validar campos requeridos
    const requiredFields = ['username', 'email', 'full_name', 'role', 'status'];
    
    requiredFields.forEach(field => {
        const input = document.getElementById(field);
        if (!input) {
            console.error(`Campo ${field} no encontrado`);
            isValid = false;
            return;
        }
        
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        }
    });
    
    // Validar contraseña para nuevos usuarios
    const userIdElement = document.getElementById('userId');
    const passwordElement = document.getElementById('password');
    const confirmPasswordElement = document.getElementById('confirmPassword');
    
    if (!userIdElement || !passwordElement || !confirmPasswordElement) {
        console.error('Elementos de contraseña no encontrados');
        isValid = false;
    } else {
        const userId = userIdElement.value;
        
        if (!userId) {
            // Nuevo usuario - contraseña es requerida
            const password = passwordElement.value;
            const confirmPassword = confirmPasswordElement.value;
            
            if (!password) {
                passwordElement.classList.add('is-invalid');
                isValid = false;
            } else if (password !== confirmPassword) {
                confirmPasswordElement.classList.add('is-invalid');
                isValid = false;
            }
        } else if (passwordElement.value) {
            // Edición - si se ingresa contraseña, validar confirmación
            const password = passwordElement.value;
            const confirmPassword = confirmPasswordElement.value;
            
            if (password !== confirmPassword) {
                confirmPasswordElement.classList.add('is-invalid');
                isValid = false;
            }
        }
    }
    
    // Validar email
    const emailElement = document.getElementById('email');
    if (emailElement && emailElement.value && !isValidEmail(emailElement.value)) {
        emailElement.classList.add('is-invalid');
        isValid = false;
    }
    
    return isValid;
}

// Validar formato de email
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Eliminar usuario
function deleteUser(userId, username) {
    document.getElementById('deleteUserName').textContent = username;
    document.getElementById('confirmDeleteBtn').onclick = () => handleUserDelete(userId);
    $('#deleteModal').modal('show');
}

// Manejar eliminación de usuario
function handleUserDelete(userId) {
    fetch(`api/users.php?id=${userId}`, {
        method: 'DELETE'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message, 'success');
            $('#deleteModal').modal('hide');
            loadUsers(); // Recargar tabla
        } else {
            showNotification('Error: ' + data.message, 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error de conexión al eliminar usuario', 'danger');
    });
}

// Formatear fecha
function formatDate(dateString) {
    if (!dateString) return 'Nunca';
    
    const date = new Date(dateString);
    return date.toLocaleDateString('es-ES', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Mostrar notificación
function showNotification(message, type = 'info') {
    if (window.GolvilDashboard && window.GolvilDashboard.showNotification) {
        window.GolvilDashboard.showNotification(message, type);
    } else {
        // Fallback si no está disponible el dashboard
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
        
        notification.querySelector('.btn-close').addEventListener('click', () => {
            notification.remove();
        });
    }
}
