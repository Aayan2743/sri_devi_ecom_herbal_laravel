// js/admin-image-editor.js

document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("sharedImageCropModal");
    const cropImage = document.getElementById("sharedCropImage");

    if (!modal || !cropImage || typeof Cropper === "undefined") return;

    let cropper = null;
    let activeEditor = null;
    let activeMode = null;
    let sourceUrl = null;
    let previewUrl = null;

    const productQueue = [];
    const productPreviewUrls = [];

    const closeButton = document.getElementById("imageCropClose");
    const saveButton = document.getElementById("saveCrop");
    const cancelButton = document.getElementById("cancelCrop");

    const rotateLeft = document.getElementById("rotateLeft");
    const rotateRight = document.getElementById("rotateRight");
    const zoomIn = document.getElementById("zoomIn");
    const zoomOut = document.getElementById("zoomOut");
    const resetCrop = document.getElementById("resetCrop");

    function destroyCropper() {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }

        if (sourceUrl) {
            URL.revokeObjectURL(sourceUrl);
            sourceUrl = null;
        }

        cropImage.onload = null;
    }

    function hideModal() {
        modal.classList.add("hidden");
        modal.classList.remove("flex");
        destroyCropper();
    }

    function closeEditor() {
        hideModal();
        activeEditor = null;
        activeMode = null;
    }

    function initializeCropper(editor) {
        cropImage.onload = () => {
            if (cropper) cropper.destroy();

            const aspectInput = editor.querySelector(
                "[data-image-aspect], [data-product-image-aspect]",
            );

            const aspectRatio = Number(aspectInput?.value || 1);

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
    }

    function openCropModal(editor, file, mode) {
        activeEditor = editor;
        activeMode = mode;

        sourceUrl = URL.createObjectURL(file);
        cropImage.src = sourceUrl;

        modal.classList.remove("hidden");
        modal.classList.add("flex");

        initializeCropper(editor);
    }

    function isValidImage(file) {
        if (!["image/jpeg", "image/png", "image/webp"].includes(file.type)) {
            alert("Please select JPG, PNG or WebP images.");
            return false;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert("Maximum image size is 5 MB per image.");
            return false;
        }

        return true;
    }

    // ----------------------------------------
    // CATEGORY IMAGE EDITOR - EXISTING FLOW
    // ----------------------------------------

    // document.querySelectorAll("[data-image-editor]").forEach((editor) => {

    document
        .querySelectorAll(
            '[data-image-editor][data-editor-type="category"], ' +
                '[data-image-editor][data-editor-type="banner"], ' +
                '[data-image-editor][data-editor-type="customer"]',
        )
        .forEach((editor) => {
            const input = editor.querySelector("[data-image-input]");
            const chooseButton = editor.querySelector("[data-image-choose]");

            if (!input || !chooseButton) return;

            chooseButton.addEventListener("click", () => input.click());

            input.addEventListener("change", (event) => {
                const file = event.target.files[0];

                if (!file) return;

                if (!isValidImage(file)) {
                    input.value = "";
                    return;
                }

                openCropModal(editor, file, editor.dataset.editorType);
            });
        });

    // ----------------------------------------
    // PRODUCT IMAGE EDITOR - MULTIPLE IMAGES
    // ----------------------------------------

    document
        .querySelectorAll("[data-product-image-editor]")
        .forEach((editor) => {
            const input = editor.querySelector("[data-product-image-input]");

            if (!input) return;

            input.addEventListener("change", (event) => {
                const files = Array.from(event.target.files || []);

                files.forEach((file) => {
                    if (isValidImage(file)) {
                        productQueue.push({ editor, file });
                    }
                });

                // Allow selecting the same file again later.
                input.value = "";

                openNextProductImage();
            });
        });

    function openNextProductImage() {
        if (activeMode || productQueue.length === 0) return;

        const item = productQueue.shift();

        openCropModal(item.editor, item.file, "product");
    }

    function addProductImage(editor, blob) {
        const outputs = editor.querySelector("[data-product-image-outputs]");
        const previews = editor.querySelector("[data-product-image-previews]");

        if (!outputs || !previews) {
            throw new Error(
                "Product image editor output elements are missing.",
            );
        }

        // Match the filename and MIME type to the actual blob.
        const mimeType = blob.type || "image/png";

        const extension = {
            "image/webp": "webp",
            "image/png": "png",
            "image/jpeg": "jpg",
        }[mimeType];

        if (!extension) {
            throw new Error("Unsupported cropped image format.");
        }

        const file = new File(
            [blob],
            `product-${Date.now()}-${Math.random().toString(36).slice(2)}.${extension}`,
            {
                type: mimeType,
                lastModified: Date.now(),
            },
        );

        const transfer = new DataTransfer();
        transfer.items.add(file);

        const hiddenInput = document.createElement("input");
        hiddenInput.type = "file";
        hiddenInput.name = "images[]";
        hiddenInput.accept = "image/jpeg,image/png,image/webp";
        hiddenInput.hidden = true;
        hiddenInput.files = transfer.files;

        outputs.appendChild(hiddenInput);

        const imageUrl = URL.createObjectURL(blob);
        productPreviewUrls.push(imageUrl);

        const previewCard = document.createElement("div");
        previewCard.className =
            "relative overflow-hidden rounded-lg border bg-white";

        const image = document.createElement("img");
        image.src = imageUrl;
        image.alt = "Product image preview";
        image.className = "h-32 w-full object-cover";

        const label = document.createElement("p");
        label.className = "px-2 py-1 text-xs text-green-700";
        label.textContent = "Ready to upload";

        previewCard.appendChild(image);
        previewCard.appendChild(label);

        previews.appendChild(previewCard);
    }

    // ----------------------------------------
    // CROP MODAL CONTROLS
    // ----------------------------------------

    rotateLeft?.addEventListener("click", () => cropper?.rotate(-90));
    rotateRight?.addEventListener("click", () => cropper?.rotate(90));
    zoomIn?.addEventListener("click", () => cropper?.zoom(0.1));
    zoomOut?.addEventListener("click", () => cropper?.zoom(-0.1));
    resetCrop?.addEventListener("click", () => cropper?.reset());

    // ----------------------------------------
    // SAVE CROPPED IMAGE
    // ----------------------------------------

    async function saveCroppedImage() {
        if (!cropper || !activeEditor) return;

        saveButton.disabled = true;
        saveButton.textContent = "Converting...";

        try {
            const aspectInput = activeEditor.querySelector(
                "[data-image-aspect], [data-product-image-aspect]",
            );

            const aspectRatio = Number(aspectInput?.value || 1);

            const canvas = cropper.getCroppedCanvas({
                width: 600,
                height: Math.round(600 / (aspectRatio > 0 ? aspectRatio : 1)),
                imageSmoothingEnabled: true,
                imageSmoothingQuality: "high",
            });

            if (!canvas) {
                throw new Error("Unable to crop this image.");
            }

            const blob = await new Promise((resolve) => {
                canvas.toBlob(resolve, "image/webp", 0.85);
            });

            if (!blob) {
                throw new Error("WebP conversion failed.");
            }

            if (
                activeMode === "category" ||
                activeMode === "banner" ||
                activeMode === "customer"
            ) {
                const output = activeEditor.querySelector(
                    "[data-image-output]",
                );

                const preview = activeEditor.querySelector(
                    "[data-image-preview]",
                );

                const placeholder = activeEditor.querySelector(
                    "[data-image-placeholder]",
                );

                if (!output || !preview) {
                    throw new Error(
                        "Category image editor elements are missing.",
                    );
                }

                const webpFile = new File([blob], `image-${Date.now()}.webp`, {
                    type: "image/webp",
                });

                const transfer = new DataTransfer();
                transfer.items.add(webpFile);

                output.files = transfer.files;

                if (previewUrl) URL.revokeObjectURL(previewUrl);

                previewUrl = URL.createObjectURL(blob);
                preview.src = previewUrl;

                preview.classList.remove("hidden");
                placeholder?.classList.add("hidden");

                closeEditor();
            } else if (activeMode === "product") {
                const editor = activeEditor;

                addProductImage(editor, blob);

                hideModal();
                activeEditor = null;
                activeMode = null;

                // Open the next selected image.
                openNextProductImage();
            }
        } catch (error) {
            alert(error.message || "Image conversion failed.");
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = "Crop & Convert WebP";
        }
    }

    saveButton?.addEventListener("click", saveCroppedImage);

    function cancelCurrentImage() {
        const wasProduct = activeMode === "product";

        closeEditor();

        if (wasProduct) {
            // Skip the current image and continue with the next.
            openNextProductImage();
        }
    }

    closeButton?.addEventListener("click", cancelCurrentImage);
    cancelButton?.addEventListener("click", cancelCurrentImage);

    modal.addEventListener("click", (event) => {
        if (event.target === modal) {
            cancelCurrentImage();
        }
    });

    window.addEventListener("beforeunload", () => {
        productPreviewUrls.forEach((url) => URL.revokeObjectURL(url));

        if (previewUrl) URL.revokeObjectURL(previewUrl);
    });
});
