(() => {
    const targetWidth = 1600;
    const targetHeight = 900;
    const maxBytes = 4.8 * 1024 * 1024;

    const loadImage = (file) => new Promise((resolve, reject) => {
        const url = URL.createObjectURL(file);
        const image = new Image();

        image.onload = () => {
            URL.revokeObjectURL(url);
            resolve(image);
        };
        image.onerror = () => {
            URL.revokeObjectURL(url);
            reject(new Error('The selected image could not be decoded.'));
        };
        image.src = url;
    });

    const canvasBlob = (canvas, quality) => new Promise((resolve, reject) => {
        canvas.toBlob(
            (blob) => blob ? resolve(blob) : reject(new Error('Image conversion failed.')),
            'image/jpeg',
            quality,
        );
    });

    const drawCentered = (context, image, scale) => {
        const width = image.naturalWidth * scale;
        const height = image.naturalHeight * scale;
        const x = (targetWidth - width) / 2;
        const y = (targetHeight - height) / 2;

        context.drawImage(image, x, y, width, height);
    };

    const convertImage = async (file) => {
        const image = await loadImage(file);
        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d');

        if (!context || !image.naturalWidth || !image.naturalHeight) {
            throw new Error('Image conversion is not supported.');
        }

        canvas.width = targetWidth;
        canvas.height = targetHeight;

        context.fillStyle = '#e9eef2';
        context.fillRect(0, 0, targetWidth, targetHeight);

        context.save();
        context.filter = 'blur(32px)';
        context.globalAlpha = 0.58;
        const backgroundScale = Math.max(
            targetWidth / image.naturalWidth,
            targetHeight / image.naturalHeight,
        ) * 1.08;
        drawCentered(context, image, backgroundScale);
        context.restore();

        context.fillStyle = 'rgba(8, 25, 43, 0.16)';
        context.fillRect(0, 0, targetWidth, targetHeight);

        const foregroundScale = Math.min(
            targetWidth / image.naturalWidth,
            targetHeight / image.naturalHeight,
        );
        drawCentered(context, image, foregroundScale);

        let quality = 0.88;
        let blob = await canvasBlob(canvas, quality);

        while (blob.size > maxBytes && quality > 0.56) {
            quality -= 0.08;
            blob = await canvasBlob(canvas, quality);
        }

        if (blob.size > maxBytes) {
            throw new Error('The converted image is too large.');
        }

        return blob;
    };

    const setFormProcessingState = (form) => {
        const processing = form.querySelector('[data-image-converter][data-processing="true"]');

        form.querySelectorAll('button[type="submit"]').forEach((button) => {
            button.disabled = Boolean(processing);
        });
    };

    document.querySelectorAll('[data-image-converter]').forEach((input) => {
        const group = input.closest('[data-image-converter-group]');
        const status = group?.querySelector('[data-image-converter-status]');
        const preview = group?.querySelector('[data-image-converter-preview]');
        const form = input.form;
        let previewUrl = null;

        input.addEventListener('change', async () => {
            const file = input.files?.[0];

            if (!file || !form) {
                return;
            }

            input.dataset.processing = 'true';
            if (status) {
                status.textContent = input.dataset.processingMessage || '';
            }
            setFormProcessingState(form);

            try {
                const blob = await convertImage(file);
                const baseName = file.name.replace(/\.[^.]+$/, '') || 'slika';
                const convertedFile = new File(
                    [blob],
                    `${baseName}-web.jpg`,
                    { type: 'image/jpeg', lastModified: Date.now() },
                );
                const transfer = new DataTransfer();
                transfer.items.add(convertedFile);
                input.files = transfer.files;

                if (preview) {
                    if (previewUrl) {
                        URL.revokeObjectURL(previewUrl);
                    }
                    previewUrl = URL.createObjectURL(blob);
                    preview.src = previewUrl;
                    preview.hidden = false;
                }

                if (status) {
                    const size = (blob.size / 1024 / 1024).toFixed(2);
                    status.textContent = (input.dataset.readyMessage || '').replace(':size', size);
                }
            } catch (error) {
                input.value = '';
                if (preview) {
                    preview.hidden = true;
                    preview.removeAttribute('src');
                }
                if (status) {
                    status.textContent = input.dataset.errorMessage || '';
                }
            } finally {
                input.dataset.processing = 'false';
                setFormProcessingState(form);
            }
        });
    });
})();
