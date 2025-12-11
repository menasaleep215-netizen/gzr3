import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Expose CKEditor Classic build globally if installed via Vite
try {
    // Dynamic import to avoid build errors when package is missing pre-install
    import('@ckeditor/ckeditor5-build-classic')
        .then(module => {
            const ClassicEditor = module.default || module;
            window.ClassicEditor = ClassicEditor;
        })
        .catch(() => {
            // CKEditor not installed; leave window.ClassicEditor undefined
            // This allows pages to detect absence and avoid duplicated modules via CDN
        });
} catch (e) {
    // Ignore in environments without ESM dynamic import support
}
