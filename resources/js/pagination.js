import './bootstrap';

document.addEventListener('alpine:init', () => {
    Alpine.data('tablePagination', () => ({
        loading: false,
        perPage: 10,
        currentPage: 1,
        total: 0,
        lastPage: 1,
        baseUrl: '',
        tabType: 'todos',

        init() {
            const url = new URL(window.location.href);
            this.baseUrl = url.pathname;
            
            const params = new URLSearchParams(url.search);
            if (params.has('per_page')) {
                this.perPage = parseInt(params.get('per_page'));
            }
            if (params.has('type')) {
                this.tabType = params.get('type');
            }

            const contactForm = document.querySelector('[x-data*="contactForm"]');
            if (contactForm) {
                this.tabType = contactForm.__x.$data.tab || 'todos';
            }
        },

        getCurrentTab() {
            const contactForm = document.querySelector('[x-data*="contactForm"]');
            if (contactForm && contactForm.__x) {
                return contactForm.__x.$data.tab;
            }
            return this.tabType;
        },

        async changePerPage(value) {
            if (this.loading) return;
            this.loading = true;
            this.perPage = parseInt(value);

            try {
                const url = this.buildUrl(1, this.perPage);
                await this.fetchData(url);
            } catch (error) {
                console.error('Error loading data:', error);
                this.loading = false;
            }
        },

        async goToPage(page) {
            if (this.loading || page < 1 || page > this.lastPage) return;
            if (page === this.currentPage) return;
            
            this.loading = true;

            try {
                const url = this.buildUrl(page, this.perPage);
                await this.fetchData(url);
            } catch (error) {
                console.error('Error loading page:', error);
                this.loading = false;
            }
        },

        buildUrl(page, perPage) {
            const url = new URL(window.location.href);
            url.searchParams.set('page', page);
            url.searchParams.set('per_page', perPage);
            url.searchParams.set('type', this.getCurrentTab());
            return url.toString();
        },

        async fetchData(url) {
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });

            if (!response.ok) {
                throw new Error('Network response was not ok');
            }

            const contentType = response.headers.get('content-type');
            
            if (contentType && contentType.includes('application/json')) {
                const data = await response.json();
                this.handleJsonResponse(data);
            } else {
                window.location.href = url;
                return;
            }

            history.pushState({}, '', url);
        },

        handleJsonResponse(data) {
            if (data.success) {
                this.updateTable(data);
                this.updatePagination(data);
                this.updateMeta(data.meta);
            }
        },

        updateTable(data) {
            const currentTab = this.getCurrentTab();
            const containers = document.querySelectorAll('[x-table-container]');
            
            containers.forEach(container => {
                const parent = container.closest('[x-show]');
                if (parent && parent.style.display !== 'none') {
                    const tbody = container.querySelector('[x-table-body]');
                    if (tbody && data.rows && Array.isArray(data.rows)) {
                        tbody.innerHTML = data.rows.map(row => this.buildTableRow(row, data.columns)).join('');
                    }
                }
            });
        },

        buildTableRow(row, columns) {
            const actionsHtml = this.buildActions(row);
            
            const cells = (columns || Object.keys(row).filter(k => !['id', 'actions', '_actions', 'avatar', 'view_url', 'edit_url', 'delete_url', 'status_color', 'document_type', 'document_number'].includes(k))).map(key => {
                const value = row[key];
                const col = columns?.find(c => c.key === key);
                const tdClass = col?.class || '';
                
                if (col?.type === 'avatar') {
                    const avatarColor = row.type === 'cliente' ? 'from-primary-400 to-primary-600' : 'from-sky-400 to-sky-600';
                    return `<td class="px-4 py-3.5 ${tdClass}">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br ${avatarColor} flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                ${row.avatar}
                            </div>
                            <a href="${row.view_url || '/contacts/' + row.id}" class="font-semibold text-surface-800 text-sm hover:text-primary-600 transition-colors">${value}</a>
                        </div>
                    </td>`;
                }
                if (col?.type === 'type_badge') {
                    const typeColor = value === 'cliente' ? 'bg-primary-100 text-primary-700' : 'bg-sky-100 text-sky-700';
                    const typeLabel = value === 'cliente' ? 'Cliente' : 'Proveedor';
                    return `<td class="px-4 py-3.5 ${tdClass}"><span class="px-2 py-1 rounded text-xs font-medium ${typeColor}">${typeLabel}</span></td>`;
                }
                if (col?.type === 'document') {
                    return `<td class="px-4 py-3.5 ${tdClass}">
                        <span class="text-xs font-medium text-surface-500 bg-surface-100 px-1.5 py-0.5 rounded mr-1">${row.document_type || '-'}</span>
                        <span class="text-sm font-mono text-surface-600">${row.document_number || '-'}</span>
                    </td>`;
                }
                if (col?.type === 'status_badge') {
                    const statusColor = row.status_color === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
                    return `<td class="px-4 py-3.5 ${tdClass}"><span class="px-2 py-1 rounded text-xs font-medium ${statusColor}">${value}</span></td>`;
                }
                if (col?.type === 'badge' && typeof value === 'object') {
                    return `<td class="px-4 py-3.5 ${tdClass}">${this.renderBadge(value)}</td>`;
                }
                if (col?.type === 'currency') {
                    return `<td class="px-4 py-3.5 ${tdClass}">${this.formatCurrency(value)}</td>`;
                }
                if (col?.type === 'date' && value) {
                    return `<td class="px-4 py-3.5 ${tdClass}">${this.formatDate(value)}</td>`;
                }
                if (col?.type === 'boolean') {
                    return `<td class="px-4 py-3.5 ${tdClass}">${value ? 'Sí' : 'No'}</td>`;
                }
                if (col?.type === 'money') {
                    return `<td class="px-4 py-3.5 ${tdClass} font-semibold ${col?.color || 'text-surface-800'}">${value}</td>`;
                }
                return `<td class="px-4 py-3.5 ${tdClass}">${value ?? '-'}</td>`;
            }).join('');

            return `<tr class="hover:bg-surface-50/50 transition-colors group">${cells}${actionsHtml}</tr>`;
        },

        buildActions(row) {
            const editUrl = row.edit_url || `${this.baseUrl}/${row.id}/edit`;
            const deleteUrl = row.delete_url || `${this.baseUrl}/${row.id}`;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            
            return `<td class="px-4 py-3.5 text-right">
                <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    ${row.view_url ? `<a href="${row.view_url}" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-primary-500" title="Ver">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </a>` : ''}
                    ${row.edit_url !== null ? `<button @click="editContact(${JSON.stringify(row).replace(/"/g, '&quot;')})" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-blue-500" title="Editar">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </button>` : ''}
                    ${row.delete_url !== null ? `<button @click="confirmDelete(${row.id})" class="p-1.5 rounded-md hover:bg-surface-100 text-surface-400 hover:text-red-500" title="Eliminar">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>` : ''}
                </div>
            </td>`;
        },

        renderBadge(value) {
            const colors = {
                success: 'bg-green-100 text-green-700',
                danger: 'bg-red-100 text-red-700',
                warning: 'bg-yellow-100 text-yellow-700',
                info: 'bg-blue-100 text-blue-700',
                default: 'bg-surface-100 text-surface-700',
            };
            const colorClass = colors[value.color] || colors.default;
            return `<span class="px-2 py-1 rounded text-xs font-medium ${colorClass}">${value.text}</span>`;
        },

        formatCurrency(value) {
            if (!value) return '-';
            const num = parseFloat(String(value).replace(/[^0-9.-]+/g, ''));
            return isNaN(num) ? value : `S/ ${num.toFixed(2)}`;
        },

        formatDate(value) {
            if (!value) return '-';
            try {
                const date = new Date(value);
                return date.toLocaleDateString('es-PE', { day: '2-digit', month: '2-digit', year: 'numeric' });
            } catch {
                return value;
            }
        },

        updatePagination(data) {
            if (!data.meta) return;
            
            this.currentPage = data.meta.current_page;
            this.lastPage = data.meta.last_page;
            this.total = data.meta.total;

            const footer = document.querySelector('[x-pagination-footer]');
            if (!footer) return;

            const start = data.meta.from;
            const to = data.meta.to;
            const total = data.meta.total;
            const current = data.meta.current_page;
            const last = data.meta.last_page;

            let pagesHtml = '';
            const range = 2;
            const startPage = Math.max(1, current - range);
            const endPage = Math.min(last, current + range);

            if (startPage > 1) {
                pagesHtml += `<button @click="goToPage(1)" class="px-2 py-1 rounded text-xs text-surface-500 hover:bg-surface-100">1</button>`;
                if (startPage > 2) {
                    pagesHtml += `<span class="px-1 text-surface-400 text-xs">...</span>`;
                }
            }

            for (let i = startPage; i <= endPage; i++) {
                if (i === current) {
                    pagesHtml += `<span class="px-2 py-1 rounded text-xs bg-primary-500 text-white font-medium">${i}</span>`;
                } else {
                    pagesHtml += `<button @click="goToPage(${i})" class="px-2 py-1 rounded text-xs text-surface-500 hover:bg-surface-100">${i}</button>`;
                }
            }

            if (endPage < last) {
                if (endPage < last - 1) {
                    pagesHtml += `<span class="px-1 text-surface-400 text-xs">...</span>`;
                }
                pagesHtml += `<button @click="goToPage(${last})" class="px-2 py-1 rounded text-xs text-surface-500 hover:bg-surface-100">${last}</button>`;
            }

            const prevDisabled = current === 1 ? 'opacity-50 pointer-events-none' : '';
            const nextDisabled = current === last ? 'opacity-50 pointer-events-none' : '';

            footer.innerHTML = `
                <div class="flex items-center gap-4">
                    <span class="text-xs text-surface-500">Resultados por página</span>
                    <select x-model="perPage" @change="changePerPage($event.target.value)" class="rounded border border-surface-200 text-xs px-2 py-1.5 bg-white cursor-pointer hover:border-surface-300 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
                        <option value="10" ${this.perPage == 10 ? 'selected' : ''}>10</option>
                        <option value="25" ${this.perPage == 25 ? 'selected' : ''}>25</option>
                        <option value="50" ${this.perPage == 50 ? 'selected' : ''}>50</option>
                    </select>
                </div>
                <div class="text-xs text-surface-500">
                    Mostrando <span class="font-medium text-surface-700">${start}</span>-<span class="font-medium text-surface-700">${to}</span> de <span class="font-medium text-surface-700">${total}</span>
                </div>
                <div class="flex items-center gap-1">
                    <button @click="goToPage(${current - 1})" class="p-1.5 rounded text-surface-500 hover:bg-surface-100 hover:text-surface-700 transition-colors ${prevDisabled}" title="Anterior">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    ${pagesHtml}
                    <button @click="goToPage(${current + 1})" class="p-1.5 rounded text-surface-500 hover:bg-surface-100 hover:text-surface-700 transition-colors ${nextDisabled}" title="Siguiente">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            `;

            Alpine.init(footer);
        },

        updateMeta(meta) {
            if (!meta) return;
            this.currentPage = meta.current_page;
            this.lastPage = meta.last_page;
            this.total = meta.total;
        }
    }));
});
