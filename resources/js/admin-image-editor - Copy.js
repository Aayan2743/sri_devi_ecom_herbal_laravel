// js/admin-image-editor.js

document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("sharedImageCropModal");
    const cropImage = document.getElementById("sharedCropImage");

    if (!modal || !cropImage || typeof Cropper === "undefined") {
        return;
    }

    let cropper = null;
    let activeEditor = null;
    let sourceUrl = null;
    let previewUrl = null;

    const closeButton = document.getElementById("imageCropClose");
    const saveButton = document.getElementById("saveCrop");

    function closeEditor() {
        modal.classList.add("hidden");
        modal.classList.remove("flex");

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }

        if (sourceUrl) URL.revokeObjectURL(sourceUrl);

        sourceUrl = null;
        activeEditor = null;
    }

    // Open editor for any reusable component
    document.querySelectorAll("[data-image-editor]").forEach((editor) => {
        const input = editor.querySelector("[data-image-input]");
        const chooseButton = editor.querySelector("[data-image-choose]");

        chooseButton.addEventListener("click", () => input.click());

        input.addEventListener("change", (event) => {
            const file = event.target.files[0];

            if (!file) return;

            if (
                !["image/jpeg", "image/png", "image/webp"].includes(file.type)
            ) {
                alert("Please select JPG, PNG or WebP.");
                input.value = "";
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert("Maximum image size is 5 MB.");
                input.value = "";
                return;
            }

            if (sourceUrl) URL.revokeObjectURL(sourceUrl);

            activeEditor = editor;
            sourceUrl = URL.createObjectURL(file);
            cropImage.src = sourceUrl;

            modal.classList.remove("hidden");
            modal.classList.add("flex");

            cropImage.onload = () => {
                if (cropper) cropper.destroy();

                const aspectRatio = Number(
                    editor.querySelector("[data-image-aspect]").value,
                );

                cropper = new Cropper(cropImage, {
                    viewMode: 1,
                    dragMode: "move",
                    autoCropArea: 0.85,
                    responsive: true,
                    background: false,
                    aspectRatio: aspectRatio > 0 ? aspectRatio : NaN,
                    movable: true,
                    zoomable: true,
                    rotatable: true,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                });
            };
        });
    });

    document.getElementById("rotateLeft").onclick = () => cropper?.rotate(-90);
    document.getElementById("rotateRight").onclick = () => cropper?.rotate(90);
    document.getElementById("zoomIn").onclick = () => cropper?.zoom(0.1);
    document.getElementById("zoomOut").onclick = () => cropper?.zoom(-0.1);
    document.getElementById("resetCrop").onclick = () => cropper?.reset();

    async function saveCroppedImage() {
        if (!cropper || !activeEditor) return;

        saveButton.disabled = true;
        saveButton.textContent = "Converting...";

        try {
            const canvas = cropper.getCroppedCanvas({
                width: 600,
                height: 600,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: "high",
            });

            const blob = await new Promise((resolve) =>
                canvas.toBlob(resolve, "image/webp", 0.85),
            );

            if (!blob) throw new Error("Image conversion failed.");

            const webpFile = new File([blob], `image-${Date.now()}.webp`, {
                type: "image/webp",
            });

            const output = activeEditor.querySelector("[data-image-output]");
            const preview = activeEditor.querySelector("[data-image-preview]");
            const placeholder = activeEditor.querySelector(
                "[data-image-placeholder]",
            );

            const transfer = new DataTransfer();
            transfer.items.add(webpFile);

            output.files = transfer.files;

            if (previewUrl) URL.revokeObjectURL(previewUrl);

            previewUrl = URL.createObjectURL(blob);
            preview.src = previewUrl;

            preview.classList.remove("hidden");
            placeholder.classList.add("hidden");

            closeEditor();
        } catch (error) {
            alert(error.message);
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = "Crop & Convert WebP";
        }
    }

    saveButton.addEventListener("click", saveCroppedImage);
    closeButton.addEventListener("click", closeEditor);

    document
        .getElementById("cancelCrop")
        .addEventListener("click", closeEditor);

    modal.addEventListener("click", (event) => {
        if (event.target === modal) closeEditor();
    });
});
