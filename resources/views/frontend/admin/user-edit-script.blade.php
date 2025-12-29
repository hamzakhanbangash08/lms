<script>
function editUser(userId) {
    // Fetch user data via AJAX
    fetch(`/users/${userId}/edit`)
        .then(response => response.json())
        .then(user => {
            // Populate form fields
            document.getElementById('editUserId').value = user.id;
            document.getElementById('editName').value = user.name || '';
            document.getElementById('editEmail').value = user.email || '';
            document.getElementById('editPhone').value = user.phone_number || '';
            document.getElementById('editCnic').value = user.cnic || '';
            document.getElementById('editRoleId').value = user.role_id || '';
            document.getElementById('editType').value = user.type || '';
            document.getElementById('editStatus').value = user.status || 'Active';
            
            // Update form action
            document.getElementById('editAdministratorForm').action = `/users/${userId}`;
        })
        .catch(error => console.error('Error:', error));
}

// Handle form submission
document.getElementById('editAdministratorForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const userId = document.getElementById('editUserId').value;
    
    fetch(`/users/${userId}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire('Error!', 'Error updating user', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error!', 'Error updating user', 'error');
    });
});
</script>