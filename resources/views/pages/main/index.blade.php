@extends('layouts.app')

@section('title', 'All Products')

@section('content')
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 mb-0">All Products</h1>
            <div class="d-flex gap-2">
                <select id="category-filter" class="form-select form-select-sm" style="width:180px">
                    <option value="">All Categories</option>
                </select>
                <input id="search" class="form-control form-control-sm" placeholder="Search products..."
                    style="width:240px">
            </div>
        </div>

        <div id="results-info" class="text-muted small mb-2" style="display:none">
            <span id="results-count">0</span> products found
        </div>
    </div>

    <!-- products grid -->
    <div id="products-grid" class="row g-3"></div>

    <!-- empty state -->
    <div id="empty-state" class="text-center py-5" style="display:none">
        <div class="mb-3">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                class="text-muted">
                <path d="M9 12l2 2 4-4" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M21 12c-1 0-3-1-3-3s2-3 3-3 3 1 3 3-2 3-3 3" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M3 12c1 0 3-1 3-3S4 6 3 6 0 7 0 9s2 3 3 3" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M12 3c0 1-1 3-3 3S6 4 6 3s1-3 3-3 3 2 3 3" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M12 21c0-1-1-3-3-3s-3 2-3 3 1 3 3 3 3-2 3-3" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
        <h5 class="text-muted">No products found</h5>
        <p class="text-muted small">Try adjusting your search or filter criteria</p>
    </div>

    <!-- loading spinner for infinite scroll -->
    <div id="infinite-loader" class="text-center my-3" style="display:none">
        <div class="spinner-border spinner-border-sm" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            'use strict';

            // DOM elements
            const $grid = $('#products-grid');
            const $loader = $('#infinite-loader');
            const $emptyState = $('#empty-state');
            const $resultsInfo = $('#results-info');
            const $resultsCount = $('#results-count');
            const $search = $('#search');
            const $categoryFilter = $('#category-filter');

            // State management
            let state = {
                page: 1,
                loading: false,
                allLoaded: false,
                query: '',
                category: '',
                total: 0,
                categories: []
            };

            // Utility functions
            const utils = {
                escapeHtml: function(s) {
                    if (!s) return '';
                    const map = {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#39;'
                    };
                    return String(s).replace(/[&<>"']/g, ch => map[ch]);
                },

                formatCurrency: function(n) {
                    return new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0
                    }).format(n);
                },

                throttle: function(func, wait) {
                    let timeout;
                    return function executedFunction(...args) {
                        const later = () => {
                            clearTimeout(timeout);
                            func(...args);
                        };
                        clearTimeout(timeout);
                        timeout = setTimeout(later, wait);
                    };
                },

                debounce: function(func, wait) {
                    let timeout;
                    return function executedFunction(...args) {
                        const later = () => {
                            clearTimeout(timeout);
                            func(...args);
                        };
                        clearTimeout(timeout);
                        timeout = setTimeout(later, wait);
                    };
                }
            };

            // Render functions
            const render = {
                skeletons: function(count) {
                    const fragment = document.createDocumentFragment();
                    for (let i = 0; i < count; i++) {
                        const col = document.createElement('div');
                        col.className = 'col-12 col-sm-6 col-md-4 col-lg-3';
                        col.innerHTML = `
                            <div class="card product-card p-2">
                                <div class="skeleton-img mb-3" style="height:180px;background:#e9ecef;border-radius:4px"></div>
                                <div class="mb-2"><div class="skeleton" style="height:20px;width:70%;background:#e9ecef;border-radius:4px"></div></div>
                                <div class="mb-2"><div class="skeleton" style="height:16px;width:40%;background:#e9ecef;border-radius:4px"></div></div>
                                <div class="mt-auto"><div class="skeleton" style="height:36px;width:100%;background:#e9ecef;border-radius:4px"></div></div>
                            </div>
                        `;
                        fragment.appendChild(col);
                    }
                    $grid[0].appendChild(fragment);
                },

                products: function(products) {
                    if (products.length === 0) return;

                    // Remove skeletons
                    $grid.find('.skeleton, .skeleton-img').closest('.col-12').remove();

                    // Batch DOM operations using DocumentFragment
                    const fragment = document.createDocumentFragment();

                    products.forEach(p => {
                        const image = p.image_url || `https://picsum.photos/400/300?random=${p.id}`;
                        const col = document.createElement('div');
                        col.className = 'col-12 col-sm-6 col-md-4 col-lg-3';
                        col.innerHTML = `
                            <div class="card product-card h-100 shadow-sm">
                                <img src="${image}" 
                                     class="card-img-top" 
                                     alt="${utils.escapeHtml(p.name)}" 
                                     style="height:180px;object-fit:cover" 
                                     loading="lazy"
                                     onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'">
                                <div class="card-body d-flex flex-column">
                                    ${p.category ? `<span class="badge bg-secondary mb-2" style="width:fit-content;font-size:0.7rem">${utils.escapeHtml(p.category)}</span>` : ''}
                                    <h5 class="card-title mb-1" title="${utils.escapeHtml(p.name)}" style="font-size:0.95rem;line-height:1.3">
                                        ${utils.escapeHtml(p.name)}
                                    </h5>
                                    <p class="card-text small text-muted mb-2" style="font-size:0.8rem;line-height:1.4">
                                        ${utils.escapeHtml(p.short_description || '')}
                                    </p>
                                    <div class="mt-auto d-flex justify-content-between align-items-center">
                                        <div class="fw-bold text-primary" style="font-size:0.95rem">
                                            ${utils.formatCurrency(p.price || 0)}
                                        </div>
                                        <button class="btn btn-sm btn-primary add-to-cart" data-id="${p.id}">
                                            Add
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                        fragment.appendChild(col);
                    });

                    $grid[0].appendChild(fragment);
                },

                emptyState: function(show) {
                    if (show && $grid.children().length === 0) {
                        $emptyState.show();
                        $grid.hide();
                    } else {
                        $emptyState.hide();
                        $grid.show();
                    }
                },

                resultsInfo: function(total) {
                    state.total = total;
                    if (total > 0) {
                        $resultsCount.text(total);
                        $resultsInfo.show();
                    } else {
                        $resultsInfo.hide();
                    }
                }
            };

            // API functions
            const api = {
                loadCategories: function() {
                    $.getJSON("{{ route('products.categories') }}")
                        .done(function(categories) {
                            state.categories = categories;
                            categories.forEach(cat => {
                                $categoryFilter.append(
                                    `<option value="${utils.escapeHtml(cat)}">${utils.escapeHtml(cat)}</option>`
                                );
                            });
                        })
                        .fail(function() {
                            console.error('Failed to load categories');
                        });
                },

                loadProducts: function(reset = false) {
                    if (state.loading || (state.allLoaded && !reset)) return;

                    state.loading = true;
                    if (reset) {
                        $grid.empty();
                        state.page = 1;
                        state.allLoaded = false;
                        render.skeletons(12);
                    } else {
                        $loader.show();
                    }

                    const params = new URLSearchParams();
                    if (state.query) params.append('q', state.query);
                    if (state.category) params.append('category', state.category);
                    params.append('page', state.page);

                    const url = "{{ route('products.list') }}?" + params.toString();

                    $.getJSON(url)
                        .done(function(data) {
                            const products = Array.isArray(data.data) ? data.data : [];

                            if (products.length === 0) {
                                if (reset) {
                                    render.emptyState(true);
                                }
                                state.allLoaded = true;
                            } else {
                                render.emptyState(false);
                                render.products(products);
                                state.page++;

                                if (data.next_page_url === null || state.page > data.last_page) {
                                    state.allLoaded = true;
                                }
                            }

                            render.resultsInfo(data.total || 0);
                        })
                        .fail(function() {
                            console.error('Failed to load products');
                            state.allLoaded = true;
                            if (reset) {
                                render.emptyState(true);
                            }
                        })
                        .always(function() {
                            state.loading = false;
                            $loader.hide();
                        });
                }
            };

            // Event handlers
            const handlers = {
                search: utils.debounce(function() {
                    const query = $search.val().trim();
                    if (state.query !== query) {
                        state.query = query;
                        state.page = 1;
                        state.allLoaded = false;
                        api.loadProducts(true);
                    }
                }, 350),

                categoryChange: function() {
                    const category = $categoryFilter.val();
                    if (state.category !== category) {
                        state.category = category;
                        state.page = 1;
                        state.allLoaded = false;
                        api.loadProducts(true);
                    }
                },

                scroll: utils.throttle(function() {
                    if (state.allLoaded || state.loading) return;

                    const scrollPos = window.scrollY + window.innerHeight;
                    const docHeight = document.documentElement.scrollHeight;

                    if (docHeight - scrollPos < 300) {
                        api.loadProducts(false);
                    }
                }, 200)
            };

            // Cart functions
            const cart = {
                add: function(productId) {
                    const $btn = $(`.add-to-cart[data-id="${productId}"]`);
                    const originalText = $btn.html();

                    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

                    $.ajax({
                        url: "{{ route('cart.add') }}",
                        method: 'POST',
                        data: {
                            product_id: productId,
                            quantity: 1,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                $btn.html('<i class="bi bi-check"></i> Added')
                                    .removeClass('btn-primary')
                                    .addClass('btn-success');

                                setTimeout(function() {
                                    $btn.html(originalText)
                                        .removeClass('btn-success')
                                        .addClass('btn-primary')
                                        .prop('disabled', false);
                                }, 2000);

                                // Trigger cart updated event to update navbar badge
                                $(document).trigger('cartUpdated');

                                // Show success message (optional)
                                if (typeof toastr !== 'undefined') {
                                    toastr.success(response.message);
                                }
                            }
                        },
                        error: function(xhr) {
                            $btn.prop('disabled', false).html(originalText);
                            const error = xhr.responseJSON?.message ||
                                'Failed to add product to cart';

                            if (xhr.status === 401) {
                                if (confirm(
                                        'Please login to add items to cart. Do you want to login?'
                                    )) {
                                    window.location.href = '/login';
                                }
                            } else {
                                alert(error);
                            }
                        }
                    });
                }
            };

            // Initialize
            $(document).ready(function() {
                // Load categories
                api.loadCategories();

                // Event listeners
                $search.on('input', handlers.search);
                $categoryFilter.on('change', handlers.categoryChange);

                // Throttled scroll handler
                $(window).on('scroll', handlers.scroll);

                // Add to cart handler
                $(document).on('click', '.add-to-cart', function() {
                    const productId = $(this).data('id');
                    cart.add(productId);
                });

                // Initial load
                api.loadProducts(true);
            });
        })();
    </script>
@endpush
