import { createGallerySwipeMethods } from '../gallery-swipe';
import { isProductGalleryDesktop, openProductGallery } from '../product-fancybox';
import { buildRemoveConfirmMessage, confirmDialog } from './confirm-modal.js';

async function confirmRemoveImage(emphasis = 'ảnh này') {
    return confirmDialog(buildRemoveConfirmMessage(emphasis));
}

document.addEventListener('alpine:init', () => {
    Alpine.data('productGallery', (images = []) => ({
        images,
        active: 0,

        ...createGallerySwipeMethods(function itemCount() {
            return this.images.length;
        }),

        get current() {
            return this.images[this.active] ?? {};
        },

        select(index) {
            this.active = index;
        },

        open(index = null) {
            if (this.galleryDidSwipe || ! this.images.length || ! isProductGalleryDesktop()) {
                return;
            }

            if (index !== null) {
                this.active = index;
            }

            openProductGallery(this.images, this.active, (idx) => {
                this.active = idx;
            });
        },

        next() {
            if (this.images.length) {
                this.active = (this.active + 1) % this.images.length;
            }
        },

        prev() {
            if (this.images.length) {
                this.active = (this.active - 1 + this.images.length) % this.images.length;
            }
        },
    }));

    Alpine.data('productVariants', (initial = [], variantErrors = {}) => ({
        variantErrors,

        variants: initial.length
            ? initial.map((v) => ({
                id: v.id ?? '',
                flavor: v.flavor ?? '',
                size: v.size ?? '',
                price: v.price != null ? String(v.price) : '',
                stock: v.stock != null ? String(v.stock) : '',
            }))
            : [{ id: '', flavor: '', size: '', price: '', stock: '' }],

        errorFor(index) {
            return this.variantErrors[index] ?? '';
        },

        add() {
            this.variants.push({ id: '', flavor: '', size: '', price: '', stock: '' });
        },

        remove(index) {
            this.variants.splice(index, 1);
        },

        format(value) {
            const digits = String(value ?? '').replace(/\D/g, '');
            return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        },

        setDigits(index, field, value) {
            this.variants[index][field] = value.replace(/\D/g, '');
        },
    }));

    Alpine.data('settingsStats', () => ({
        rows: [],
        name: '',

        init() {
            this.name = this.$el.dataset.name;
            const initial = JSON.parse(this.$el.dataset.initial);

            if (! Array.isArray(initial) || initial.length === 0) {
                throw new TypeError('Homepage statistics must contain at least one row.');
            }

            this.rows = initial.map((row) => ({
                value: String(row.value),
                suffix: String(row.suffix ?? ''),
                label: String(row.label),
            }));
        },

        add() {
            this.rows.push({ value: '', suffix: '', label: '' });
        },

        remove(index) {
            if (this.rows.length > 1) {
                this.rows.splice(index, 1);
            }
        },

        fieldName(index, field) {
            return `${this.name}[${index}][${field}]`;
        },
    }));

    Alpine.data('settingsCoreValues', () => ({
        rows: [],
        name: '',

        init() {
            this.name = this.$el.dataset.name;
            const initial = JSON.parse(this.$el.dataset.initial);

            if (! Array.isArray(initial) || initial.length === 0) {
                throw new TypeError('About page core values must contain at least one row.');
            }

            this.rows = initial.map((row) => {
                if (
                    ! row
                    || typeof row !== 'object'
                    || typeof row.title !== 'string'
                    || ! ['shield', 'heart', 'globe', 'leaf', 'star', 'check', 'users', 'sprout', 'sun'].includes(row.icon)
                ) {
                    throw new TypeError('About page core values contain an invalid entry.');
                }

                return {
                    title: row.title,
                    description: String(row.description ?? ''),
                    icon: row.icon,
                };
            });
        },

        add() {
            this.rows.push({ title: '', description: '', icon: 'shield' });
        },

        remove(index) {
            if (this.rows.length > 1) {
                this.rows.splice(index, 1);
            }
        },

        fieldName(index, field) {
            return `${this.name}[${index}][${field}]`;
        },
    }));

    Alpine.data('settingsNppRepeater', (name, initial = [], fields = []) => ({
        name,
        fields,
        rows: initial.map((row) => ({ ...row, _imageUrl: row._imageUrl ?? '' })),

        add() {
            const row = { _imageUrl: '' };
            this.fields.forEach((field) => {
                row[field.key] = '';
            });
            this.rows.push(row);
        },

        remove(index) {
            this.rows.splice(index, 1);
        },

        fieldName(index, field) {
            return `${this.name}[${index}][${field}]`;
        },

        fileName(index) {
            return `npp_uploads[${this.name}][${index}]`;
        },

        setImage(index, event) {
            const file = event.target.files?.[0];
            if (file) {
                this.rows[index]._imageUrl = URL.createObjectURL(file);
            }
        },

        clearImage(index) {
            this.rows[index].image = '';
            this.rows[index]._imageUrl = '';
            const input = this.$root.querySelector(`input[name="${this.fileName(index)}"]`);
            if (input) {
                input.value = '';
            }
        },
    }));

    Alpine.data('productImages', (existing = []) => ({
        existing: existing.map((item) => ({ path: item.path, url: item.url })),
        newImages: [],
        main: existing.length ? 'existing:' + existing[0].path : null,
        nextId: 1,

        addFiles(event) {
            Array.from(event.target.files).forEach((file) => {
                const id = this.nextId++;
                this.newImages.push({ id, file, url: URL.createObjectURL(file) });
                if (! this.main) {
                    this.main = 'new:' + id;
                }
            });
            this.syncFileInput();
        },

        async removeExisting(path) {
            if (! await confirmRemoveImage('ảnh này')) {
                return;
            }

            this.existing = this.existing.filter((item) => item.path !== path);
            if (this.main === 'existing:' + path) {
                this.resetMain();
            }
        },

        async removeNew(id) {
            if (! await confirmRemoveImage('ảnh này')) {
                return;
            }

            this.newImages = this.newImages.filter((item) => item.id !== id);
            if (this.main === 'new:' + id) {
                this.resetMain();
            }
            this.syncFileInput();
        },

        resetMain() {
            if (this.existing.length) {
                this.main = 'existing:' + this.existing[0].path;
            } else if (this.newImages.length) {
                this.main = 'new:' + this.newImages[0].id;
            } else {
                this.main = null;
            }
        },

        setMainExisting(path) {
            this.main = 'existing:' + path;
        },

        setMainNew(id) {
            this.main = 'new:' + id;
        },

        isMainExisting(path) {
            return this.main === 'existing:' + path;
        },

        isMainNew(id) {
            return this.main === 'new:' + id;
        },

        syncFileInput() {
            const data = new DataTransfer();
            this.newImages.forEach((item) => data.items.add(item.file));
            this.$refs.fileInput.files = data.files;
        },

        get mainPayload() {
            if (! this.main) {
                return '';
            }
            if (this.main.startsWith('existing:')) {
                return this.main;
            }
            const id = parseInt(this.main.slice(4), 10);
            const index = this.newImages.findIndex((item) => item.id === id);
            return index >= 0 ? 'new:' + index : '';
        },
    }));

    Alpine.data('featuredImage', (existing = null, label = 'ảnh này') => ({
        existing: existing ? { path: existing.path, url: existing.url } : null,
        newImage: null,
        removeLabel: label,

        addFile(event) {
            const file = event.target.files?.[0];
            if (! file) {
                return;
            }

            if (this.newImage?.url) {
                URL.revokeObjectURL(this.newImage.url);
            }

            this.newImage = { file, url: URL.createObjectURL(file) };
            this.existing = null;
            this.syncFileInput();
        },

        async removeExisting() {
            if (! await confirmRemoveImage(this.removeLabel)) {
                return;
            }

            this.existing = null;
        },

        async removeNew() {
            if (! await confirmRemoveImage(this.removeLabel)) {
                return;
            }

            if (this.newImage?.url) {
                URL.revokeObjectURL(this.newImage.url);
            }
            this.newImage = null;
            this.syncFileInput();
        },

        syncFileInput() {
            const data = new DataTransfer();
            if (this.newImage) {
                data.items.add(this.newImage.file);
            }
            this.$refs.fileInput.files = data.files;
        },
    }));
});
