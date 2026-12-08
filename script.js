const imageInput = document.getElementById("imageInput");
const dropZone = document.getElementById("dropZone");
const originalPreview = document.getElementById("originalPreview");
const previewArea = document.getElementById("previewArea");
const previewImage = document.getElementById("previewImage");
const resultPlaceholder = document.getElementById("resultPlaceholder");
const scanOverlay = document.getElementById("scanOverlay");
const fileName = document.getElementById("fileName");
const removeBtn = document.getElementById("removeBtn");
const statusText = document.getElementById("status");

originalPreview.parentElement.hidden = true;
let selectedFile = null;
let originalURL = null;

function selectImage(file) {
    if (!file) return;

    const allowedTypes = ["image/jpeg", "image/png", "image/webp"];

    if (!allowedTypes.includes(file.type)) {
        alert("Please select JPG, PNG or WEBP image.");
        return;
    }

    if (file.size > 10 * 1024 * 1024) {
        alert("Image must be smaller than 10 MB.");
        return;
    }

    selectedFile = file;

    if (originalURL) {
        URL.revokeObjectURL(originalURL);
    }

    originalURL = URL.createObjectURL(file);

    originalPreview.src = originalURL;
    originalPreview.hidden = false;
    originalPreview.parentElement.hidden = false;
    dropZone.hidden = true;

    fileName.textContent = file.name;

    previewArea.hidden = false;
    previewImage.hidden = true;
    resultPlaceholder.hidden = false;
    scanOverlay.hidden = true;

    statusText.textContent = "Your image is ready for AI processing.";

    const oldDownload = document.getElementById("downloadResult");
    if (oldDownload) oldDownload.remove();

    removeBtn.disabled = false;
    removeBtn.textContent = "✦ Remove Background";
}

originalPreview.addEventListener("click", function () { imageInput.click(); });

imageInput.addEventListener("change", function () {
    selectImage(this.files[0]);
});

dropZone.addEventListener("dragover", function (event) {
    event.preventDefault();
    dropZone.classList.add("drag-over");
});

dropZone.addEventListener("dragleave", function () {
    dropZone.classList.remove("drag-over");
});

dropZone.addEventListener("drop", function (event) {
    event.preventDefault();
    dropZone.classList.remove("drag-over");

    const file = event.dataTransfer.files[0];

    if (file) {
        selectImage(file);
        imageInput.value = "";
    }
});

removeBtn.addEventListener("click", async function () {
    if (!selectedFile) return;

    const formData = new FormData();
    formData.append("image", selectedFile);

    removeBtn.disabled = true;
    removeBtn.textContent = "AI Processing...";

    resultPlaceholder.hidden = true;
    previewImage.hidden = true;
    scanOverlay.hidden = false;

    statusText.textContent = "AI is scanning your image. Please wait...";

    const oldDownload = document.getElementById("downloadResult");
    if (oldDownload) oldDownload.remove();

    try {
        const response = await fetch("process.php", {
            method: "POST",
            body: formData
        });

        const rawResponse = await response.text();

        let result;

        try {
            result = JSON.parse(rawResponse);
        } catch {
            throw new Error("Server returned an invalid response. Check PHP errors.");
        }

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Background removal failed.");
        }

        previewImage.onload = function () {
            previewImage.hidden = false;
        };

        previewImage.src = result.image + "?t=" + Date.now();

        scanOverlay.hidden = true;

        statusText.textContent = "✓ Background removed successfully!";

        const downloadBtn = document.createElement("a");
        downloadBtn.id = "downloadResult";
        downloadBtn.href = result.image;
        downloadBtn.download = "bg-magic-transparent.png";
        downloadBtn.textContent = "↓ Download Transparent PNG";

        previewArea.appendChild(downloadBtn);

    } catch (error) {
        scanOverlay.hidden = true;
        resultPlaceholder.hidden = false;
        statusText.textContent = "⚠ " + error.message;

    } finally {
        removeBtn.disabled = false;
        removeBtn.textContent = "✦ Remove Background";
    }
});


