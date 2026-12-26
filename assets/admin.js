(() => {
  'use strict';
  let csrfToken = null;
  let currentUser = '';
  let permissions = {};
  let currentPageId = null;
  let currentPage = 1;
  let currentPageCount = 1;
  let currentSearch = '';
  let currentStatus = '';
  let currentCategory = '';
  let currentContentType = 'PAGE';
  let seoOnlyMode = false;

  const byId = (id) => document.getElementById(id);
  const loginView = byId('login-view');
  const workspaceView = byId('workspace-view');
  const loginMessage = byId('login-message');
  const workspaceMessage = byId('workspace-message');
  const views = ['dashboard-view','pages-view','navigation-view','editor-view','no-access-view'];
  const showMessage = (node, text, success = false) => {
    node.textContent = text || '';
    node.classList.toggle('success', Boolean(success));
  };
  const showLogin = (message = '') => {
    csrfToken = null; currentUser = ''; permissions = {}; currentPageId = null;
    workspaceView.hidden = true; byId('logout-button').hidden = true; loginView.hidden = false;
    showMessage(loginMessage, message);
  };
  const showWorkspace = () => {
    loginView.hidden = true; workspaceView.hidden = false; byId('logout-button').hidden = false;
    byId('principal-name').textContent = currentUser || 'Akun aktif';
    applyPermissions();
  };
  const has = (code) => permissions[code] === true;
  const permissionCode = (action, type = currentContentType) => {
    const prefix = type === 'NEWS' ? 'CMS_NEWS' : type === 'ANNOUNCEMENT' ? 'CMS_ANNOUNCEMENT' : type === 'EVENT' ? 'CMS_EVENT' : type === 'SCHOLARSHIP' ? 'CMS_SCHOLARSHIP' : 'CMS_PAGE';
    return prefix + '_' + action;
  };
  const applyPermissions = () => {
    byId('nav-dashboard').hidden = !has('CMS_DASHBOARD_VIEW');
    byId('nav-pages').hidden = !has('CMS_PAGE_READ');
    byId('nav-news').hidden = !has('CMS_NEWS_READ');
    byId('nav-announcements').hidden = !has('CMS_ANNOUNCEMENT_READ');
    byId('nav-events').hidden = !has('CMS_EVENT_READ');
    byId('nav-scholarships').hidden = !has('CMS_SCHOLARSHIP_READ');
    byId('nav-navigation').hidden = !has('CMS_NAVIGATION_READ');
    byId('nav-gallery').hidden = !has('CMS_GALLERY_READ');
    const any = has('CMS_DASHBOARD_VIEW') || has('CMS_PAGE_READ') || has('CMS_NEWS_READ') || has('CMS_ANNOUNCEMENT_READ') || has('CMS_EVENT_READ') || has('CMS_SCHOLARSHIP_READ') || has('CMS_NAVIGATION_READ');
    if (!any) { showView('no-access-view'); return; }
    if (has('CMS_DASHBOARD_VIEW')) { showView('dashboard-view'); return; }
    if (has('CMS_PAGE_READ')) setContentType('PAGE');
    else if (has('CMS_NEWS_READ')) setContentType('NEWS');
    else if (has('CMS_ANNOUNCEMENT_READ')) setContentType('ANNOUNCEMENT');
    else if (has('CMS_EVENT_READ')) setContentType('EVENT');
    else if (has('CMS_SCHOLARSHIP_READ')) setContentType('SCHOLARSHIP');
    else { showView('navigation-view'); loadNavigation(); }
  };
  const setEventFields = (enabled) => {
    byId('event-fields').hidden = !enabled;
    byId('event-fields').querySelectorAll('input').forEach((input) => { input.disabled = !enabled; });
  };
  const setScholarshipFields = (enabled) => {
    byId('scholarship-fields').hidden = !enabled;
    byId('scholarship-fields').querySelectorAll('input,textarea').forEach((input) => { input.disabled = !enabled; input.required = enabled && ['scholarship-provider','scholarship-source','scholarship-verified'].includes(input.id); });
  };
  const showView = (id) => {
    views.forEach((view) => { byId(view).hidden = view !== id; });
    const activeNav = id === 'dashboard-view' ? 'nav-dashboard' :
      id === 'pages-view' ? (currentContentType === 'NEWS' ? 'nav-news' : currentContentType === 'ANNOUNCEMENT' ? 'nav-announcements' : currentContentType === 'EVENT' ? 'nav-events' : currentContentType === 'SCHOLARSHIP' ? 'nav-scholarships' : 'nav-pages') : id === 'navigation-view' ? 'nav-navigation' : '';
    document.querySelectorAll('.nav-button').forEach((button) => {
      if (button.id === activeNav) button.setAttribute('aria-current','page');
      else button.removeAttribute('aria-current');
    });
  };
  class ApiError extends Error {
    constructor(status, code) { super(code || 'request_failed'); this.status = status; this.code = code || 'request_failed'; }
  }
  async function api(path, options = {}, retryCsrf = true) {
    const method = options.method || 'GET';
    const headers = { 'Accept':'application/json' };
    if (options.body !== undefined) headers['Content-Type'] = 'application/json';
    if (method !== 'GET' && method !== 'HEAD' && options.csrf !== false && csrfToken) headers['X-CSRF-Token'] = csrfToken;
    let response;
    try {
      response = await fetch(path, {
        method, headers, credentials:'same-origin',
        body: options.body === undefined ? undefined : JSON.stringify(options.body)
      });
    } catch (error) {
      throw new ApiError(0,'network_unavailable');
    }
    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
      if (response.status === 401 && path !== '/api/v1/auth/session') {
        showLogin('Sesi berakhir atau tidak lagi aktif. Silakan masuk kembali.');
      }
      if (response.status === 403 && data.error === 'csrf_rejected' && retryCsrf) {
        await bootstrapSession(false);
        return api(path, options, false);
      }
      throw new ApiError(response.status, data.error || 'request_failed');
    }
    return data;
  }
  async function bootstrapSession(render = true) {
    const data = await api('/api/v1/auth/session', { method:'POST', csrf:false }, false);
    csrfToken = data.csrf_token;
    currentUser = data.username || '';
    permissions = data.permissions || {};
    if (render) showWorkspace();
    return data;
  }
  function formatDate(value) {
    if (!value) return '—';
    const date = new Date(value.replace(' ','T') + (value.endsWith('Z') ? '' : 'Z'));
    return Number.isNaN(date.getTime()) ? value : new Intl.DateTimeFormat('id-ID',{dateStyle:'medium',timeStyle:'short'}).format(date);
  }
  function formatEventDate(value) {
    if (!value) return '—';
    const date = new Date(value.replace(' ','T') + '+07:00');
    return Number.isNaN(date.getTime()) ? value : new Intl.DateTimeFormat('id-ID',{dateStyle:'medium',timeStyle:'short',timeZone:'Asia/Jakarta'}).format(date);
  }
  function textCell(row, value) {
    const cell = document.createElement('td');
    cell.textContent = value == null ? '—' : String(value);
    row.appendChild(cell);
    return cell;
  }
  function actionButton(label, action, id, variant = 'button-secondary') {
    const button = document.createElement('button');
    button.type = 'button'; button.className = 'button ' + variant; button.textContent = label;
    button.addEventListener('click', () => action(id));
    return button;
  }
  async function loadDashboard() {
    if (!has('CMS_DASHBOARD_VIEW')) return;
    try {
      const data = await api('/api/v1/cms/dashboard');
      byId('count-draft').textContent = String(data.draft_count ?? 0);
      byId('count-published').textContent = String(data.published_count ?? 0);
      byId('count-expiring').textContent = String(data.expiring_soon_count ?? 0);
      showMessage(workspaceMessage,'Ringkasan berhasil diperbarui.',true);
    } catch (error) { showMessage(workspaceMessage, friendly(error)); }
  }
  function friendly(error) {
    const messages = {
      forbidden:'Akses tidak diberikan oleh izin aktif.',
      invalid_request:'Periksa kembali data yang dimasukkan.',
      conflict:'Halaman berubah atau tidak lagi dapat diedit.',
      not_found:'Halaman tidak ditemukan.',
      csrf_rejected:'Sesi keamanan perlu diperbarui. Silakan ulangi tindakan.',
      network_unavailable:'Koneksi ke server tidak tersedia.',
      service_unavailable:'Layanan sementara tidak tersedia.'
    };
    return messages[error.code] || 'Permintaan tidak dapat diproses.';
  }
  function setContentType(type) {
    currentContentType = type;
    currentPage = 1; currentSearch = ''; currentStatus = ''; currentCategory = '';
    byId('page-search').value = ''; byId('page-status').value = ''; byId('page-category-filter').value = '';
    const title = type === 'NEWS' ? 'Berita' : type === 'ANNOUNCEMENT' ? 'Pengumuman' : type === 'EVENT' ? 'Agenda' : type === 'SCHOLARSHIP' ? 'Beasiswa' : 'Halaman';
    byId('pages-title').textContent = title;
    byId('page-category-heading').textContent = type === 'EVENT' ? 'Waktu kegiatan' : type === 'SCHOLARSHIP' ? 'Penyedia' : 'Kategori';
    byId('new-page-button').textContent = type === 'NEWS' ? 'Buat berita' : type === 'ANNOUNCEMENT' ? 'Buat pengumuman' : type === 'EVENT' ? 'Buat kegiatan' : type === 'SCHOLARSHIP' ? 'Buat beasiswa' : 'Buat halaman';
    byId('new-page-button').hidden = !(has(permissionCode('CREATE',type)) && has(permissionCode('READ',type)));
    showView('pages-view');
    loadPages();
  }
  async function loadPages() {
    const readCode = permissionCode('READ');
    if (!has(readCode)) {
      byId('filter-form').hidden = true; byId('page-table-wrap').hidden = true; byId('page-pagination').hidden = true;
      byId('page-rows').replaceChildren(); showMessage(workspaceMessage,'Akun dapat membuat halaman, tetapi tidak memiliki izin membaca daftar halaman.'); return;
    }
    byId('filter-form').hidden = false; byId('page-table-wrap').hidden = false; byId('page-pagination').hidden = false;
    const params = new URLSearchParams({ page:String(currentPage), page_size:'20' });
    if (currentSearch) params.set('search',currentSearch);
    if (currentStatus) params.set('status',currentStatus);
    if (currentCategory) params.set('category',currentCategory);
    if (currentContentType !== 'PAGE' && currentContentType !== 'EVENT' && currentContentType !== 'SCHOLARSHIP') params.set('page_type',currentContentType);
    try {
      const endpoint = currentContentType === 'EVENT' ? '/api/v1/cms/events?' : currentContentType === 'SCHOLARSHIP' ? '/api/v1/cms/scholarships?' : '/api/v1/cms/pages?';
      const data = await api(endpoint + params.toString());
      currentPageCount = Math.max(1,Number(data.page_count || 1));
      const body = byId('page-rows'); body.replaceChildren();
      if (!Array.isArray(data.items) || data.items.length === 0) {
        const row = document.createElement('tr'); const cell = document.createElement('td');
        cell.colSpan = 6; cell.className = 'empty-cell'; cell.textContent = 'Belum ada halaman pada filter ini.';
        row.appendChild(cell); body.appendChild(row);
      } else {
        data.items.forEach((item) => {
          const row = document.createElement('tr');
          const title = textCell(row,item.title);
          title.setAttribute('data-page-title',String(item.id));
          textCell(row,item.slug);
          textCell(row,currentContentType === 'EVENT' ? (formatEventDate(item.event_start_at) + ' – ' + formatEventDate(item.event_end_at)) : currentContentType === 'SCHOLARSHIP' ? (item.provider_name + ' · ' + item.scholarship_state) : (item.category || '—'));
          textCell(row,item.status === 'DRAFT' ? 'Draft' : 'Terbit');
          textCell(row,formatDate(item.updated_at));
          const actions = document.createElement('td');
          const type = item.page_type || currentContentType;
          if (item.status === 'DRAFT' && has(permissionCode('EDIT',type))) actions.appendChild(actionButton('Edit',editPage,item.id));
          if (item.status === 'PUBLISHED' && ['GENERAL','SERVICE','PROFILE','FAQ','NEWS','ANNOUNCEMENT'].includes(type) && has(permissionCode('EDIT',type))) actions.appendChild(actionButton('SEO',editSeo,item.id));
          if (has(permissionCode('PREVIEW',type))) actions.appendChild(actionButton('Pratinjau',previewPage,item.id));
          if (item.status === 'DRAFT' && has(permissionCode('PUBLISH',type))) actions.appendChild(actionButton('Terbitkan',publishPage,item.id,'button-danger'));
          row.appendChild(actions); body.appendChild(row);
        });
      }
      byId('page-indicator').textContent = 'Halaman ' + currentPage + ' dari ' + currentPageCount + ' · ' + Number(data.total || 0) + ' halaman';
      byId('page-previous').disabled = currentPage <= 1;
      byId('page-next').disabled = currentPage >= currentPageCount;
      showMessage(workspaceMessage,'Daftar halaman berhasil dimuat.',true);
    } catch (error) { showMessage(workspaceMessage,friendly(error)); }
  }
  function readForm() {
    const data = {
      title:byId('page-title').value.trim(),
      slug:byId('page-slug').value.trim(),
      summary:byId('page-summary').value.trim(),
      page_type:byId('page-type').value,
      category:byId('page-category').value.trim() || null,
      valid_until:byId('page-valid-until').value ? byId('page-valid-until').value.replace('T',' ') + ':00' : null,
      body:byId('page-body').value
    };
    if (data.page_type === 'SCHOLARSHIP') {
      data.provider_name = byId('scholarship-provider').value.trim();
      data.eligibility_summary = byId('scholarship-eligibility').value.trim() || null;
      data.required_documents_summary = byId('scholarship-documents').value.trim() || null;
      data.opening_date = byId('scholarship-opening').value || null;
      data.closing_date = byId('scholarship-closing').value || null;
      data.official_source_url = byId('scholarship-source').value.trim();
      data.public_contact = byId('scholarship-contact').value.trim() || null;
      data.source_verified_at = byId('scholarship-verified').value;
    }
    if (data.page_type === 'EVENT') {
      data.event_start_at = byId('event-start').value;
      data.event_end_at = byId('event-end').value;
      data.venue = byId('event-venue').value.trim();
      data.organizer = byId('event-organizer').value.trim();
      data.registration_url = byId('event-registration-url').value.trim() || null;
      data.contact_display = byId('event-contact').value.trim() || null;
    }
    return data;
  }
  function clearEditor() {
    currentPageId = null; byId('page-form').hidden = false; byId('page-form').reset(); byId('preview-panel').hidden = true;
    byId('editor-title').textContent = currentContentType === 'NEWS' ? 'Buat berita' : currentContentType === 'ANNOUNCEMENT' ? 'Buat pengumuman' : currentContentType === 'EVENT' ? 'Buat kegiatan' : currentContentType === 'SCHOLARSHIP' ? 'Buat beasiswa' : 'Buat halaman';
    const type = currentContentType === 'PAGE' ? 'GENERAL' : currentContentType;
    byId('page-type').value = type;
    byId('page-type').disabled = currentContentType !== 'PAGE';
    seoOnlyMode = false;
    byId('seo-form').reset();
    byId('seo-form').hidden = !(['GENERAL','SERVICE','PROFILE','FAQ','NEWS','ANNOUNCEMENT'].includes(type) && (has(permissionCode('CREATE',type)) || has(permissionCode('EDIT',type))));
    byId('page-form').hidden = false;
    byId('page-type').querySelectorAll('option').forEach(option => { option.hidden = (['NEWS','ANNOUNCEMENT','EVENT','SCHOLARSHIP'].includes(option.value) && option.value !== currentContentType) || (!['NEWS','ANNOUNCEMENT','EVENT','SCHOLARSHIP'].includes(option.value) && currentContentType !== 'PAGE'); });
    byId('page-category').hidden = currentContentType === 'PAGE';
    byId('page-category-label').hidden = currentContentType === 'PAGE';
    setEventFields(currentContentType === 'EVENT');
    setScholarshipFields(currentContentType === 'SCHOLARSHIP');
    byId('save-draft-button').hidden = !(has(permissionCode('CREATE',type)) && has(permissionCode('READ',type)));
    byId('preview-button').hidden = true; byId('publish-button').hidden = true;
    showView('editor-view');
  }
  async function editPage(id) {
    try {
      const endpoint = currentContentType === 'EVENT' ? '/api/v1/cms/events/' : currentContentType === 'SCHOLARSHIP' ? '/api/v1/cms/scholarships/' : '/api/v1/cms/pages/';
      const page = await api(endpoint + encodeURIComponent(id));
      const type = page.page_type || 'GENERAL';
      if (!has(permissionCode('EDIT',type)) || !has(permissionCode('READ',type))) return;
      currentContentType = type === 'NEWS' || type === 'ANNOUNCEMENT' || type === 'EVENT' || type === 'SCHOLARSHIP' ? type : 'PAGE';
      currentPageId = Number(page.id);
      seoOnlyMode = false;
      byId('seo-form').hidden = !['GENERAL','SERVICE','PROFILE','FAQ','NEWS','ANNOUNCEMENT'].includes(type) || !has(permissionCode('EDIT',type));
      const seo = page.seo || {};
      byId('seo-title').value = seo.seo_title || '';
      byId('seo-description').value = seo.seo_description || '';
      byId('seo-canonical-path').value = seo.canonical_path || '';
      byId('seo-robots-index').checked = Number(seo.robots_index ?? 1) === 1;
      byId('seo-robots-follow').checked = Number(seo.robots_follow ?? 1) === 1;
      byId('page-form').hidden = false;
      byId('editor-title').textContent = type === 'NEWS' ? 'Edit berita' : type === 'ANNOUNCEMENT' ? 'Edit pengumuman' : type === 'EVENT' ? 'Edit kegiatan' : type === 'SCHOLARSHIP' ? 'Edit beasiswa' : 'Edit draft';
      byId('page-title').value = page.title || '';
      byId('page-slug').value = page.slug || '';
      byId('page-summary').value = page.summary || '';
      byId('page-type').value = type;
      byId('page-type').disabled = true;
      byId('page-category').value = page.category || '';
      byId('page-category').hidden = type !== 'NEWS' && type !== 'ANNOUNCEMENT' && type !== 'EVENT' && type !== 'SCHOLARSHIP';
      byId('page-category-label').hidden = type !== 'NEWS' && type !== 'ANNOUNCEMENT' && type !== 'EVENT' && type !== 'SCHOLARSHIP';
      setEventFields(type === 'EVENT');
      setScholarshipFields(type === 'SCHOLARSHIP');
      if (type === 'SCHOLARSHIP') {
        byId('scholarship-provider').value = page.provider_name || '';
        byId('scholarship-eligibility').value = page.eligibility_summary || '';
        byId('scholarship-documents').value = page.required_documents_summary || '';
        byId('scholarship-opening').value = page.opening_date || '';
        byId('scholarship-closing').value = page.closing_date || '';
        byId('scholarship-source').value = page.official_source_url || '';
        byId('scholarship-contact').value = page.public_contact || '';
        byId('scholarship-verified').value = page.source_verified_at || '';
      }
      if (type === 'EVENT') {
        byId('event-start').value = (page.event_start_at || '').replace(' ','T').slice(0,16);
        byId('event-end').value = (page.event_end_at || '').replace(' ','T').slice(0,16);
        byId('event-venue').value = page.venue || '';
        byId('event-organizer').value = page.organizer || '';
        byId('event-registration-url').value = page.registration_url || '';
        byId('event-contact').value = page.contact_display || '';
      }
      byId('page-valid-until').value = page.valid_until ? page.valid_until.replace(' ','T').slice(0,16) : '';
      byId('page-body').value = page.body || '';
      byId('save-draft-button').hidden = !has(permissionCode('EDIT',type));
      byId('preview-button').hidden = !has(permissionCode('PREVIEW',type));
      byId('publish-button').hidden = !has(permissionCode('PUBLISH',type));
      byId('preview-panel').hidden = true;
      showView('editor-view');
    } catch (error) { showMessage(workspaceMessage,friendly(error)); }
  }
  async function editSeo(id) {
    try {
      const page = await api('/api/v1/cms/pages/' + encodeURIComponent(id));
      const type = page.page_type || 'GENERAL';
      if (!['GENERAL','SERVICE','PROFILE','FAQ','NEWS','ANNOUNCEMENT'].includes(type) || !has(permissionCode('EDIT',type))) return;
      currentContentType = type === 'NEWS' || type === 'ANNOUNCEMENT' ? type : 'PAGE';
      byId('page-type').value = type;
      currentPageId = Number(page.id);
      seoOnlyMode = true;
      const seo = page.seo || {};
      byId('seo-title').value = seo.seo_title || '';
      byId('seo-description').value = seo.seo_description || '';
      byId('seo-canonical-path').value = seo.canonical_path || '';
      byId('seo-robots-index').checked = Number(seo.robots_index ?? 1) === 1;
      byId('seo-robots-follow').checked = Number(seo.robots_follow ?? 1) === 1;
      byId('page-form').hidden = true;
      byId('preview-panel').hidden = true;
      byId('seo-form').hidden = false;
      byId('editor-title').textContent = 'Kelola metadata SEO';
      showView('editor-view');
    } catch (error) { showMessage(workspaceMessage,friendly(error)); }
  }
  async function saveSeoMetadata() {
    if (!currentPageId) throw new ApiError(422,'page_required');
    const type = byId('page-type').value;
    if (!has(permissionCode('EDIT',type)) && !has(permissionCode('CREATE',type))) throw new ApiError(403,'forbidden');
    const body = {
      seo_title:byId('seo-title').value.trim(),
      seo_description:byId('seo-description').value.trim(),
      canonical_path:byId('seo-canonical-path').value.trim() || null,
      robots_index:byId('seo-robots-index').checked,
      robots_follow:byId('seo-robots-follow').checked
    };
    await api('/api/v1/cms/pages/' + encodeURIComponent(currentPageId) + '/seo',{method:'PUT',body});
  }
  async function submitSeoOnly(event) {
    event.preventDefault();
    if (!byId('seo-form').reportValidity()) return;
    try {
      await saveSeoMetadata();
      showMessage(byId('seo-message'),'Metadata SEO berhasil disimpan.',true);
      if (seoOnlyMode) {
        await loadPages();
        showView('pages-view');
      }
    } catch (error) { showMessage(byId('seo-message'),friendly(error)); }
  }
  async function saveDraft(event) {
    event.preventDefault();
    if (!byId('page-form').reportValidity()) return;
    const isEdit = currentPageId !== null;
    const type = byId('page-type').value;
    if (isEdit && !has(permissionCode('EDIT',type))) return;
    if (!isEdit && !has(permissionCode('CREATE',type))) return;
    try {
      if (isEdit) {
        await api((type === 'EVENT' ? '/api/v1/cms/events/' : type === 'SCHOLARSHIP' ? '/api/v1/cms/scholarships/' : '/api/v1/cms/pages/') + encodeURIComponent(currentPageId),{method:'PUT',body:readForm()});
      } else {
        const result = await api(type === 'EVENT' ? '/api/v1/cms/events' : type === 'SCHOLARSHIP' ? '/api/v1/cms/scholarships' : '/api/v1/cms/pages',{method:'POST',body:readForm()});
        currentPageId = Number(type === 'EVENT' ? result.event_id : type === 'SCHOLARSHIP' ? result.scholarship_id : result.page_id);
      }
      if (!byId('seo-form').hidden) await saveSeoMetadata();
      byId('editor-title').textContent = type === 'NEWS' ? 'Edit berita' : type === 'ANNOUNCEMENT' ? 'Edit pengumuman' : type === 'EVENT' ? 'Edit kegiatan' : type === 'SCHOLARSHIP' ? 'Edit beasiswa' : 'Edit draft';
      byId('preview-button').hidden = !has(permissionCode('PREVIEW',type));
      byId('publish-button').hidden = !has(permissionCode('PUBLISH',type));
      showMessage(workspaceMessage,'Draft berhasil disimpan.',true);
    } catch (error) { showMessage(workspaceMessage,friendly(error)); }
  }
  async function previewPage(id = currentPageId) {
    const type = currentContentType === 'PAGE' ? byId('page-type').value : currentContentType;
    if (!has(permissionCode('PREVIEW',type))) return;
    if (!id) { showMessage(workspaceMessage,'Simpan draft sebelum membuat pratinjau.'); return; }
    const previewOnly = id !== currentPageId;
    try {
      const page = await api((type === 'EVENT' ? '/api/v1/cms/events/' : type === 'SCHOLARSHIP' ? '/api/v1/cms/scholarships/' : '/api/v1/cms/pages/') + encodeURIComponent(id) + '/preview');
      byId('preview-title').textContent = page.title || '';
      byId('preview-summary').textContent = page.summary || '';
      byId('preview-body').textContent = page.body || '';
      byId('preview-event-details').hidden = type !== 'EVENT';
      byId('preview-scholarship-details').hidden = type !== 'SCHOLARSHIP';
      byId('preview-scholarship-details').textContent = type === 'SCHOLARSHIP' ? ('Penyedia: ' + (page.provider_name || '') + '\nPersyaratan: ' + (page.eligibility_summary || 'Tidak dicantumkan') + '\nDokumen: ' + (page.required_documents_summary || 'Tidak dicantumkan') + '\nPeriode: ' + (page.opening_date || '—') + ' – ' + (page.closing_date || '—') + '\nStatus: ' + (page.scholarship_state || '') + '\nSumber: ' + (page.official_source_url || '') + '\nDiverifikasi: ' + (page.source_verified_at || '')) : '';
      byId('preview-event-details').textContent = type === 'EVENT' ? ('Waktu: ' + formatEventDate(page.event_start_at) + ' – ' + formatEventDate(page.event_end_at) + ' WIB\nTempat: ' + (page.venue || '') + '\nPenyelenggara: ' + (page.organizer || '') + (page.registration_url ? '\nTautan eksternal: ' + page.registration_url : '') + (page.contact_display ? '\nKontak: ' + page.contact_display : '')) : '';
      byId('preview-panel').hidden = false;
      byId('page-form').hidden = previewOnly;
      byId('editor-title').textContent = previewOnly ? (type === 'EVENT' ? 'Pratinjau kegiatan' : type === 'SCHOLARSHIP' ? 'Pratinjau beasiswa' : 'Pratinjau halaman') : (type === 'EVENT' ? 'Edit kegiatan' : type === 'SCHOLARSHIP' ? 'Edit beasiswa' : 'Edit draft');
      byId('preview-button').hidden = previewOnly || !has(permissionCode('PREVIEW',type));
      byId('publish-button').hidden = previewOnly || !has(permissionCode('PUBLISH',type));
      showView('editor-view');
    } catch (error) { showMessage(workspaceMessage,friendly(error)); }
  }
  async function publishPage(id = currentPageId) {
    const type = currentContentType === 'PAGE' ? byId('page-type').value : currentContentType;
    if (!has(permissionCode('PUBLISH',type)) || !id) return;
    if (!window.confirm('Terbitkan konten ini? Penulis tidak dapat menerbitkan draft miliknya sendiri.')) return;
    try {
      await api((type === 'EVENT' ? '/api/v1/cms/events/' : type === 'SCHOLARSHIP' ? '/api/v1/cms/scholarships/' : '/api/v1/cms/pages/') + encodeURIComponent(id) + '/publish',{method:'POST',body:{}});
      showMessage(workspaceMessage,'Konten berhasil diterbitkan.',true);
      await loadPages();
      if (has('CMS_DASHBOARD_VIEW')) await loadDashboard();
      showView('pages-view');
    } catch (error) { showMessage(workspaceMessage,friendly(error)); }
  }

  let navigationItems = [];
  function resetNavigationForm() {
    byId('navigation-form').reset();
    byId('navigation-target-type').dispatchEvent(new Event('change'));
    byId('navigation-item-id').value = '';
    byId('navigation-sort').value = '0';
    byId('navigation-visible').checked = true;
    byId('navigation-form').hidden = !has('CMS_NAVIGATION_MANAGE');
    byId('navigation-label').focus();
  }
  function editNavigationItem(id) {
    const item = navigationItems.find(row => String(row.id) === String(id));
    if (!item || !has('CMS_NAVIGATION_MANAGE')) return;
    byId('navigation-item-id').value = String(item.id);
    byId('navigation-label').value = item.label;
    byId('navigation-target-type').value = item.target_type;
    byId('navigation-target-type').dispatchEvent(new Event('change'));
    byId('navigation-target-value').value = item.target_value || '';
    byId('navigation-page-id').value = item.page_id || '';
    byId('navigation-parent').value = item.parent_item_id || '';
    byId('navigation-sort').value = String(item.sort_order);
    byId('navigation-visible').checked = Boolean(item.is_visible);
    byId('navigation-form').hidden = false;
    byId('navigation-label').focus();
  }
  async function loadNavigation() {
    if (!has('CMS_NAVIGATION_READ')) return;
    try {
      const data = await api('/api/v1/cms/navigation');
      navigationItems = Array.isArray(data.items) ? data.items : [];
      const parent = byId('navigation-parent');
      parent.replaceChildren(new Option('Menu utama (tanpa induk)',''));
      navigationItems.filter(item => item.parent_item_id === null).forEach(item => {
        parent.add(new Option(item.label,String(item.id)));
      });
      const body = byId('navigation-rows');
      body.replaceChildren();
      if (!navigationItems.length) {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        cell.colSpan = 6; cell.className = 'empty-cell';
        cell.textContent = 'Navigasi utama belum memiliki item. Tambahkan item pertama jika memiliki izin pengelolaan.';
        row.appendChild(cell); body.appendChild(row);
      } else {
        const ordered = [...navigationItems.filter(item => item.parent_item_id === null),
          ...navigationItems.filter(item => item.parent_item_id !== null)];
        ordered.forEach(item => {
          const row = document.createElement('tr');
          textCell(row,(item.parent_item_id === null ? '' : '↳ ') + item.label);
          textCell(row,item.target_type === 'PAGE' ? ('Halaman #' + item.page_id) : (item.target_value || '—'));
          textCell(row,String(item.sort_order));
          textCell(row,item.is_visible ? 'Tampil' : 'Disembunyikan');
          textCell(row,item.target_valid ? 'Valid' : 'Tidak valid');
          const actions = document.createElement('td');
          if (has('CMS_NAVIGATION_MANAGE')) actions.appendChild(actionButton('Ubah',editNavigationItem,item.id));
          row.appendChild(actions); body.appendChild(row);
        });
      }
      byId('navigation-reset').hidden = !has('CMS_NAVIGATION_MANAGE');
      showMessage(byId('navigation-message'),data.navigation ? 'Navigasi utama berhasil dimuat.' : 'Navigasi utama belum dibuat. Item pertama akan membuat wadah navigasi utama.',true);
    } catch (error) { showMessage(byId('navigation-message'),friendly(error)); }
  }
  async function saveNavigationItem(event) {
    event.preventDefault();
    if (!has('CMS_NAVIGATION_MANAGE') || !byId('navigation-form').reportValidity()) return;
    const id = byId('navigation-item-id').value;
    const type = byId('navigation-target-type').value;
    const pageId = byId('navigation-page-id').value.trim();
    const data = {
      label:byId('navigation-label').value.trim(),
      target_type:type,
      target_value:type === 'PAGE' ? null : byId('navigation-target-value').value.trim(),
      page_id:type === 'PAGE' && pageId ? pageId : null,
      parent_item_id:byId('navigation-parent').value || null,
      sort_order:Number(byId('navigation-sort').value),
      is_visible:byId('navigation-visible').checked
    };
    if (id) data.id = id;
    try {
      await api(id ? '/api/v1/cms/navigation/items/' + encodeURIComponent(id) : '/api/v1/cms/navigation/items',{method:id?'PUT':'POST',body:data});
      byId('navigation-form').hidden = true;
      byId('navigation-form').reset();
      byId('navigation-target-type').dispatchEvent(new Event('change'));
      await loadNavigation();
      showMessage(byId('navigation-message'),'Item navigasi berhasil disimpan.',true);
    } catch (error) { showMessage(byId('navigation-message'),friendly(error)); }
  }
  byId('navigation-reset').addEventListener('click',resetNavigationForm);
  byId('navigation-cancel').addEventListener('click',() => { byId('navigation-form').hidden = true; });
  byId('navigation-form').addEventListener('submit',saveNavigationItem);
  byId('navigation-target-type').addEventListener('change',() => {
    const page = byId('navigation-target-type').value === 'PAGE';
    byId('navigation-page-id').disabled = !page;
    byId('navigation-target-value').disabled = page;
    byId('navigation-target-value').placeholder = page ? 'Tidak digunakan untuk PAGE' : 'Rute atau URL HTTPS';
  });
  byId('navigation-target-type').dispatchEvent(new Event('change'));

  byId('login-form').addEventListener('submit',async (event) => {
    event.preventDefault();
    const username=byId('login-username').value.trim();
    const password=byId('login-password').value;
    if (!username || !password) { showMessage(loginMessage,'Nama pengguna dan kata sandi wajib diisi.'); return; }
    try {
      await api('/api/v1/auth/login',{method:'POST',body:{username,password},csrf:false},false);
      byId('login-password').value='';
      await bootstrapSession(true);
      if (has('CMS_DASHBOARD_VIEW')) await loadDashboard();
      else if (has('CMS_PAGE_READ')) await loadPages();
      else if (has('CMS_NEWS_READ')) await loadPages();
      else if (has('CMS_ANNOUNCEMENT_READ')) await loadPages();
      else if (has('CMS_EVENT_READ')) await loadPages();
      else if (has('CMS_SCHOLARSHIP_READ')) await loadPages();
      else if (has('CMS_NAVIGATION_READ')) await loadNavigation();
      showMessage(workspaceMessage,'Berhasil masuk.',true);
    } catch (error) { showMessage(loginMessage,error.status===401?'Nama pengguna atau kata sandi tidak valid.':friendly(error)); }
  });
  byId('logout-button').addEventListener('click',async () => {
    try {
      await api('/api/v1/auth/logout',{method:'POST',body:{}});
      showLogin('Anda telah keluar.');
    } catch (error) {
      if (error.status === 401) showLogin('Sesi tidak aktif. Silakan masuk kembali.');
      else showMessage(workspaceMessage,friendly(error));
    }
  });
  byId('nav-dashboard').addEventListener('click',async () => { showView('dashboard-view'); await loadDashboard(); });
  byId('nav-pages').addEventListener('click',() => setContentType('PAGE'));
  byId('nav-news').addEventListener('click',() => setContentType('NEWS'));
  byId('nav-announcements').addEventListener('click',() => setContentType('ANNOUNCEMENT'));
  byId('nav-events').addEventListener('click',() => setContentType('EVENT'));
  byId('nav-scholarships').addEventListener('click',() => setContentType('SCHOLARSHIP'));
  byId('nav-navigation').addEventListener('click',async () => { showView('navigation-view'); await loadNavigation(); });
  byId('dashboard-refresh').addEventListener('click',loadDashboard);
  byId('new-page-button').addEventListener('click',clearEditor);
  byId('filter-form').addEventListener('submit',async (event) => {
    event.preventDefault(); currentSearch=byId('page-search').value.trim(); currentStatus=byId('page-status').value; currentCategory=byId('page-category-filter').value.trim(); currentPage=1; await loadPages();
  });
  byId('page-previous').addEventListener('click',async () => { if(currentPage>1){currentPage--;await loadPages();} });
  byId('page-next').addEventListener('click',async () => { if(currentPage<currentPageCount){currentPage++;await loadPages();} });
  byId('page-form').addEventListener('submit',saveDraft);
  byId('seo-form').addEventListener('submit',submitSeoOnly);
  byId('preview-button').addEventListener('click',() => previewPage());
  byId('publish-button').addEventListener('click',() => publishPage());
  byId('back-to-pages').addEventListener('click',async () => { byId('page-form').hidden = false; byId('seo-form').hidden = true; byId('preview-panel').hidden = true; showView('pages-view'); await loadPages(); });

  bootstrapSession(true).then(async () => {
    if (has('CMS_DASHBOARD_VIEW')) await loadDashboard();
    else if (has('CMS_PAGE_READ') || has('CMS_NEWS_READ') || has('CMS_ANNOUNCEMENT_READ') || has('CMS_EVENT_READ') || has('CMS_SCHOLARSHIP_READ')) await loadPages();
    else if (has('CMS_NAVIGATION_READ')) await loadNavigation();
  }).catch((error) => {
    if (error.status === 401) showLogin('');
    else showLogin(friendly(error));
  });
})();
