let openDialog;
let closeDialog;

window.addEventListener("DOMContentLoaded", () => {
  const dialog = document.querySelector("#confirmDialog");
  if (!dialog) {
    console.error("Dialog element not found");
    return;
  }

  openDialog = () => dialog.showModal();
  closeDialog = () => dialog.close();
});
