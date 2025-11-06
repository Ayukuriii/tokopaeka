@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
    <div class="mb-4">
        <h1 class="h4 mb-0">Shopping Cart</h1>
        <p class="text-muted small mb-0">Manage your cart items</p>
    </div>

    <div id="cart-container">
        @if ($cartItems->count() > 0)
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th style="width: 100px">Image</th>
                                            <th>Product</th>
                                            <th style="width: 120px">Price</th>
                                            <th style="width: 150px">Quantity</th>
                                            <th style="width: 120px">Subtotal</th>
                                            <th style="width: 80px"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="cart-items">
                                        @foreach ($cartItems as $item)
                                            <tr data-item-id="{{ $item->id }}">
                                                <td>
                                                    <img src="https://picsum.photos/80/80?random={{ $item->product_id }}"
                                                        alt="{{ $item->product->name }}" class="img-thumbnail"
                                                        style="width: 80px; height: 80px; object-fit: cover;"
                                                        onerror="this.src='https://via.placeholder.com/80x80?text=No+Image'">
                                                </td>
                                                <td>
                                                    <div>
                                                        <h6 class="mb-1">{{ $item->product->name }}</h6>
                                                        @if ($item->product->category)
                                                            <span class="badge bg-secondary" style="font-size: 0.7rem">
                                                                {{ $item->product->category }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-primary">
                                                        {{ number_format($item->price, 0, ',', '.') }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="input-group input-group-sm">
                                                        <button class="btn btn-outline-secondary btn-qty-decrease"
                                                            type="button" data-item-id="{{ $item->id }}"
                                                            data-current-qty="{{ $item->quantity }}">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                        <input type="number" class="form-control text-center qty-input"
                                                            value="{{ $item->quantity }}" min="1"
                                                            data-item-id="{{ $item->id }}" style="max-width: 60px;">
                                                        <button class="btn btn-outline-secondary btn-qty-increase"
                                                            type="button" data-item-id="{{ $item->id }}"
                                                            data-current-qty="{{ $item->quantity }}">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="fw-bold" data-subtotal="{{ $item->id }}">
                                                        {{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-danger btn-remove-item"
                                                        type="button" data-item-id="{{ $item->id }}"
                                                        title="Remove item">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Order Summary</h5>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Total Items:</span>
                                <span class="fw-bold" id="total-items">{{ $cart->total_items }}</span>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="fw-bold">Total:</span>
                                <span class="fw-bold text-primary fs-5" id="cart-total">
                                    Rp {{ number_format($cart->total, 0, ',', '.') }}
                                </span>
                            </div>

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('checkout.process') }}" id="checkout-form">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100 mb-2" id="btn-checkout">
                                    <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                                </button>
                            </form>

                            <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="card">
                <div class="card-body text-center py-5">
                    <div class="mb-3">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" class="text-muted">
                            <path d="M9 12l2 2 4-4" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M21 12c-1 0-3-1-3-3s2-3 3-3 3 1 3 3-2 3-3 3" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M3 12c1 0 3-1 3-3S4 6 3 6 0 7 0 9s2 3 3 3" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M12 3c0 1-1 3-3 3S6 4 6 3s1-3 3-3 3 2 3 3" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M12 21c0-1-1-3-3-3s-3 2-3 3 1 3 3 3 3-2 3-3" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </div>
                    <h5 class="text-muted">Your cart is empty</h5>
                    <p class="text-muted small mb-4">Add some products to your cart to get started</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        Continue Shopping
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            'use strict';

            const formatCurrency = (n) => {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(n);
            };

            const formatNumber = (n) => {
                return new Intl.NumberFormat('id-ID').format(n);
            };

            const updateCartSummary = (data) => {
                if (data.cart_total !== undefined) {
                    $('#cart-total').text(formatCurrency(data.cart_total));
                }
                if (data.cart_items_count !== undefined) {
                    $('#total-items').text(data.cart_items_count);
                }
            };

            const updateItemSubtotal = (itemId, quantity, price) => {
                const subtotal = quantity * price;
                $(`[data-subtotal="${itemId}"]`).text(formatNumber(subtotal));
            };

            const updateQuantity = (itemId, quantity) => {
                $.ajax({
                    url: `/cart/${itemId}`,
                    method: 'PUT',
                    data: {
                        quantity: quantity,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            updateItemSubtotal(itemId, response.cart_item.quantity, response.cart_item
                                .price);
                            updateCartSummary(response);

                            // Update input value
                            $(`.qty-input[data-item-id="${itemId}"]`).val(response.cart_item.quantity);

                            // Update button data
                            $(`.btn-qty-decrease[data-item-id="${itemId}"]`).attr('data-current-qty',
                                response.cart_item.quantity);
                            $(`.btn-qty-increase[data-item-id="${itemId}"]`).attr('data-current-qty',
                                response.cart_item.quantity);

                            // Trigger cart updated event to update navbar badge
                            $(document).trigger('cartUpdated');
                        }
                    },
                    error: function(xhr) {
                        const error = xhr.responseJSON?.message || 'Failed to update cart';
                        alert(error);
                    }
                });
            };

            const removeItem = (itemId) => {
                if (!confirm('Are you sure you want to remove this item from cart?')) {
                    return;
                }

                $.ajax({
                    url: `/cart/${itemId}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            $(`tr[data-item-id="${itemId}"]`).fadeOut(300, function() {
                                $(this).remove();

                                // Check if cart is empty
                                if ($('#cart-items tr').length === 0) {
                                    location.reload();
                                } else {
                                    updateCartSummary(response);
                                }

                                // Trigger cart updated event to update navbar badge
                                $(document).trigger('cartUpdated');
                            });
                        }
                    },
                    error: function(xhr) {
                        const error = xhr.responseJSON?.message || 'Failed to remove item';
                        alert(error);
                    }
                });
            };

            // Event handlers
            $(document).ready(function() {
                // Quantity decrease
                $(document).on('click', '.btn-qty-decrease', function() {
                    const itemId = $(this).data('item-id');
                    const $input = $(`.qty-input[data-item-id="${itemId}"]`);
                    const currentQty = parseInt($input.val()) || 1;
                    if (currentQty > 1) {
                        updateQuantity(itemId, currentQty - 1);
                    }
                });

                // Quantity increase
                $(document).on('click', '.btn-qty-increase', function() {
                    const itemId = $(this).data('item-id');
                    const $input = $(`.qty-input[data-item-id="${itemId}"]`);
                    const currentQty = parseInt($input.val()) || 1;
                    updateQuantity(itemId, currentQty + 1);
                });

                // Quantity input change
                $(document).on('change', '.qty-input', function() {
                    const itemId = $(this).data('item-id');
                    const quantity = parseInt($(this).val()) || 1;
                    if (quantity < 1) {
                        $(this).val(1);
                        updateQuantity(itemId, 1);
                    } else {
                        updateQuantity(itemId, quantity);
                    }
                });

                // Remove item
                $(document).on('click', '.btn-remove-item', function() {
                    const itemId = $(this).data('item-id');
                    removeItem(itemId);
                });

                // Checkout form submission
                $('#checkout-form').on('submit', function(e) {
                    const $form = $(this);
                    const $btn = $('#btn-checkout');
                    const originalHtml = $btn.html();

                    // Disable button and show loading
                    $btn.prop('disabled', true).html(
                        '<span class="spinner-border spinner-border-sm me-2"></span>Processing...'
                    );

                    // Form will submit normally, but we add visual feedback
                    // If there's an error, the button will be re-enabled by page reload
                });
            });
        })();
    </script>
@endpush
