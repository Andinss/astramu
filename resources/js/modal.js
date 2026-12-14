// Modal
document.addEventListener("click", (event) => {
    const openButton = event.target.closest?.("[data-modal-open]");
    if (openButton) {
        const modal = document.getElementById(openButton.dataset.modalOpen);
        if (modal) {
            modal.classList.remove("hidden");
        }
        return;
    }

    const closeElement = event.target.closest?.("[data-modal-close]");
    if (closeElement) {
        const modal = closeElement.closest("[data-modal]");
        if (modal) {
            modal.classList.add("hidden");
        }
    }
});

document.addEventListener("keydown", (event) => {
    if (event.key !== "Escape") return;

    document
        .querySelectorAll("[data-modal]:not(.hidden)")
        .forEach((modal) => modal.classList.add("hidden"));
});
