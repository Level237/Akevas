import './seller-product-form';

/**
 * Compression d'images côté client via Canvas HTML5 (zéro dépendance)
 * afin d'éviter PostTooLargeException lors de l'envoi de photos haute résolution.
 */
function loadImageElement(file) {
    return new Promise((resolve, reject) => {
        const objectUrl = URL.createObjectURL(file);
        const img = new Image();
        img.onload = () => {
            URL.revokeObjectURL(objectUrl);
            resolve(img);
        };
        img.onerror = (err) => {
            URL.revokeObjectURL(objectUrl);
            reject(err);
        };
        img.src = objectUrl;
    });
}

function canvasToJpegBlob(canvas, quality) {
    return new Promise((resolve) => {
        canvas.toBlob((blob) => resolve(blob), 'image/jpeg', quality);
    });
}

window.akevasCompressImage = async function akevasCompressImage(file, options = {}) {
    if (!file || !file.type || !file.type.startsWith('image/')) {
        return file;
    }

    const maxWidth = options.maxWidth ?? 1600;
    const maxHeight = options.maxHeight ?? 1600;
    const initialQuality = options.quality ?? 0.8;
    const maxSizeBytes = (options.maxSizeMB ?? 1.2) * 1024 * 1024;

    try {
        const img = await loadImageElement(file);
        let width = img.naturalWidth || img.width;
        let height = img.naturalHeight || img.height;

        if (!width || !height) {
            return file;
        }

        const ratio = Math.min(maxWidth / width, maxHeight / height, 1);
        width = Math.max(1, Math.round(width * ratio));
        height = Math.max(1, Math.round(height * ratio));

        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = height;

        const ctx = canvas.getContext('2d');
        if (!ctx) {
            return file;
        }

        // Fond blanc pour les images PNG avec transparence converties en JPEG
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, width, height);
        ctx.drawImage(img, 0, 0, width, height);

        let blob = await canvasToJpegBlob(canvas, initialQuality);
        if (blob && blob.size > maxSizeBytes) {
            const secondPass = await canvasToJpegBlob(canvas, 0.62);
            if (secondPass && secondPass.size < blob.size) {
                blob = secondPass;
            }
        }

        if (!blob || (file.size <= maxSizeBytes && blob.size >= file.size)) {
            return file;
        }

        const baseName = (file.name || 'image').replace(/\.[^.]+$/, '');
        return new File([blob], `${baseName}.jpg`, {
            type: 'image/jpeg',
            lastModified: Date.now(),
        });
    } catch {
        return file;
    }
};

window.akevasCompressInput = async function akevasCompressInput(inputEl, options = {}) {
    if (!inputEl || !inputEl.files || inputEl.files.length === 0) {
        return { files: [], previews: [] };
    }

    const maxFiles = options.maxFiles ?? 6;
    const rawFiles = Array.from(inputEl.files).slice(0, maxFiles);
    const compressedFiles = [];
    const previews = [];

    for (const file of rawFiles) {
        const compressed = await window.akevasCompressImage(file, options);
        compressedFiles.push(compressed);
        previews.push(URL.createObjectURL(compressed));
    }

    if (typeof DataTransfer !== 'undefined') {
        const dt = new DataTransfer();
        for (const f of compressedFiles) {
            dt.items.add(f);
        }
        inputEl.files = dt.files;
    }

    return { files: compressedFiles, previews };
};
