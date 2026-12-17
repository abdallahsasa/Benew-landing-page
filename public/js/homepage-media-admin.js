function homepageMediaAdmin({ cases, medical, headers }) {
    function photoEditor(photo) {
        return {
            url: photo?.url ?? '',
            alt_en: photo?.alt_en ?? '',
            alt_ar: photo?.alt_ar ?? '',
            original: photo,
            action: 'keep',
            file: null,
            media_id: '',
        };
    }

    function releasePreview(photo) {
        if (photo?.url.startsWith('blob:')) URL.revokeObjectURL(photo.url);
    }

    function appendPhoto(data, field, photo) {
        if (photo.action === 'keep' && photo.alt_en === (photo.original?.alt_en ?? '')
            && photo.alt_ar === (photo.original?.alt_ar ?? '')) return;
        data.append(field + '[action]', photo.action);
        data.append(field + '[alt_en]', photo.alt_en);
        data.append(field + '[alt_ar]', photo.alt_ar);
        if (photo.file) data.append(field + '[file]', photo.file);
        if (photo.media_id) data.append(field + '[media_id]', photo.media_id);
    }

    return {
        caseResults: cases,
        caseEditor: null,
        medicalPhotos: Object.fromEntries(Object.entries(medical).map(([key, photo]) => [key, photoEditor(photo)])),
        homepageBusy: false,
        homepageError: '',
        homepageLibrary() {
            return this.services.flatMap(service => (service.case_images || []).map(image => ({
                ...image,
                label: {
                    en: service.name_en + ' · ' + (image.caption || '#' + image.id),
                    ar: service.name_ar + ' · ' + (image.caption || '#' + image.id),
                },
            })));
        },
        editHomepageCase(record) {
            releasePreview(this.caseEditor?.before);
            releasePreview(this.caseEditor?.after);
            this.caseEditor = {
                id: record?.id,
                title: record?.title ?? '',
                display_order: record?.display_order ?? 0,
                category: record?.category ?? 'dental',
                published: record?.published ?? false,
                before: photoEditor(record?.before),
                after: photoEditor(record?.after),
            };
            this.homepageError = '';
            this.notice = '';
        },
        chooseHomepageUpload(photo, event) {
            const file = event.target.files[0];
            event.target.value = '';
            if (!file) return;
            releasePreview(photo);
            Object.assign(photo, { action: 'upload', file, media_id: '', url: URL.createObjectURL(file) });
        },
        chooseHomepageLibrary(photo, id) {
            const image = this.homepageLibrary().find(entry => String(entry.id) === id);
            if (!image) {
                releasePreview(photo);
                Object.assign(photo, photoEditor(photo.original));
                return;
            }
            releasePreview(photo);
            Object.assign(photo, { action: 'library', file: null, media_id: id, url: image.image_url });
        },
        removeHomepagePhoto(photo) {
            releasePreview(photo);
            Object.assign(photo, { action: 'remove', url: '', file: null, media_id: '', alt_en: '', alt_ar: '' });
        },
        async homepageRequest(path, method, data, onSuccess) {
            this.homepageBusy = true;
            this.homepageError = '';
            this.notice = '';
            if (method === 'PATCH') data.append('_method', 'PATCH');

            try {
                const response = await fetch('/api/v1/admin/' + path, {
                    method: method === 'PATCH' ? 'POST' : method,
                    headers: headers(),
                    body: data,
                });
                const result = response.headers.get('content-type')?.includes('json')
                    ? await response.json() : null;
                if (!response.ok) {
                    const errors = result?.errors ?? {};
                    const arabic = this.lang === 'ar';
                    if (response.status === 413) {
                        this.homepageError = arabic
                            ? 'حجم الصور معاً تجاوز حدّ الرفع على الخادم. صغّر الصور وجرّب مرة ثانية.'
                            : 'The images exceed the server’s total upload limit. Reduce their size and try again.';
                    } else if ([401, 419].includes(response.status)) {
                        this.homepageError = arabic
                            ? 'انتهت جلسة الدخول. سجّل الدخول مرة ثانية ثم أعد المحاولة.'
                            : 'Your session expired. Sign in again and retry.';
                    } else if (response.status === 422 && Object.keys(errors).length) {
                        this.homepageError = arabic && errors.published?.includes('Publishing requires two distinct photos.')
                            ? 'يتطلب النشر صورتين مختلفتين.'
                            : Object.values(errors).flat().join(' ');
                    } else {
                        this.homepageError = arabic
                            ? `تعذّر حفظ التغييرات (HTTP ${response.status}).`
                            : `Could not save changes (HTTP ${response.status}).`;
                    }
                    return;
                }
                if (!result) {
                    this.homepageError = this.lang === 'ar' ? 'ردّ الخادم غير متوقع.' : 'Unexpected server response.';
                    return;
                }
                onSuccess(result.data);
                this.notice = this.lang === 'ar' ? 'تم حفظ التغييرات.' : 'Changes saved.';
            } catch {
                this.homepageError = this.lang === 'ar' ? 'تعذّر الاتصال بالخادم.' : 'Could not reach the server.';
            } finally {
                this.homepageBusy = false;
            }
        },
        saveHomepageCase() {
            const editor = this.caseEditor;
            const data = new FormData();
            data.append('title', editor.title);
            data.append('display_order', editor.display_order);
            data.append('category', editor.category);
            data.append('published', editor.published ? '1' : '0');
            appendPhoto(data, 'before', editor.before);
            appendPhoto(data, 'after', editor.after);
            this.homepageRequest(editor.id ? 'case-results/' + editor.id : 'case-results', editor.id ? 'PATCH' : 'POST', data, record => {
                this.caseResults = [...this.caseResults.filter(item => item.id !== record.id), record]
                    .sort((a, b) => a.display_order - b.display_order || a.id - b.id);
                this.editHomepageCase(record);
            });
        },
        deleteHomepageCase(record) {
            if (!window.confirm(this.lang === 'ar' ? 'هل تريد حذف هذه الحالة؟' : 'Delete this case?')) return;
            this.homepageRequest('case-results/' + record.id, 'DELETE', null, () => {
                this.caseResults = this.caseResults.filter(item => item.id !== record.id);
                if (this.caseEditor?.id === record.id) {
                    this.editHomepageCase();
                    this.caseEditor = null;
                }
            });
        },
        saveMedicalPhoto(key) {
            const photo = this.medicalPhotos[key];
            const data = new FormData();
            appendPhoto(data, 'photo', photo);
            this.homepageRequest('medical-services/' + key, 'PATCH', data, saved => {
                releasePreview(photo);
                this.medicalPhotos[key] = photoEditor(saved);
            });
        },
    };
}
