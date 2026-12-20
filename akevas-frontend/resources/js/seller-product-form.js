/**
 * Gestionnaire interactif de création et d'édition produit vendeur (fidèle à akevas-seller).
 * Utilise window.akevasCompressImage pour compresser toutes les photos avant l'envoi.
 */
function createEmptyFrame(isColorOnly = false) {
    return {
        id: `frame-${Date.now()}-${Math.random().toString(36).slice(2, 7)}`,
        isNew: true,
        color: { id: 0, name: '', hex: '#000000' },
        sizes: [],
        images: [],
        quantity: 0,
        price: 0,
        isColorOnly,
    };
}

function normalizeColorList(colors) {
    return (Array.isArray(colors) ? colors : []).map((c) => ({
        id: Number(c.id),
        name: c.value || c.name || '',
        hex: c.hex_color || c.hex || '#cccccc',
    }));
}

function normalizeCategoryList(items) {
    return (Array.isArray(items) ? items : []).map((c) => ({
        id: Number(c.id),
        label: c.category_name || c.name || '',
    }));
}

function sellerProductForm(config) {
    const product = config.product || {};
    const initialMode = config.mode === 'edit' ? 'edit' : 'create';
    const colors = normalizeColorList(config.colors);
    const availableAttributes = Array.isArray(config.availableAttributes) ? config.availableAttributes : [];

    // Hydrater les frames existantes (en édition) ou une frame vierge (en création)
    const rawFrames = Array.isArray(product.variation_frames) ? product.variation_frames : [];
    const hydratedFrames = rawFrames.map((f) => ({
        id: String(f.id || `frame-${Date.now()}`),
        isNew: Boolean(f.isNew),
        color: {
            id: Number(f.color?.id || 0),
            name: f.color?.name || '',
            hex: f.color?.hex || '#000000',
        },
        sizes: Array.isArray(f.sizes) ? f.sizes.map((s) => ({
            id: Number(s.id),
            name: s.name || '',
            quantity: Number(s.quantity || 0),
            price: Number(s.price || 0),
            wholesalePrices: Array.isArray(s.wholesalePrices) ? s.wholesalePrices : [],
        })) : [],
        images: Array.isArray(f.images) ? f.images.map((img) => ({
            type: 'existing',
            url: img.url || img,
            id: img.id ?? null,
        })) : [],
        quantity: Number(f.quantity || 0),
        price: Number(f.price || 0),
        isColorOnly: Boolean(f.isColorOnly),
    }));

    const initialWholesalePrices = Array.isArray(product.wholesale_prices) && product.wholesale_prices.length > 0
        ? product.wholesale_prices.map((wp) => ({
            min_quantity: Number(wp.min_quantity || 10),
            wholesale_price: Number(wp.wholesale_price || 0),
        }))
        : [{ min_quantity: 10, wholesale_price: 0 }];

    const initialAttrPrices = {};
    if (product.attribute_value_prices && typeof product.attribute_value_prices === 'object') {
        Object.entries(product.attribute_value_prices).forEach(([k, v]) => {
            initialAttrPrices[Number(k)] = Number(v || 0);
        });
    }

    const initialAttrWholesale = {};
    if (product.attribute_value_wholesale_prices && typeof product.attribute_value_wholesale_prices === 'object') {
        Object.entries(product.attribute_value_wholesale_prices).forEach(([k, v]) => {
            if (Array.isArray(v)) {
                initialAttrWholesale[Number(k)] = v.map((wp) => ({
                    min_quantity: Number(wp.min_quantity || 10),
                    wholesale_price: Number(wp.wholesale_price || 0),
                }));
            }
        });
    }

    const matchedAttr = availableAttributes.find(
        (a) => Number(a.attribute_id) === Number(product.attribute_id || 0),
    );

    return {
        mode: initialMode,
        submitUrl: config.submitUrl,
        cancelUrl: config.cancelUrl,
        categoriesUrlTemplate: config.categoriesUrlTemplate,
        subCategoriesUrl: config.subCategoriesUrl,
        attributeValuesUrlTemplate: config.attributeValuesUrlTemplate,

        // Modale Type & Mode de vente (ProductTypeModal)
        showTypeModal: Boolean(config.showTypeModal),
        modalStep: 'type',
        modalSelectedType: config.productType || null,
        modalIsWholesale: config.isWholesale ?? null,
        modalIsOnlyWhole: config.isOnlyWhole ?? null,

        // Type & Mode de vente actifs
        productType: config.productType || 'simple',
        isWholesale: Boolean(config.isWholesale),
        isOnlyWhole: config.isOnlyWhole !== null && config.isOnlyWhole !== undefined ? Boolean(config.isOnlyWhole) : false,

        // Champs de base
        productId: product.id ?? null,
        name: product.name || '',
        price: product.price || '',
        stock: product.stock || '',
        description: product.description || '',
        gender: Number(product.gender || 0),
        whatsappNumber: product.whatsapp_number || '',
        city: product.city ? String(product.city) : '',

        // Catégories & sous-catégories
        availableCategories: normalizeCategoryList(config.initialCategories),
        availableSubCategories: normalizeCategoryList(config.initialSubCategories),
        selectedCategories: Array.isArray(product.categories) ? product.categories.map(Number) : [],
        selectedSubCategories: Array.isArray(product.sub_categories) ? product.sub_categories.map(Number) : [],
        loadingCategories: false,
        loadingSubCategories: false,
        catOpen: false,
        subCatOpen: false,
        catSearch: '',
        subCatSearch: '',

        // Prix de gros (simple ou colorOnly)
        wholesalePrices: initialWholesalePrices,

        // Images produit simple
        featuredImageFile: null,
        featuredImagePreview: product.featured_image_url || null,
        existingImages: Array.isArray(product.existing_images) ? [...product.existing_images] : [],
        newGalleryImages: [], // [{ file, preview }]
        imagesToDelete: [],
        compressingFeatured: false,
        compressingGallery: false,

        // Attributs & variations
        colors,
        availableAttributes,
        selectedAttributeType: product.attribute_type || null, // 'colorOnly' | 'colorAndAttribute'
        selectedAttributeId: product.attribute_id ? Number(product.attribute_id) : null,
        selectedAttributeName: matchedAttr ? (matchedAttr.attribute_name || 'Attribut') : 'Attribut',
        attributeValueGroups: Array.isArray(config.initialAttributeGroups) ? config.initialAttributeGroups : [],
        loadingAttributeGroups: false,
        globalColorPrice: Number(product.global_color_price || 0),
        attributeValuePrices: initialAttrPrices,
        attributeValueWholesalePrices: initialAttrWholesale,
        variationFrames: hydratedFrames,
        variationImagesToDelete: {}, // { frameId: [imageId, ...] }

        // Modale de configuration d'une variation (VariationConfigModal)
        isVariationModalOpen: false,
        pendingVariation: null,
        varModalQty: 1,
        varModalPrice: 0,
        varModalWholesale: [{ min_quantity: 10, wholesale_price: 0 }],
        varModalError: '',

        // État global
        submitting: false,
        formError: '',
        toastMessage: '',

        notify(msg) {
            this.toastMessage = msg;
            setTimeout(() => {
                if (this.toastMessage === msg) {
                    this.toastMessage = '';
                }
            }, 3500);
        },

        showError(msg) {
            this.formError = msg;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        // === ProductTypeModal ===
        openTypeModal() {
            this.modalStep = 'type';
            this.modalSelectedType = this.productType;
            this.modalIsWholesale = this.isWholesale;
            this.modalIsOnlyWhole = this.isOnlyWhole;
            this.showTypeModal = true;
        },

        selectWholesaleMode(isWhole) {
            this.modalIsWholesale = isWhole;
            this.modalIsOnlyWhole = isWhole;
        },

        confirmTypeModal() {
            if (this.modalStep === 'type') {
                if (!this.modalSelectedType) return;
                this.modalStep = 'wholesale';
                return;
            }
            if (this.modalIsWholesale === null) return;

            this.productType = this.modalSelectedType || 'simple';
            this.isWholesale = Boolean(this.modalIsWholesale);
            this.isOnlyWhole = Boolean(this.modalIsOnlyWhole);
            this.showTypeModal = false;

            // Synchroniser l'URL (comme CreateProductPage.tsx)
            if (this.mode === 'create' && window.history?.replaceState) {
                const params = new URLSearchParams(window.location.search);
                params.set('type', this.productType);
                params.set('sale', this.isWholesale ? '1' : '0');
                params.set('isOnlyWhole', this.isOnlyWhole ? '1' : '0');
                window.history.replaceState({}, '', `${window.location.pathname}?${params.toString()}`);
            }

            if (this.productType === 'variable' && this.variationFrames.length === 0) {
                this.addVariationFrame();
            }
        },

        backTypeModal() {
            if (this.modalStep === 'wholesale') {
                this.modalStep = 'type';
            }
        },

        // === Paliers prix de gros ===
        addWholesalePrice() {
            this.wholesalePrices.push({ min_quantity: 0, wholesale_price: 0 });
        },

        removeWholesalePrice(index) {
            if (this.wholesalePrices.length > 1) {
                this.wholesalePrices.splice(index, 1);
            }
        },

        // === Catégories & sous-catégories ===
        get filteredCategories() {
            const q = this.catSearch.trim().toLowerCase();
            if (!q) return this.availableCategories;
            return this.availableCategories.filter((c) => c.label.toLowerCase().includes(q));
        },

        get filteredSubCategories() {
            const q = this.subCatSearch.trim().toLowerCase();
            if (!q) return this.availableSubCategories;
            return this.availableSubCategories.filter((c) => c.label.toLowerCase().includes(q));
        },

        categoryLabel(id) {
            const found = this.availableCategories.find((c) => c.id === Number(id));
            return found ? found.label : `#${id}`;
        },

        subCategoryLabel(id) {
            const found = this.availableSubCategories.find((c) => c.id === Number(id));
            return found ? found.label : `#${id}`;
        },

        async onGenderChange() {
            this.selectedCategories = [];
            this.selectedSubCategories = [];
            this.availableCategories = [];
            this.availableSubCategories = [];

            if (!this.gender || Number(this.gender) <= 0) {
                return;
            }

            this.loadingCategories = true;
            try {
                const url = this.categoriesUrlTemplate.replace('__GENDER__', encodeURIComponent(String(this.gender)));
                const res = await fetch(url, { headers: { Accept: 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                this.availableCategories = normalizeCategoryList(data.categories || data);
            } catch {
                this.availableCategories = [];
            } finally {
                this.loadingCategories = false;
            }
        },

        async toggleCategory(id) {
            const numId = Number(id);
            const idx = this.selectedCategories.indexOf(numId);
            if (idx >= 0) {
                this.selectedCategories.splice(idx, 1);
            } else {
                this.selectedCategories.push(numId);
            }
            await this.loadSubCategories();
        },

        async loadSubCategories() {
            if (this.selectedCategories.length === 0 || !this.gender) {
                this.availableSubCategories = [];
                this.selectedSubCategories = [];
                return;
            }

            this.loadingSubCategories = true;
            try {
                const qs = new URLSearchParams({
                    categories: this.selectedCategories.join(','),
                    gender: String(this.gender),
                });
                const res = await fetch(`${this.subCategoriesUrl}?${qs.toString()}`, {
                    headers: { Accept: 'application/json' },
                });
                if (!res.ok) return;
                const data = await res.json();
                this.availableSubCategories = normalizeCategoryList(data.categories || []);
                const validIds = new Set(this.availableSubCategories.map((c) => c.id));
                this.selectedSubCategories = this.selectedSubCategories.filter((id) => validIds.has(Number(id)));
            } catch {
                this.availableSubCategories = [];
            } finally {
                this.loadingSubCategories = false;
            }
        },

        toggleSubCategory(id) {
            const numId = Number(id);
            const idx = this.selectedSubCategories.indexOf(numId);
            if (idx >= 0) {
                this.selectedSubCategories.splice(idx, 1);
            } else {
                this.selectedSubCategories.push(numId);
            }
        },

        // === Compression & images produit simple ===
        async compressFile(file) {
            if (typeof window.akevasCompressImage === 'function') {
                return window.akevasCompressImage(file, {
                    maxWidth: 1600,
                    maxHeight: 1600,
                    quality: 0.8,
                    maxSizeMB: 1.2,
                });
            }
            return file;
        },

        async handleFeaturedImage(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            this.compressingFeatured = true;
            try {
                const compressed = await this.compressFile(file);
                if (this.featuredImageFile && this.featuredImagePreview?.startsWith('blob:')) {
                    URL.revokeObjectURL(this.featuredImagePreview);
                }
                this.featuredImageFile = compressed;
                this.featuredImagePreview = URL.createObjectURL(compressed);
                if (compressed.size < file.size) {
                    this.notify('Image compressée et prête.');
                }
            } finally {
                this.compressingFeatured = false;
                event.target.value = '';
            }
        },

        removeFeaturedImage() {
            if (this.featuredImageFile && this.featuredImagePreview?.startsWith('blob:')) {
                URL.revokeObjectURL(this.featuredImagePreview);
            }
            this.featuredImageFile = null;
            this.featuredImagePreview = null;
        },

        async handleGalleryImages(event) {
            const files = Array.from(event.target.files || []);
            if (files.length === 0) return;

            const maxImages = 6;
            const currentCount = this.existingImages.length + this.newGalleryImages.length;
            if (currentCount + files.length > maxImages) {
                this.showError(`Vous ne pouvez sélectionner que ${maxImages} images au total.`);
                event.target.value = '';
                return;
            }

            this.compressingGallery = true;
            try {
                for (const file of files) {
                    const compressed = await this.compressFile(file);
                    this.newGalleryImages.push({
                        file: compressed,
                        preview: URL.createObjectURL(compressed),
                    });
                }
                this.notify(`${files.length} image(s) ajoutée(s).`);
            } finally {
                this.compressingGallery = false;
                event.target.value = '';
            }
        },

        removeExistingImage(index) {
            const img = this.existingImages[index];
            if (img && img.id !== null && img.id !== undefined) {
                this.imagesToDelete.push(img.id);
            }
            this.existingImages.splice(index, 1);
        },

        removeNewGalleryImage(index) {
            const img = this.newGalleryImages[index];
            if (img?.preview?.startsWith('blob:')) {
                URL.revokeObjectURL(img.preview);
            }
            this.newGalleryImages.splice(index, 1);
        },

        // === Attributs & variations ===
        setAttributeType(type) {
            if (this.selectedAttributeType === type) return;
            this.selectedAttributeType = type;
            if (type === 'colorOnly') {
                this.selectedAttributeId = null;
                this.selectedAttributeName = 'Attribut';
                this.attributeValueGroups = [];
            }
            this.variationFrames = [createEmptyFrame(type === 'colorOnly')];
        },

        resetAttributes() {
            this.selectedAttributeType = null;
            this.selectedAttributeId = null;
            this.selectedAttributeName = 'Attribut';
            this.attributeValueGroups = [];
            this.variationFrames = [];
            this.attributeValuePrices = {};
            this.attributeValueWholesalePrices = {};
        },

        async selectAttributeCategory(attr) {
            const attrId = Number(attr.attribute_id);
            const changed = this.selectedAttributeId !== attrId;
            this.selectedAttributeId = attrId;
            this.selectedAttributeName = attr.attribute_name || 'Attribut';

            this.loadingAttributeGroups = true;
            try {
                const url = this.attributeValuesUrlTemplate.replace('__ATTR__', encodeURIComponent(String(attrId)));
                const res = await fetch(url, { headers: { Accept: 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                this.attributeValueGroups = Array.isArray(data.groups) ? data.groups : [];
            } catch {
                this.attributeValueGroups = [];
            } finally {
                this.loadingAttributeGroups = false;
            }

            if (changed && (this.mode === 'create' || this.variationFrames.length === 0)) {
                this.variationFrames = [createEmptyFrame(false)];
                this.attributeValuePrices = {};
                this.attributeValueWholesalePrices = {};
            }
        },

        addVariationFrame() {
            this.variationFrames.push(createEmptyFrame(this.selectedAttributeType === 'colorOnly'));
        },

        removeVariationFrame(frameId) {
            this.variationFrames = this.variationFrames.filter((f) => f.id !== frameId);
        },

        availableColorsForFrame(frame) {
            const usedByOthers = new Set(
                this.variationFrames
                    .filter((f) => f.id !== frame.id && Number(f.color?.id || 0) > 0)
                    .map((f) => Number(f.color.id)),
            );
            return this.colors.filter((c) => !usedByOthers.has(c.id));
        },

        updateFrameColor(frame, colorId) {
            const numId = Number(colorId);
            const found = this.colors.find((c) => c.id === numId);
            if (found) {
                frame.color = { id: found.id, name: found.name, hex: found.hex };
            } else {
                frame.color = { id: 0, name: '', hex: '#000000' };
            }
        },

        availableValuesInGroup(frame, group) {
            const usedIds = new Set((frame.sizes || []).map((s) => Number(s.id)));
            return (group.values || []).filter((v) => !usedIds.has(Number(v.id)));
        },

        findAttributeValue(valueId) {
            const numId = Number(valueId);
            for (const group of this.attributeValueGroups) {
                const found = (group.values || []).find((v) => Number(v.id) === numId);
                if (found) return found;
            }
            return null;
        },

        onPickAttributeValue(frame, valueId, selectEl = null) {
            const numId = Number(valueId);
            if (!numId) return;
            const val = this.findAttributeValue(numId);
            if (selectEl) {
                selectEl.value = '';
            }
            if (!val) return;

            this.openVariationModal(frame, {
                attributeValueId: numId,
                attributeValueName: `${val.value}${val.label ? ' ' + val.label : ''}`.trim(),
                quantity: 1,
                price: this.attributeValuePrices[numId] ?? 0,
                wholesalePrices: this.attributeValueWholesalePrices[numId] || [],
            });
        },

        openEditAttributeModal(frame, sizeItem) {
            const val = this.findAttributeValue(sizeItem.id);
            this.openVariationModal(frame, {
                attributeValueId: Number(sizeItem.id),
                attributeValueName: val ? `${val.value}${val.label ? ' ' + val.label : ''}`.trim() : sizeItem.name,
                quantity: Number(sizeItem.quantity || 1),
                price: this.attributeValuePrices[sizeItem.id] ?? Number(sizeItem.price || 0),
                wholesalePrices: this.attributeValueWholesalePrices[sizeItem.id] || sizeItem.wholesalePrices || [],
            });
        },

        openVariationModal(frame, data) {
            this.pendingVariation = {
                frameId: frame.id,
                colorName: frame.color?.name || 'Couleur',
                colorHex: frame.color?.hex || '#000000',
                attributeValueId: data.attributeValueId,
                attributeValueName: data.attributeValueName,
            };
            this.varModalQty = Number(data.quantity || 1);
            this.varModalPrice = Number(data.price || 0);
            this.varModalWholesale = Array.isArray(data.wholesalePrices) && data.wholesalePrices.length > 0
                ? data.wholesalePrices.map((wp) => ({
                    min_quantity: Number(wp.min_quantity || 10),
                    wholesale_price: Number(wp.wholesale_price || 0),
                }))
                : [{ min_quantity: 10, wholesale_price: 0 }];
            this.varModalError = '';
            this.isVariationModalOpen = true;
        },

        closeVariationModal() {
            this.isVariationModalOpen = false;
            this.pendingVariation = null;
            this.varModalError = '';
        },

        addVarModalWholesale() {
            this.varModalWholesale.push({ min_quantity: 0, wholesale_price: 0 });
        },

        removeVarModalWholesale(index) {
            if (this.varModalWholesale.length > 1) {
                this.varModalWholesale.splice(index, 1);
            }
        },

        confirmVariationModal() {
            if (!this.pendingVariation) return;

            const qty = Number(this.varModalQty);
            const price = Number(this.varModalPrice);

            if (!qty || qty <= 0) {
                this.varModalError = 'La quantité en stock doit être supérieure à 0.';
                return;
            }
            if (isNaN(price) || price < 0) {
                this.varModalError = 'Le prix unitaire ne peut pas être négatif.';
                return;
            }

            if (this.isWholesale) {
                if (this.varModalWholesale.length === 0) {
                    this.varModalError = 'Veuillez ajouter au moins un palier de prix de gros.';
                    return;
                }
                for (const wp of this.varModalWholesale) {
                    if (!wp.min_quantity || Number(wp.min_quantity) <= 0 || !wp.wholesale_price || Number(wp.wholesale_price) <= 0) {
                        this.varModalError = 'Veuillez vérifier les quantités minimales et les prix de gros.';
                        return;
                    }
                }
            }

            const { frameId, attributeValueId, attributeValueName } = this.pendingVariation;
            const frame = this.variationFrames.find((f) => f.id === frameId);
            if (frame) {
                const existingIdx = frame.sizes.findIndex((s) => Number(s.id) === Number(attributeValueId));
                const wpCopy = this.isWholesale
                    ? this.varModalWholesale.map((wp) => ({
                        min_quantity: Number(wp.min_quantity),
                        wholesale_price: Number(wp.wholesale_price),
                    }))
                    : [];

                if (existingIdx >= 0) {
                    frame.sizes[existingIdx] = {
                        ...frame.sizes[existingIdx],
                        quantity: qty,
                        price,
                        wholesalePrices: wpCopy,
                    };
                } else {
                    frame.sizes.push({
                        id: Number(attributeValueId),
                        name: attributeValueName,
                        quantity: qty,
                        price,
                        wholesalePrices: wpCopy,
                    });
                }

                this.attributeValuePrices[attributeValueId] = price;
                if (this.isWholesale) {
                    this.attributeValueWholesalePrices[attributeValueId] = wpCopy;
                }
            }

            this.closeVariationModal();
        },

        removeAttributeValueFromFrame(frame, attrId) {
            frame.sizes = frame.sizes.filter((s) => Number(s.id) !== Number(attrId));
        },

        async handleVariationImages(frame, event) {
            const files = Array.from(event.target.files || []);
            if (files.length === 0) return;

            const maxPerVar = 3;
            if (frame.images.length + files.length > maxPerVar) {
                this.showError(`Vous ne pouvez sélectionner que ${maxPerVar} images par variation.`);
                event.target.value = '';
                return;
            }

            for (const file of files) {
                const compressed = await this.compressFile(file);
                frame.images.push({
                    type: 'new',
                    file: compressed,
                    preview: URL.createObjectURL(compressed),
                });
            }
            this.notify(`${files.length} image(s) ajoutée(s) à la variation.`);
            event.target.value = '';
        },

        removeVariationImage(frame, imgIndex) {
            const img = frame.images[imgIndex];
            if (!img) return;
            if (img.type === 'existing' && img.id !== null && img.id !== undefined) {
                if (!this.variationImagesToDelete[frame.id]) {
                    this.variationImagesToDelete[frame.id] = [];
                }
                this.variationImagesToDelete[frame.id].push(img.id);
            } else if (img.type === 'new' && img.preview?.startsWith('blob:')) {
                URL.revokeObjectURL(img.preview);
            }
            frame.images.splice(imgIndex, 1);
        },

        // === Validation & Soumission FormData ===
        validateForm() {
            if (!this.name.trim()) return 'Le nom du produit est obligatoire.';
            if (!this.description.trim()) return 'La description du produit est obligatoire.';
            if (!this.gender || Number(this.gender) <= 0) return 'Le genre du produit est obligatoire.';
            if (this.selectedCategories.length === 0) return 'Veuillez sélectionner au moins une catégorie.';
            if (this.selectedSubCategories.length === 0) return 'Veuillez sélectionner au moins une sous-catégorie.';
            if (!this.whatsappNumber.trim()) return 'Le numéro WhatsApp est obligatoire.';
            if (!this.city) return 'La ville cible est obligatoire.';

            if (this.productType === 'simple') {
                if (this.stock === '' || Number(this.stock) < 0) return 'La quantité de stock est obligatoire.';
                if (!(this.isWholesale && this.isOnlyWhole) && (!this.price || Number(this.price) <= 0)) {
                    return 'Le prix du produit est obligatoire.';
                }
                if (this.isWholesale && this.wholesalePrices.some((p) => Number(p.min_quantity) <= 0 || Number(p.wholesale_price) <= 0)) {
                    return 'Les quantités minimales et prix de gros doivent être supérieurs à 0.';
                }
                if (this.mode === 'create' && !this.featuredImageFile) {
                    return 'La photo mise en avant est obligatoire.';
                }
                if (this.mode === 'create' && this.newGalleryImages.length === 0) {
                    return 'Veuillez ajouter au moins une image à la galerie.';
                }
                return '';
            }

            // Variable product validations
            if (!this.selectedAttributeType) return 'Veuillez choisir un type de variation.';
            if (this.variationFrames.length === 0) return 'Veuillez ajouter au moins une variation.';

            for (const frame of this.variationFrames) {
                if (!frame.color?.id || Number(frame.color.id) <= 0) {
                    return 'Chaque variation doit avoir une couleur.';
                }
                if (frame.images.length === 0) {
                    return 'Chaque variation doit avoir au moins une image.';
                }
            }

            if (this.selectedAttributeType === 'colorOnly') {
                if (!this.globalColorPrice || Number(this.globalColorPrice) <= 0) {
                    return 'Veuillez renseigner le prix global pour toutes les couleurs.';
                }
                if (this.variationFrames.some((f) => !f.quantity || Number(f.quantity) <= 0)) {
                    return 'La quantité de chaque couleur doit être supérieure à 0.';
                }
                if (this.isWholesale && this.wholesalePrices.some((p) => Number(p.min_quantity) <= 0 || Number(p.wholesale_price) <= 0)) {
                    return 'Les quantités minimales et prix de gros doivent être supérieurs à 0.';
                }
            } else {
                if (!this.selectedAttributeId) return 'Veuillez sélectionner une catégorie d\'attribut.';
                for (const frame of this.variationFrames) {
                    if (frame.sizes.length === 0) {
                        return 'Chaque variation doit avoir au moins une valeur d\'attribut (taille/pointure).';
                    }
                    for (const size of frame.sizes) {
                        if (!size.quantity || Number(size.quantity) <= 0) {
                            return `La quantité pour "${size.name}" doit être supérieure à 0.`;
                        }
                        const unitPrice = this.attributeValuePrices[size.id] ?? size.price;
                        if (!unitPrice || Number(unitPrice) <= 0) {
                            return `Veuillez définir un prix valide pour "${size.name}".`;
                        }
                        if (this.isWholesale) {
                            const wps = this.attributeValueWholesalePrices[size.id] || size.wholesalePrices || [];
                            if (wps.length === 0 || wps.some((wp) => Number(wp.min_quantity) <= 0 || Number(wp.wholesale_price) <= 0)) {
                                return `Veuillez configurer des prix de gros valides pour "${size.name}".`;
                            }
                        }
                    }
                }
            }

            return '';
        },

        async submitForm() {
            this.formError = '';
            const validationError = this.validateForm();
            if (validationError) {
                this.showError(validationError);
                return;
            }

            this.submitting = true;
            try {
                const formData = new FormData();
                formData.append('product_name', this.name.trim());
                formData.append('product_description', this.description.trim());
                formData.append('product_gender', String(this.gender));
                formData.append('whatsapp_number', this.whatsappNumber.trim());
                formData.append('product_residence', String(this.city));
                formData.append('type', this.productType);
                formData.append('is_wholesale', this.isWholesale ? '1' : '0');
                formData.append('is_only_wholesale', this.isOnlyWhole ? '1' : '0');

                if (this.productType === 'simple') {
                    formData.append('product_price', String(this.price || 0));
                    formData.append('product_quantity', String(this.stock || 0));
                }

                if (this.isWholesale && (this.productType === 'simple' || this.selectedAttributeType === 'colorOnly')) {
                    formData.append('wholesale_prices', JSON.stringify(this.wholesalePrices));
                }

                if (this.featuredImageFile) {
                    formData.append('product_profile', this.featuredImageFile);
                }

                this.newGalleryImages.forEach((img) => {
                    formData.append('images[]', img.file);
                });

                this.selectedCategories.forEach((id) => formData.append('categories[]', String(id)));
                this.selectedSubCategories.forEach((id) => formData.append('sub_categories[]', String(id)));

                if (this.mode === 'create') {
                    if (this.productType === 'variable') {
                        const grouped = this.variationFrames.map((frame) => {
                            const entry = {
                                color: {
                                    id: Number(frame.color.id),
                                    name: frame.color.name,
                                    hex: frame.color.hex,
                                },
                                sizes: [],
                                shoeSizes: [],
                            };

                            if (this.selectedAttributeType === 'colorAndAttribute') {
                                entry.sizes = frame.sizes.map((s) => ({
                                    id: Number(s.id),
                                    name: s.name,
                                    quantity: Number(s.quantity),
                                    price: Number(this.attributeValuePrices[s.id] ?? s.price ?? 0),
                                    is_wholesale: this.isWholesale,
                                    wholesale_prices: this.attributeValueWholesalePrices[s.id] || s.wholesalePrices || [],
                                }));
                            } else {
                                entry.price = Number(this.globalColorPrice || 0);
                                entry.quantity = Number(frame.quantity || 0);
                            }

                            return entry;
                        });

                        formData.append('variations', JSON.stringify(grouped));

                        this.variationFrames.forEach((frame) => {
                            let idx = 0;
                            frame.images.forEach((img) => {
                                if (img.type === 'new' && img.file) {
                                    formData.append(`color_${frame.color.id}_image_${idx}`, img.file);
                                    idx++;
                                }
                            });
                        });
                    }
                } else {
                    // Mode édition : format exact attendu par Seller\ProductController::update()
                    if (this.imagesToDelete.length > 0) {
                        formData.append('images_to_delete', JSON.stringify(this.imagesToDelete));
                    }
                    if (Object.keys(this.variationImagesToDelete).length > 0) {
                        formData.append('variation_images_to_delete', JSON.stringify(this.variationImagesToDelete));
                    }

                    if (this.productType === 'variable') {
                        const isColorOnly = this.selectedAttributeType === 'colorOnly';
                        const payload = this.variationFrames.map((frame) => ({
                            id: frame.isNew || String(frame.id).startsWith('frame-') ? null : frame.id,
                            tempId: frame.id,
                            productId: this.productId,
                            color_id: Number(frame.color.id),
                            sizes: isColorOnly ? [] : frame.sizes.map((s) => ({
                                id: Number(s.id),
                                quantity: Number(s.quantity),
                                price: Number(this.attributeValuePrices[s.id] ?? s.price ?? 0),
                                wholesalePrices: this.attributeValueWholesalePrices[s.id] || s.wholesalePrices || [],
                            })),
                            shoeSizes: [],
                            quantity: isColorOnly ? Number(frame.quantity || 0) : 0,
                            price: isColorOnly ? Number(this.globalColorPrice || frame.price || 0) : 0,
                            isColorOnly,
                        }));

                        formData.append('variations', JSON.stringify(payload));

                        this.variationFrames.forEach((frame) => {
                            let idx = 0;
                            frame.images.forEach((img) => {
                                if (img.type === 'new' && img.file) {
                                    formData.append(`variation_images[${frame.id}][${idx}]`, img.file);
                                    idx++;
                                }
                            });
                        });
                    }
                }

                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch(this.submitUrl, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                if (res.status === 413) {
                    this.showError('Les images sont trop volumineuses pour être envoyées. Réessayez avec des photos plus légères.');
                    return;
                }

                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                    this.showError(data.message || firstErr || 'Une erreur est survenue lors de l\'enregistrement du produit.');
                    return;
                }

                if (data.redirect) {
                    window.location.href = data.redirect;
                    return;
                }

                window.location.href = this.cancelUrl;
            } catch {
                this.showError('Erreur réseau. Veuillez vérifier votre connexion et réessayer.');
            } finally {
                this.submitting = false;
            }
        },
    };
}

window.sellerProductForm = sellerProductForm;
document.addEventListener('alpine:init', () => {
    if (window.Alpine) {
        window.Alpine.data('sellerProductForm', sellerProductForm);
    }
});
