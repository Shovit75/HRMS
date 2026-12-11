import './bootstrap';

import Alpine from 'alpinejs';
import Dropzone from 'dropzone';
import flatpickr from 'flatpickr';
import 'dropzone/dist/dropzone.css';
import 'flatpickr/dist/flatpickr.min.css';

window.Alpine = Alpine;

Alpine.start();

Dropzone.autoDiscover = false;

const initializeThemeToggles = () => {
    const updateToggles = () => {
        const isDark = document.documentElement.classList.contains('dark');
        const label = isDark ? 'Switch to light mode' : 'Switch to dark mode';

        document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
            toggle.setAttribute('aria-label', label);
            toggle.setAttribute('title', label);
            toggle.querySelector('[data-theme-label]')?.replaceChildren(label);
            toggle.querySelector('[data-theme-icon="moon"]')?.classList.toggle('hidden', isDark);
            toggle.querySelector('[data-theme-icon="sun"]')?.classList.toggle('hidden', !isDark);
        });
    };

    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            window.localStorage.setItem('hrms-theme', isDark ? 'dark' : 'light');
            updateToggles();
        });
    });

    updateToggles();
};

initializeThemeToggles();

document.addEventListener('click', (event) => {
    const trigger = event.target instanceof Element
        ? event.target.closest('[data-confirm-delete]')
        : null;

    if (!trigger) {
        return;
    }

    window.dispatchEvent(new CustomEvent('confirm-delete', {
        detail: {
            action: trigger.dataset.deleteUrl,
            name: trigger.dataset.deleteName,
        },
    }));
});

const initializeDropzones = () => {
    document.querySelectorAll('[data-dropzone-upload]').forEach((container) => {
        const zone = container.querySelector('[data-dropzone]');
        const input = document.getElementById(container.dataset.inputId);
        const currentImage = container.querySelector('[data-current-image]');
        const form = input?.closest('form');

        if (!zone || !input || !form) {
            return;
        }

        const dropzone = new Dropzone(zone, {
            url: form.action,
            autoProcessQueue: false,
            acceptedFiles: 'image/jpeg,image/png',
            maxFilesize: 1,
            addRemoveLinks: true,
            dictDefaultMessage: 'Drop an image here or click to select one',
            dictFileTooBig: 'Image is too large ({{filesize}}MB). Maximum size is {{maxFilesize}}MB.',
        });

        const requiredError = container.querySelector('[data-required-error]');

        zone.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                zone.click();
            }
        });

        form.addEventListener('submit', (event) => {
            if (container.dataset.required === 'true' && input.files.length === 0) {
                event.preventDefault();
                zone.setAttribute('aria-invalid', 'true');
                zone.focus();
                if (requiredError) {
                    requiredError.hidden = false;
                }
            }
        });

        dropzone.on('addedfile', (file) => {
            dropzone.files
                .filter((existingFile) => existingFile !== file)
                .forEach((existingFile) => dropzone.removeFile(existingFile));

            const transfer = new DataTransfer();
            transfer.items.add(file);
            input.files = transfer.files;

            if (currentImage) {
                currentImage.hidden = true;
            }
            zone.removeAttribute('aria-invalid');
            if (requiredError) {
                requiredError.hidden = true;
            }
        });

        dropzone.on('removedfile', () => {
            if (dropzone.files.length === 0) {
                input.value = '';
                if (currentImage) {
                    currentImage.hidden = false;
                }
            }
        });
    });
};

const initializeUserDesignationSelects = () => {
    document.querySelectorAll('[data-user-assignment-selectors]').forEach((container) => {
        const departmentSelect = container.querySelector('[data-department-select]');
        const designationSelect = container.querySelector('[data-designation-select]');

        if (!departmentSelect || !designationSelect) {
            return;
        }

        const updateDesignations = () => {
            let selectedDesignationIsVisible = false;

            Array.from(designationSelect.options).forEach((option) => {
                if (!option.value) {
                    return;
                }

                const isVisible = option.dataset.departmentId === departmentSelect.value;
                option.hidden = !isVisible;
                option.disabled = !isVisible;
                if (isVisible && option.selected) {
                    selectedDesignationIsVisible = true;
                }
            });

            if (!selectedDesignationIsVisible) {
                designationSelect.value = '';
            }

            designationSelect.disabled = !departmentSelect.value;
        };

        departmentSelect.addEventListener('change', () => {
            designationSelect.value = '';
            updateDesignations();
        });

        updateDesignations();
    });
};

const initializeDatePickers = () => {
    document.querySelectorAll('[data-flatpickr]').forEach((input) => {
        const includesTime = input.dataset.flatpickr === 'datetime';

        flatpickr(input, {
            altInput: true,
            altInputClass: input.className,
            altFormat: includesTime ? 'F j, Y h:i K' : 'F j, Y',
            dateFormat: includesTime ? 'Y-m-d H:i' : 'Y-m-d',
            enableTime: includesTime,
            time_24hr: false,
            allowInput: true,
        });
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        initializeDropzones();
        initializeUserDesignationSelects();
        initializeDatePickers();
    }, { once: true });
} else {
    initializeDropzones();
    initializeUserDesignationSelects();
    initializeDatePickers();
}
