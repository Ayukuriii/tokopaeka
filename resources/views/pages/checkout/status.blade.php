@extends('layouts.app')

@section('title', 'Payment Status')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            @if (isset($order) && $order)
                <div class="card">
                    <div class="card-body p-4">
                        <h4 class="card-title mb-4">Payment Status</h4>

                        <div class="mb-4">
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>Order Number:</strong></div>
                                <div class="col-sm-8">{{ $order->order_number }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>Status:</strong></div>
                                <div class="col-sm-8">
                                    @php
                                        $statusColors = [
                                            'paid' => 'success',
                                            'pending' => 'warning',
                                            'failed' => 'danger',
                                            'expired' => 'secondary',
                                            'cancelled' => 'secondary',
                                            'challenge' => 'warning',
                                        ];
                                        $color = $statusColors[$order->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ strtoupper($order->status) }}</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4"><strong>Total Amount:</strong></div>
                                <div class="col-sm-8">
                                    <strong class="text-primary">Rp
                                        {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </div>

                        <hr>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        @if (session('warning'))
                            <div class="alert alert-warning alert-dismissible fade show mb-3" role="alert">
                                {{ session('warning') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <div class="d-flex gap-2 justify-content-center mb-4">
                            <button type="button" class="btn btn-primary" id="btn-open-payment">
                                <i class="fas fa-credit-card me-2"></i>Open Payment Page
                            </button>
                            <button type="button" class="btn btn-outline-primary" id="btn-check-status">
                                <i class="fas fa-sync-alt me-2"></i>Check Status
                            </button>
                        </div>

                        <div id="status-message" class="alert" style="display:none"></div>

                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Order Items</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Quantity</th>
                                                <th>Price</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($order->orderItems as $item)
                                                <tr>
                                                    <td>{{ $item->name }}</td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                                    <td>Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 text-center">
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-home me-2"></i>Back to Home
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="card">
                    <div class="card-body text-center py-5">
                        <h5 class="text-muted">Order not found</h5>
                        <a href="{{ route('home') }}" class="btn btn-primary mt-3">Back to Home</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script
        src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        (function() {
            'use strict';

            const orderNumber = @json(request('order'));
            const orderSnapToken = @json($order->snap_token ?? null);
            const sessionSnapToken = @json(session('snap_token'));

            // Get snap token from various sources
            function getSnapToken() {
                // Priority: sessionStorage > session > database
                let token = sessionStorage.getItem('snap_token_' + orderNumber);

                if (!token && sessionSnapToken) {
                    token = sessionSnapToken;
                    // Save to sessionStorage for future use
                    sessionStorage.setItem('snap_token_' + orderNumber, token);
                }

                if (!token && orderSnapToken) {
                    token = orderSnapToken;
                    // Save to sessionStorage for future use
                    sessionStorage.setItem('snap_token_' + orderNumber, token);
                }

                return token;
            }

            // Save snap token to sessionStorage
            function saveSnapToken(token) {
                if (token) {
                    sessionStorage.setItem('snap_token_' + orderNumber, token);
                }
            }

            // Initialize: save token to sessionStorage if available
            const initialToken = sessionSnapToken || orderSnapToken;
            if (initialToken) {
                saveSnapToken(initialToken);
            }

            // Open payment in new tab
            function openPayment() {
                const snapToken = getSnapToken();

                if (!snapToken) {
                    alert('Payment token not available. Please try checkout again.');
                    return;
                }

                // Open Midtrans payment in new tab
                const snapUrl =
                    '{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/v2/vtweb/' : 'https://app.sandbox.midtrans.com/snap/v2/vtweb/' }}' +
                    snapToken;
                const paymentWindow = window.open(snapUrl, '_blank');

                if (!paymentWindow) {
                    alert('Please allow popups for this site to open payment page.');
                    return;
                }

                // Check if payment window is closed
                const checkClosed = setInterval(function() {
                    if (paymentWindow.closed) {
                        clearInterval(checkClosed);
                        // Refresh status when window is closed
                        setTimeout(function() {
                            checkStatus();
                        }, 1000);
                    }
                }, 1000);
            }

            // Check transaction status
            function checkStatus() {
                const $btn = $('#btn-check-status');
                const $message = $('#status-message');
                const originalHtml = $btn.html();

                $btn.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm me-2"></span>Checking...');
                $message.hide();

                $.ajax({
                    url: "{{ route('checkout.check-status') }}",
                    method: 'GET',
                    data: {
                        order: orderNumber
                    },
                    success: function(response) {
                        if (response.success) {
                            // Reload page to show updated status
                            location.reload();
                        } else {
                            $message.removeClass('alert-success alert-danger')
                                .addClass('alert-warning')
                                .text(response.message || 'Failed to check status')
                                .show();
                        }
                    },
                    error: function(xhr) {
                        const error = xhr.responseJSON?.message || 'Failed to check status';
                        $message.removeClass('alert-success alert-warning')
                            .addClass('alert-danger')
                            .text(error)
                            .show();
                    },
                    complete: function() {
                        $btn.prop('disabled', false).html(originalHtml);
                    }
                });
            }

            // Event handlers
            $(document).ready(function() {
                $('#btn-open-payment').on('click', openPayment);
                $('#btn-check-status').on('click', checkStatus);

                // Auto-open payment if snap token is available and order is pending
                const snapToken = getSnapToken();
                const orderStatus = @json($order->status ?? null);
                if (snapToken && orderStatus === 'pending') {
                    setTimeout(function() {
                        openPayment();
                    }, 500);
                }
            });
        })();
    </script>
@endpush
