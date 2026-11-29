/* learnEDC - interaksi antarmuka (toast, dialog konfirmasi, jam, sidebar, filter tabel, select kustom). */
(() => {
    const toastRegion = document.getElementById('actionToastRegion');
    let activeToastTimer;
    const showToast = (message, type = 'success', action = '') => {
        window.clearTimeout(activeToastTimer);
        toastRegion.replaceChildren();
        const toast = document.createElement('section');
        toast.className = 'action-toast ' + (type === 'error' ? 'is-error' : 'is-success');
        toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
        const art = document.createElement('span');
        art.className = 'action-toast-art';
        art.setAttribute('aria-hidden', 'true');
        art.textContent = action === 'switch_role'
            ? '🔄'
            : (action ? actionEntity(action).icon : (type === 'error' ? '🙈' : '🎉'));
        const copy = document.createElement('span');
        copy.className = 'action-toast-copy';
        const title = document.createElement('strong');
        title.textContent = type === 'error' ? 'Ups, belum berhasil!' : 'Yeay, berhasil!';
        const detail = document.createElement('span');
        detail.textContent = message;
        copy.append(title, detail);
        const close = document.createElement('button');
        close.className = 'action-toast-close';
        close.type = 'button';
        close.setAttribute('aria-label', 'Tutup pemberitahuan');
        close.textContent = '×';
        close.addEventListener('click', () => toast.remove());
        const progress = document.createElement('span');
        progress.className = 'action-toast-progress';
        toast.append(art, copy, close, progress);
        toastRegion.append(toast);
        activeToastTimer = window.setTimeout(() => {
            toast.classList.add('is-leaving');
            window.setTimeout(() => toast.remove(), 220);
        }, 5200);
    };
    const confirmDialog = document.getElementById('actionConfirmDialog');
    const confirmDescription = document.getElementById('actionConfirmDescription');
    const confirmArt = document.getElementById('actionConfirmArt');
    const confirmEyebrow = document.getElementById('actionConfirmEyebrow');
    const confirmTitle = document.getElementById('actionConfirmTitle');
    const confirmAccept = document.getElementById('acceptActionConfirm');
    let pendingForm = null;
    let pendingHref = null;
    const actionEntities = {
        teacher: { label: 'guru', icon: '🧑‍🏫' },
        student: { label: 'siswa', icon: '🎒' },
        class: { label: 'kelas', icon: '🏫' },
        kelas: { label: 'kelas', icon: '🏫' },
        mapel: { label: 'mata pelajaran', icon: '📚' },
        grade_level: { label: 'tingkat kelas', icon: '🔢' },
        tingkat: { label: 'tingkat kelas', icon: '🔢' },
        jadwal: { label: 'jadwal pelajaran', icon: '🗓️' },
        teacher_duty: { label: 'jadwal piket guru', icon: '🧹' },
        class_duty: { label: 'jadwal piket kelas', icon: '🧹' },
        attendance: { label: 'presensi', icon: '📝' },
        presensi: { label: 'presensi', icon: '📝' },
        nilai: { label: 'nilai', icon: '📊' },
        pelanggaran: { label: 'catatan BK', icon: '💬' },
        prestasi: { label: 'prestasi', icon: '🏆' },
        guru: { label: 'guru', icon: '🧑‍🏫' },
        major: { label: 'jurusan', icon: '🎓' },
        announcement: { label: 'pengumuman', icon: '📣' },
        lesson: { label: 'jadwal pelajaran', icon: '🗓️' },
        teacher_duty: { label: 'jadwal piket guru', icon: '🧹' },
        class_duty: { label: 'jadwal piket kelas', icon: '🧹' },
        attendance: { label: 'presensi', icon: '📝' },
        grade: { label: 'nilai', icon: '📊' },
        violation: { label: 'catatan BK', icon: '💬' },
        achievement: { label: 'prestasi', icon: '🏆' },
        profile: { label: 'profil', icon: '👤' },
        jurusan: { label: 'jurusan', icon: '🎓' },
        pengumuman: { label: 'pengumuman', icon: '📣' },
        jenis_pelanggaran: { label: 'jenis pelanggaran', icon: '📋' },
        violation_type: { label: 'jenis pelanggaran', icon: '📋' },
    };
    const actionEntity = (action) => {
        const key = action.replace(/^(save|delete)_/, '');
        return actionEntities[key] || { label: key.replaceAll('_', ' '), icon: '✨' };
    };
    const actionFlash = document.querySelector('.action-flash');
    if (actionFlash) showToast(actionFlash.dataset.message || '', actionFlash.dataset.type || 'success', actionFlash.dataset.action || '');

    const openActionConfirm = ({ operation, entity, message }) => {
        const operationDetails = {
            add: { verb: 'menambahkan', icon: '➕', title: 'Siap menambahkan data?', button: 'Ya, tambahkan' },
            edit: { verb: 'menyimpan perubahan', icon: '✏️', title: 'Simpan perubahan ini?', button: 'Ya, simpan' },
            delete: { verb: 'menghapus', icon: '🗑️', title: 'Yakin mau menghapus?', button: 'Iya, hapus' },
            open: { verb: 'mengedit', icon: '🪄', title: 'Lanjut ke halaman edit?', button: 'Ya, buka' },
        }[operation];
        confirmArt.textContent = operationDetails.icon;
        confirmEyebrow.textContent = operation === 'delete' ? 'CEK DULU YUK!' : 'KONFIRMASI DULU YUK!';
        confirmTitle.textContent = operationDetails.title;
        confirmDescription.textContent = message || `Kamu akan ${operationDetails.verb} ${entity.label}. Lanjutkan?`;
        confirmAccept.textContent = operationDetails.button;
        confirmAccept.classList.toggle('is-destructive', operation === 'delete');
        confirmDialog.showModal();
    };
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (form.dataset.confirmed === 'true') {
            delete form.dataset.confirmed;
            return;
        }
        const action = form.querySelector('input[name="action"]')?.value || '';
        const isDelete = action.startsWith('delete_');
        const isSave = action.startsWith('save_');
        if (!form.dataset.confirm && !isDelete && !isSave) return;
        event.preventDefault();
        pendingForm = form;
        const entity = action ? actionEntity(action) : { label: 'data ini', icon: '✨' };
        const editIdFields = {
            save_profile: 'profile_id',
            save_teacher: 'guru_id',
            save_student: 'siswa_id',
            save_class: 'kelas_id',
            save_mapel: 'mapel_id',
            save_grade_level: 'tingkat_kelas_id',
            save_major: 'jurusan_id',
            save_announcement: 'pengumuman_id',
            save_lesson: 'jadwal_id',
            save_teacher_duty: 'piket_guru_id',
            save_class_duty: 'piket_murid_id',
            save_attendance: 'presensi_id',
            save_grade: 'nilai_id',
            save_violation: 'pelanggaran_id',
            save_achievement: 'prestasi_id',
        };
        const isEdit = action === 'save_profile' || (isSave && Boolean(form.querySelector('input[name="_method"][value="PUT"]')));
        openActionConfirm({
            operation: isDelete ? 'delete' : (isEdit ? 'edit' : 'add'),
            entity,
            message: form.dataset.confirm || '',
        });
    });
    document.addEventListener('click', (event) => {
        const link = event.target.closest('a.btn-action-edit[data-confirm]');
        if (!link) return;
        event.preventDefault();
        pendingHref = link.href;
        const editKey = Array.from(new URL(link.href).searchParams.keys()).find((key) => key.startsWith('edit_')) || '';
        const entity = actionEntity('save_' + editKey.replace(/^edit_/, ''));
        openActionConfirm({ operation: 'open', entity, message: link.dataset.confirm || '' });
    });
    document.getElementById('cancelActionConfirm').addEventListener('click', () => confirmDialog.close());
    document.getElementById('acceptActionConfirm').addEventListener('click', () => {
        if (pendingHref) {
            const href = pendingHref;
            pendingHref = null;
            confirmDialog.close();
            window.location.assign(href);
            return;
        }
        if (!pendingForm) return;
        const form = pendingForm;
        pendingForm = null;
        confirmDialog.close();
        form.dataset.confirmed = 'true';
        form.requestSubmit();
    });
    confirmDialog.addEventListener('close', () => {
        pendingForm = null;
        pendingHref = null;
    });

    const timeElement = document.getElementById('liveTimeClock');
    const dateElement = document.getElementById('liveDateText');
    const zoneElement = document.getElementById('liveTimeZone');
    const zone = Intl.DateTimeFormat().resolvedOptions().timeZone;
    const jakartaZones = {
        'Asia/Jakarta': 'WIB',
        'Asia/Pontianak': 'WIB',
        'Asia/Pangkal_Pinang': 'WIB',
        'Asia/Makassar': 'WITA',
        'Asia/Ujung_Pandang': 'WITA',
        'Asia/Denpasar': 'WITA',
        'Asia/Jayapura': 'WIT',
    };
    const timeFormatter = new Intl.DateTimeFormat('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hourCycle: 'h23'
    });
    const dateFormatter = new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
    const zoneFormatter = new Intl.DateTimeFormat('id-ID', { timeZoneName: 'short' });
    const zonePart = zoneFormatter.formatToParts(new Date()).find((part) => part.type === 'timeZoneName');
    zoneElement.textContent = jakartaZones[zone] || (zonePart ? zonePart.value : zone);
    const updateClock = () => {
        const now = new Date();
        timeElement.textContent = timeFormatter.format(now);
        dateElement.textContent = dateFormatter.format(now);
    };
    updateClock();
    window.setInterval(updateClock, 1000);

    const sidebar = document.getElementById('sidebarAdmin');
    const backdrop = document.getElementById('sidebarBackdrop');
    const close = () => {
        sidebar.classList.remove('open');
        backdrop.classList.remove('show');
    };
    document.getElementById('sidebarToggleBtn').addEventListener('click', () => {
        sidebar.classList.add('open');
        backdrop.classList.add('show');
    });
    document.getElementById('sidebarCloseBtn').addEventListener('click', close);
    backdrop.addEventListener('click', close);
    const logoutLink = document.getElementById('logoutLink');
    const logoutDialog = document.getElementById('logoutDialog');
    const cancelLogout = document.getElementById('cancelLogout');
    logoutLink.addEventListener('click', (event) => {
        event.preventDefault();
        close();
        logoutDialog.showModal();
    });
    cancelLogout.addEventListener('click', () => logoutDialog.close());
    logoutDialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        logoutDialog.close();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && logoutDialog.open) {
            logoutDialog.close();
        }
    });
    logoutDialog.addEventListener('close', () => logoutLink.focus());
    const pageSearchStatus = document.getElementById('pageSearchStatus');
    const pageSearchInputs = Array.from(document.querySelectorAll('.page-search-input'));
    if (pageSearchInputs.length) {
        const searchableTables = Array.from(document.querySelectorAll('.table-wrap'));
        const searchableAnnouncements = Array.from(document.querySelectorAll('.announcement'));
        const searchableGroups = Array.from(document.querySelectorAll('[data-search-group]'));
        const tableFilters = new Map();
        const announcementFilters = new Map();
        let pageQuery = '';

        const createFilterField = (labelText, control) => {
            const label = document.createElement('label');
            label.className = 'table-filter-field';
            const caption = document.createElement('span');
            caption.textContent = labelText;
            label.append(caption, control);
            return label;
        };

        searchableTables.forEach((tableWrap) => {
            const table = tableWrap.querySelector('table');
            const headers = Array.from(table?.querySelectorAll('thead th') || []);
            const rows = Array.from(tableWrap.querySelectorAll('tbody tr'));
            if (!table || !headers.length || !rows.length) return;

            const valueInput = document.createElement('input');
            valueInput.className = 'table-filter-value';
            valueInput.type = 'search';
            valueInput.placeholder = 'Ketik untuk memfilter data...';
            valueInput.setAttribute('aria-label', 'Ketik kata kunci untuk memfilter data');

            const resetButton = document.createElement('button');
            resetButton.className = 'table-filter-reset';
            resetButton.type = 'button';
            resetButton.textContent = 'Reset filter';

            const resultCount = document.createElement('span');
            resultCount.className = 'table-filter-count';
            resultCount.setAttribute('aria-live', 'polite');

            const controls = document.createElement('div');
            controls.className = 'table-filter-bar';
            controls.append(
                createFilterField('Filter data', valueInput),
                resetButton,
                resultCount
            );
            tableWrap.insertBefore(controls, table);
            tableFilters.set(tableWrap, {
                valueInput,
                resultCount,
                totalRows: rows.length
            });
        });

        const announcementParents = new Set(searchableAnnouncements.map((announcement) => announcement.parentElement));
        announcementParents.forEach((container) => {
            if (!container) return;
            const announcements = Array.from(container.querySelectorAll('.announcement'));
            if (!announcements.length) return;

            const valueInput = document.createElement('input');
            valueInput.className = 'announcement-filter-value';
            valueInput.type = 'search';
            valueInput.placeholder = 'Ketik untuk memfilter pengumuman...';
            valueInput.setAttribute('aria-label', 'Ketik kata kunci untuk memfilter pengumuman');

            const resetButton = document.createElement('button');
            resetButton.className = 'table-filter-reset';
            resetButton.type = 'button';
            resetButton.textContent = 'Reset filter';

            const controls = document.createElement('div');
            controls.className = 'announcement-filter-bar';
            controls.append(
                createFilterField('Filter pengumuman', valueInput),
                resetButton
            );
            container.insertBefore(controls, announcements[0]);
            announcementFilters.set(container, { valueInput });
        });

        const applyPageSearch = (value) => {
            pageQuery = value.trim().toLocaleLowerCase('id-ID');
            searchableTables.forEach((tableWrap) => {
                const rows = Array.from(tableWrap.querySelectorAll('tbody tr'));
                let visibleRows = 0;
                const filter = tableFilters.get(tableWrap);
                const columnQuery = filter ? filter.valueInput.value.trim().toLocaleLowerCase('id-ID') : '';
                rows.forEach((row) => {
                    const rowText = row.textContent.toLocaleLowerCase('id-ID');
                    const matches = (!pageQuery || rowText.includes(pageQuery))
                        && (!columnQuery || rowText.includes(columnQuery));
                    row.hidden = !matches;
                    if (matches) visibleRows += 1;
                });
                let emptyState = tableWrap.querySelector('.search-empty-state');
                if (!emptyState) {
                    emptyState = document.createElement('div');
                    emptyState.className = 'empty-state search-empty-state';
                    emptyState.textContent = 'Tidak ada data yang cocok.';
                    emptyState.hidden = true;
                    tableWrap.appendChild(emptyState);
                }
                emptyState.hidden = (!pageQuery && !columnQuery) || visibleRows > 0;
                if (filter) {
                    filter.resultCount.textContent = `Menampilkan ${visibleRows} dari ${filter.totalRows} baris`;
                }
            });
            searchableAnnouncements.forEach((announcement) => {
                const container = announcement.parentElement;
                const filter = announcementFilters.get(container);
                const announcementQuery = filter ? filter.valueInput.value.trim().toLocaleLowerCase('id-ID') : '';
                const matchesPageQuery = !pageQuery || announcement.textContent.toLocaleLowerCase('id-ID').includes(pageQuery);
                const matchesAnnouncementQuery = !announcementQuery || announcement.textContent.toLocaleLowerCase('id-ID').includes(announcementQuery);
                announcement.hidden = !(matchesPageQuery && matchesAnnouncementQuery);
            });
            searchableGroups.forEach((group) => {
                const visibleRows = Array.from(group.querySelectorAll('tbody tr')).some((row) => !row.hidden);
                group.hidden = Boolean(pageQuery || Array.from(group.querySelectorAll('.table-filter-value')).some((input) => input.value.trim())) && !visibleRows;
            });
        };
        tableFilters.forEach((filter) => {
            filter.valueInput.addEventListener('input', () => applyPageSearch(pageQuery));
            filter.valueInput.closest('.table-filter-bar').querySelector('.table-filter-reset').addEventListener('click', () => {
                filter.valueInput.value = '';
                applyPageSearch(pageQuery);
            });
        });
        announcementFilters.forEach((filter, container) => {
            filter.valueInput.addEventListener('input', () => applyPageSearch(pageQuery));
            filter.valueInput.closest('.announcement-filter-bar').querySelector('.table-filter-reset').addEventListener('click', () => {
                filter.valueInput.value = '';
                applyPageSearch(pageQuery);
            });

            const emptyState = document.createElement('div');
            emptyState.className = 'empty-state announcement-filter-empty';
            emptyState.textContent = 'Tidak ada pengumuman yang cocok.';
            emptyState.hidden = true;
            container.appendChild(emptyState);
        });
        const updateAnnouncementEmptyStates = () => {
            announcementFilters.forEach((filter, container) => {
                const announcements = Array.from(container.querySelectorAll('.announcement'));
                const hasVisible = announcements.some((announcement) => !announcement.hidden);
                const isFiltering = Boolean(pageQuery || filter.valueInput.value.trim());
                const emptyState = container.querySelector('.announcement-filter-empty');
                if (emptyState) emptyState.hidden = !isFiltering || hasVisible;
            });
        };
        pageSearchInputs.forEach((pageSearch) => {
            pageSearch.addEventListener('input', () => {
                pageSearchInputs.forEach((input) => {
                    if (input !== pageSearch) input.value = pageSearch.value;
                });
                applyPageSearch(pageSearch.value);
                updateAnnouncementEmptyStates();
            });
        });
        tableFilters.forEach((filter) => {
            filter.valueInput.addEventListener('input', updateAnnouncementEmptyStates);
        });
        announcementFilters.forEach((filter) => {
            filter.valueInput.addEventListener('input', updateAnnouncementEmptyStates);
            filter.valueInput.closest('.announcement-filter-bar').querySelector('.table-filter-reset').addEventListener('click', updateAnnouncementEmptyStates);
        });
        applyPageSearch(pageSearchInputs[0].value);
        updateAnnouncementEmptyStates();
        document.querySelectorAll('.table-filter-bar, .announcement-filter-bar').forEach((filterBar) => filterBar.remove());
        const updateSearchCount = () => {
            if (!pageSearch.value.trim()) {
                pageSearchStatus.textContent = '';
                return;
            }
            const visibleRows = document.querySelectorAll('.table-wrap tbody tr:not([hidden])').length;
            const visibleCards = document.querySelectorAll('.announcement:not([hidden])').length;
            pageSearchStatus.textContent = `${visibleRows + visibleCards} hasil`;
        };
        pageSearch.addEventListener('input', updateSearchCount);
        updateSearchCount();
    }
    const profilePhotoInput = document.getElementById('profilePhotoInput');
    const profilePhotoPreview = document.getElementById('profilePhotoPreview');
    if (profilePhotoInput && profilePhotoPreview) {
        profilePhotoInput.addEventListener('change', () => {
            const file = profilePhotoInput.files?.[0];
            if (!file) return;
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) {
                showToast('Pilih foto JPG, PNG, atau WebP dengan ukuran maksimal 5 MB.', 'error', 'save_profile');
                profilePhotoInput.value = '';
                return;
            }
            const previewUrl = URL.createObjectURL(file);
            const previewImage = document.createElement('img');
            previewImage.src = previewUrl;
            previewImage.alt = 'Pratinjau foto profil';
            previewImage.onload = () => URL.revokeObjectURL(previewUrl);
            profilePhotoPreview.replaceChildren(previewImage);
        });
    }
    const lessonClass = document.getElementById('lesson-class');
    const lessonSubject = document.getElementById('lesson-subject');
    if (lessonClass && lessonSubject) {
        const subjectPlaceholder = lessonSubject.options[0];
        const updateLessonSubjects = () => {
            const gradeId = lessonClass.selectedOptions[0].dataset.gradeId || '';
            const majorId = lessonClass.selectedOptions[0].dataset.majorId || '';
            let availableCount = 0;
            Array.from(lessonSubject.options).slice(1).forEach((option) => {
                const gradeIds = (option.dataset.gradeIds || '').split(',');
                const majorIds = (option.dataset.majorIds || '').split(',');
                const matchesGrade = gradeId !== '' && gradeIds.includes(gradeId);
                const matchesMajor = majorId === '' || majorIds.includes(majorId);
                const available = matchesGrade && matchesMajor;
                option.hidden = !available;
                option.disabled = !available;
                if (available) availableCount += 1;
            });
            subjectPlaceholder.textContent = gradeId && !availableCount
                ? (majorId ? 'Tidak ada mapel untuk tingkat dan jurusan ini' : 'Tidak ada mata pelajaran untuk tingkat ini')
                : 'Pilih mata pelajaran';
            subjectPlaceholder.disabled = Boolean(gradeId) && !availableCount;
            lessonSubject.disabled = !gradeId || !availableCount;
            if (lessonSubject.selectedOptions[0] !== subjectPlaceholder && lessonSubject.selectedOptions[0].disabled) {
                lessonSubject.value = '';
                lessonSubject.dispatchEvent(new Event('change', { bubbles: true }));
            }
        };
        lessonClass.addEventListener('change', () => {
            lessonSubject.value = '';
            updateLessonSubjects();
        });
        updateLessonSubjects();
    }
    const styledSelects = [];
    let styledSelectSequence = 0;
    const closeStyledSelects = (except = null) => {
        styledSelects.forEach((control) => {
            if (control === except || !control.wrapper.classList.contains('is-open')) return;
            control.wrapper.classList.remove('is-open', 'is-open-up');
            control.trigger.setAttribute('aria-expanded', 'false');
            control.menu.hidden = true;
        });
    };
    const enhanceSelect = (select) => {
        if (select.dataset.styledSelect === 'true' || select.multiple || select.size > 1) return;
        select.dataset.styledSelect = 'true';
        const wrapper = document.createElement('div');
        wrapper.className = 'styled-select';
        const trigger = document.createElement('button');
        trigger.className = 'styled-select-trigger';
        trigger.type = 'button';
        trigger.setAttribute('role', 'combobox');
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.setAttribute('aria-autocomplete', 'none');
        const fieldLabel = select.closest('label.field');
        const labelNode = fieldLabel?.querySelector('span');
        const label = labelNode?.textContent?.trim() || select.name || 'Pilihan';
        if (labelNode && !labelNode.id) labelNode.id = `select-label-${++styledSelectSequence}`;
        trigger.setAttribute('aria-label', label);
        if (labelNode?.id) trigger.setAttribute('aria-labelledby', labelNode.id);
        const value = document.createElement('span');
        value.className = 'styled-select-value';
        const menu = document.createElement('div');
        menu.className = 'styled-select-menu';
        menu.id = `styled-select-list-${++styledSelectSequence}`;
        menu.setAttribute('role', 'listbox');
        menu.hidden = true;
        trigger.setAttribute('aria-controls', menu.id);
        if (select.required) trigger.setAttribute('aria-required', 'true');
        select.insertAdjacentElement('beforebegin', wrapper);
        wrapper.append(select, trigger, menu);
        if (fieldLabel) {
            const fieldContainer = document.createElement('div');
            fieldContainer.className = fieldLabel.className;
            while (fieldLabel.firstChild) fieldContainer.appendChild(fieldLabel.firstChild);
            fieldLabel.replaceWith(fieldContainer);
        }
        select.classList.add('styled-select-native');
        select.tabIndex = -1;
        select.setAttribute('aria-hidden', 'true');
        trigger.append(value);
        const control = { select, wrapper, trigger, menu, value, refresh: null };
        let typeahead = '';
        let typeaheadTimer;
        const syncValue = () => {
            const selected = select.selectedOptions[0];
            value.textContent = selected?.textContent?.trim() || 'Pilih...';
            trigger.disabled = select.disabled;
            trigger.classList.toggle('is-placeholder', !select.value);
            trigger.setAttribute('aria-invalid', select.getAttribute('aria-invalid') || 'false');
            menu.querySelectorAll('[role="option"]').forEach((optionButton) => {
                const selectedOption = select.options[Number(optionButton.dataset.optionIndex)];
                const isSelected = selectedOption === selected;
                optionButton.setAttribute('aria-selected', String(isSelected));
                if (isSelected) optionButton.classList.add('is-selected');
                else optionButton.classList.remove('is-selected');
            });
        };
        const selectOption = (option) => {
            if (!option || option.disabled || option.hidden || select.disabled) return;
            select.value = option.value;
            select.dispatchEvent(new Event('change', { bubbles: true }));
            select.dispatchEvent(new Event('input', { bubbles: true }));
            syncValue();
            wrapper.classList.remove('is-open', 'is-open-up');
            trigger.setAttribute('aria-expanded', 'false');
            menu.hidden = true;
            trigger.focus();
        };
        const makeOption = (option, index) => {
            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'styled-select-option';
            item.setAttribute('role', 'option');
            item.dataset.optionIndex = String(index);
            item.dataset.searchText = option.textContent.trim().toLocaleLowerCase('id-ID');
            item.textContent = option.textContent.trim();
            item.disabled = option.disabled;
            item.hidden = option.hidden;
            item.setAttribute('aria-selected', String(option === select.selectedOptions[0]));
            if (option === select.selectedOptions[0]) item.classList.add('is-selected');
            item.addEventListener('click', () => selectOption(option));
            return item;
        };
        const renderOptions = () => {
            menu.replaceChildren();
            Array.from(select.children).forEach((child) => {
                if (child instanceof HTMLOptGroupElement) {
                    const group = document.createElement('div');
                    group.className = 'styled-select-group';
                    group.setAttribute('role', 'group');
                    group.setAttribute('aria-label', child.label);
                    child.querySelectorAll('option').forEach((option) => {
                        const item = makeOption(option, Array.from(select.options).indexOf(option));
                        item.disabled = item.disabled || child.disabled;
                        group.append(item);
                    });
                    menu.append(group);
                } else if (child instanceof HTMLOptionElement) {
                    menu.append(makeOption(child, Array.from(select.options).indexOf(child)));
                }
            });
            syncValue();
        };
        const enabledOptions = () => Array.from(menu.querySelectorAll('[role="option"]:not(:disabled):not([hidden])'));
        const openMenu = (focusSelected = false) => {
            if (select.disabled) return;
            closeStyledSelects(control);
            wrapper.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            menu.hidden = false;
            const bounds = wrapper.getBoundingClientRect();
            const roomBelow = window.innerHeight - bounds.bottom;
            const roomAbove = bounds.top;
            wrapper.classList.toggle('is-open-up', roomBelow < Math.min(menu.scrollHeight, 260) && roomAbove > roomBelow);
            if (focusSelected) {
                const selected = menu.querySelector('[role="option"].is-selected:not(:disabled):not([hidden])');
                (selected || enabledOptions()[0])?.focus();
            }
        };
        control.refresh = renderOptions;
        trigger.addEventListener('click', () => {
            if (menu.hidden) openMenu();
            else {
                wrapper.classList.remove('is-open', 'is-open-up');
                trigger.setAttribute('aria-expanded', 'false');
                menu.hidden = true;
            }
        });
        trigger.addEventListener('keydown', (event) => {
            if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(event.key)) {
                event.preventDefault();
                openMenu(true);
            }
        });
        menu.addEventListener('keydown', (event) => {
            const options = enabledOptions();
            const currentIndex = options.indexOf(document.activeElement);
            let nextIndex = currentIndex;
            if (event.key === 'ArrowDown') nextIndex = Math.min(options.length - 1, currentIndex + 1);
            else if (event.key === 'ArrowUp') nextIndex = Math.max(0, currentIndex - 1);
            else if (event.key === 'Home') nextIndex = 0;
            else if (event.key === 'End') nextIndex = options.length - 1;
            else if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                selectOption(select.options[Number(document.activeElement.dataset.optionIndex)]);
                return;
            } else if (event.key === 'Escape' || event.key === 'Tab') {
                wrapper.classList.remove('is-open', 'is-open-up');
                trigger.setAttribute('aria-expanded', 'false');
                menu.hidden = true;
                trigger.focus();
                return;
            } else if (event.key.length === 1 && !event.ctrlKey && !event.altKey && !event.metaKey) {
                typeahead += event.key.toLocaleLowerCase('id-ID');
                window.clearTimeout(typeaheadTimer);
                typeaheadTimer = window.setTimeout(() => { typeahead = ''; }, 700);
                const match = options.find((optionButton) => optionButton.dataset.searchText.startsWith(typeahead));
                if (match) {
                    event.preventDefault();
                    match.focus();
                }
                return;
            } else {
                return;
            }
            event.preventDefault();
            options[nextIndex]?.focus();
        });
        select.addEventListener('change', syncValue);
        select.form?.addEventListener('reset', () => window.setTimeout(syncValue));
        select.addEventListener('invalid', (event) => {
            event.preventDefault();
            trigger.setAttribute('aria-invalid', 'true');
            openMenu();
            trigger.focus();
        });
        const observer = new MutationObserver(renderOptions);
        observer.observe(select, { childList: true, subtree: true, attributes: true, attributeFilter: ['disabled', 'hidden', 'label', 'selected'] });
        styledSelects.push(control);
        renderOptions();
    };
    document.querySelectorAll('select').forEach(enhanceSelect);
    document.addEventListener('pointerdown', (event) => {
        if (!event.target.closest('.styled-select')) closeStyledSelects();
    });
    document.addEventListener('click', (event) => {
        const option = event.target.closest('.styled-select-option');
        if (option) {
            const wrapper = option.closest('.styled-select');
            const trigger = wrapper?.querySelector('.styled-select-trigger');
            if (trigger) trigger.focus();
        }
    });
})();
