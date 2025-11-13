// Swal Delete Confirmation
function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
        // If the user confirms the deletion, redirect to the delete page
        window.location.href = `?delete=${id}`;
        }
    });
}

const myModal = document.getElementById('myModal')
const myInput = document.getElementById('myInput')

myModal.addEventListener('shown.bs.modal', () => {
  myInput.focus()
})

// Update Consultation 
function confirmUpdate(id) {
    window.location.href = `?update=${id}`;
}

// Deleting consultation
function confirmConDelete(id) {
    window.location.href = `?delete=${id}`;
}