// EDIT MODAL
const editModal = document.getElementById("editModal");
const deleteModal = document.getElementById("deleteModal");

document.querySelectorAll(".editBtn").forEach(btn => {
    btn.onclick = () => {
        editModal.style.display = "flex";

        document.getElementById("edit_id").value = btn.dataset.id;
        document.getElementById("edit_title").value = btn.dataset.title;
        document.getElementById("edit_ingredients").value = btn.dataset.ingredients;
        document.getElementById("edit_process").value = btn.dataset.process;
    };
});

function closeEdit() {
    editModal.style.display = "none";
}



// DELETE MODAL
document.querySelectorAll(".deleteBtn").forEach(btn => {
    btn.onclick = () => {
        deleteModal.style.display = "flex";

        document.getElementById("delete_id").value = btn.dataset.id;
        document.getElementById("deleteMsg").innerText = 
            `Are you sure you want to permanently delete the recipe: "${btn.dataset.title}"?`;
    };
});

function closeDelete() {
    deleteModal.style.display = "none";
}
