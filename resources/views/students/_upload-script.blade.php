<script>
(() => {
    const DEFAULT_MAX_BYTES = 3145728;
    const DEFAULT_ACCEPT = ['.pdf', '.jpg', '.jpeg', '.png'];

    const formatSize = (bytes) => {
        if (bytes >= 1048576) {
            return `${(bytes / 1048576).toFixed(2)} MB`;
        }

        if (bytes >= 1024) {
            return `${(bytes / 1024).toFixed(2)} KB`;
        }

        return `${bytes} B`;
    };

    const extensionOf = (name) => {
        const parts = name.split('.');

        return parts.length > 1 ? parts.pop().toLowerCase() : '';
    };

    document.querySelectorAll('[data-dropzone]').forEach((dropzone) => {
        const form = dropzone.closest('[data-upload-form]');

        if (!form) {
            return;
        }

        const input = dropzone.querySelector('[data-dropzone-input]');
        const trigger = dropzone.querySelector('.dropzone-trigger');
        const selected = dropzone.querySelector('[data-dropzone-file]');
        const thumb = dropzone.querySelector('[data-dropzone-thumb]');
        const nameEl = dropzone.querySelector('[data-dropzone-name]');
        const sizeEl = dropzone.querySelector('[data-dropzone-size]');
        const removeBtn = dropzone.querySelector('[data-dropzone-remove]');
        const errorEl = form.querySelector('[data-dropzone-error]');
        const submitBtn = form.querySelector('[data-upload-submit]');

        if (!input || !trigger || !selected || !thumb || !nameEl || !sizeEl || !errorEl) {
            return;
        }

        const maxBytes = Number(form.dataset.maxSize) || DEFAULT_MAX_BYTES;
        const allowed = (form.dataset.accept || DEFAULT_ACCEPT.join(','))
            .split(',')
            .map((item) => item.trim().replace(/^\./, '').toLowerCase())
            .filter(Boolean);

        let previewUrl = null;
        let dragDepth = 0;

        const setError = (message) => {
            errorEl.textContent = message || '';
            dropzone.classList.toggle('is-error', Boolean(message));
        };

        const clearPreview = () => {
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }
        };

        const resetSelection = (message = '') => {
            input.value = '';
            clearPreview();
            selected.hidden = true;
            trigger.hidden = false;
            setError(message);
        };

        const validate = (file) => {
            if (!file) {
                return 'Selecciona un archivo.';
            }

            if (!allowed.includes(extensionOf(file.name))) {
                return 'Solo se permiten archivos PDF, JPG, JPEG o PNG.';
            }

            if (file.size > maxBytes) {
                return 'El archivo no debe superar los 3 MB (3072 KB).';
            }

            return '';
        };

        const assignInputFile = (file) => {
            try {
                const transfer = new DataTransfer();
                transfer.items.add(file);
                input.files = transfer.files;
            } catch (error) {
                // El input conserva el archivo elegido con el selector nativo.
            }
        };

        const renderFile = (file) => {
            clearPreview();
            thumb.replaceChildren();

            if (file.type.startsWith('image/')) {
                previewUrl = URL.createObjectURL(file);
                const img = document.createElement('img');
                img.src = previewUrl;
                img.alt = '';
                thumb.appendChild(img);
            } else {
                thumb.textContent = extensionOf(file.name).toUpperCase() || 'DOC';
            }

            nameEl.textContent = file.name;
            sizeEl.textContent = formatSize(file.size);
            trigger.hidden = true;
            selected.hidden = false;
            setError('');
        };

        const applyFile = (file) => {
            if (!file) {
                return;
            }

            const message = validate(file);

            if (message) {
                resetSelection(message);
                return;
            }

            if (!input.files || input.files[0] !== file) {
                assignInputFile(file);
            }

            renderFile(file);
        };

        input.addEventListener('change', () => {
            const file = input.files && input.files[0];

            if (!file) {
                resetSelection();
                return;
            }

            applyFile(file);
        });

        if (removeBtn) {
            removeBtn.addEventListener('click', () => resetSelection());
        }

        ['dragenter', 'dragover'].forEach((eventName) => {
            dropzone.addEventListener(eventName, (event) => {
                event.preventDefault();
                event.stopPropagation();

                if (event.dataTransfer) {
                    event.dataTransfer.dropEffect = 'copy';
                }

                if (eventName === 'dragenter') {
                    dragDepth += 1;
                }

                dropzone.classList.add('is-dragover');
            });
        });

        dropzone.addEventListener('dragleave', (event) => {
            event.preventDefault();
            event.stopPropagation();
            dragDepth = Math.max(0, dragDepth - 1);

            if (dragDepth === 0) {
                dropzone.classList.remove('is-dragover');
            }
        });

        dropzone.addEventListener('drop', (event) => {
            event.preventDefault();
            event.stopPropagation();
            dragDepth = 0;
            dropzone.classList.remove('is-dragover');

            const files = event.dataTransfer ? event.dataTransfer.files : null;

            if (!files || files.length === 0) {
                return;
            }

            if (files.length > 1) {
                resetSelection('Solo se permite un archivo por documento.');
                return;
            }

            applyFile(files[0]);
        });

        form.addEventListener('submit', (event) => {
            if (!input.files || input.files.length === 0) {
                event.preventDefault();
                setError('Debes adjuntar un archivo.');
                return;
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Subiendo…';
            }
        });
    });
})();
</script>
