const deleteModal = document.getElementById("deleteModal");
const deleteButtons = document.querySelectorAll(".open-delete-modal");
const cancelDelete = document.getElementById("cancelDelete");
const confirmDelete = document.getElementById("confirmDelete");

let selectedForm = null;

deleteButtons.forEach(button => {
    button.addEventListener("click", () => {
        selectedForm = button.closest(".delete-form");
        deleteModal.classList.add("active");
    });
});

cancelDelete.addEventListener("click", () => {
    deleteModal.classList.remove("active");
    selectedForm = null;
});

confirmDelete.addEventListener("click", () => {
    if (selectedForm) {
        selectedForm.submit();
    }
});

deleteModal.addEventListener("click", event => {
    if (event.target === deleteModal) {
        deleteModal.classList.remove("active");
        selectedForm = null;
    }
});

document.addEventListener("keydown", event => {
    if (event.key === "Escape") {
        deleteModal.classList.remove("active");
        selectedForm = null;
    }
});