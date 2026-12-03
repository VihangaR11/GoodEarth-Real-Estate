
/*
 * GoodEarth — Property Form Enhancements
 * Client-side previews and user feedback.
 * Server-side Laravel validation remains authoritative.
 */

document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector(
        'form[action*="properties"]'
    );

    if (!form) return;

    // --------------------------------------------------
    // Character counters
    // --------------------------------------------------

    function attachCounter(fieldName, fallbackMax) {
        const field = form.querySelector(
            `[name="${fieldName}"]`
        );

        if (!field) return;

        const maxLength = Number(
            field.getAttribute("maxlength")
        ) || fallbackMax;

        const counter = document.createElement("small");
        counter.className = "ge-form-character-counter";
        counter.setAttribute("aria-live", "polite");

        field.insertAdjacentElement(
            "afterend",
            counter
        );

        const update = () => {
            const length = field.value.length;

            counter.textContent =
                `${length} / ${maxLength} characters`;

            counter.classList.toggle(
                "ge-form-counter-warning",
                length > maxLength * 0.9
            );
        };

        field.addEventListener("input", update);
        update();
    }

    attachCounter("title", 255);
    attachCounter("description", 2000);

    // --------------------------------------------------
    // Image previews
    // --------------------------------------------------

    const imageInput = form.querySelector(
        'input[type="file"][name="images[]"],' +
        'input[type="file"][name="images"]'
    );

    if (!imageInput) return;

    const maxFiles = 6;
    const maxFileSize = 4 * 1024 * 1024;

    const previewContainer =
        document.createElement("div");

    previewContainer.className =
        "ge-form-image-preview-grid";

    previewContainer.setAttribute(
        "aria-label",
        "Selected property image previews"
    );

    const feedback = document.createElement("div");
    feedback.className = "ge-form-upload-feedback";
    feedback.setAttribute("role", "status");
    feedback.setAttribute("aria-live", "polite");

    imageInput.insertAdjacentElement(
        "afterend",
        feedback
    );

    feedback.insertAdjacentElement(
        "afterend",
        previewContainer
    );

    let objectUrls = [];

    function clearPreviews() {
        objectUrls.forEach(url => {
            URL.revokeObjectURL(url);
        });

        objectUrls = [];
        previewContainer.replaceChildren();
    }

    imageInput.addEventListener("change", () => {
        clearPreviews();

        const files = Array.from(
            imageInput.files || []
        );

        if (!files.length) {
            feedback.textContent = "";
            feedback.classList.remove(
                "ge-form-upload-error"
            );
            return;
        }

        const tooMany = files.length > maxFiles;

        const invalidFiles = files.filter(file =>
            !file.type.startsWith("image/") ||
            file.size > maxFileSize
        );

        const hasError =
            tooMany || invalidFiles.length > 0;

        feedback.classList.toggle(
            "ge-form-upload-error",
            hasError
        );

        if (tooMany) {
            feedback.textContent =
                `You selected ${files.length} files. ` +
                `The allowed maximum is ${maxFiles}.`;
        } else if (invalidFiles.length) {
            feedback.textContent =
                "Some files are not valid images or exceed " +
                "4 MB each.";
        } else {
            feedback.textContent =
                `${files.length} image(s) selected. ` +
                "Review the previews before saving.";
        }

        // Preview all selected valid image files.
        files.forEach((file, index) => {
            if (!file.type.startsWith("image/")) {
                return;
            }

            const url = URL.createObjectURL(file);
            objectUrls.push(url);

            const item = document.createElement("div");
            item.className = "ge-form-image-preview";

            const img = document.createElement("img");
            img.src = url;
            img.alt = `Selected image ${index + 1}`;
            img.loading = "lazy";

            const label = document.createElement("span");
            label.textContent =
                index === 0
                    ? "First selected image"
                    : `Image ${index + 1}`;

            item.append(img, label);
            previewContainer.appendChild(item);
        });
    });

    window.addEventListener("pagehide", clearPreviews);
});
