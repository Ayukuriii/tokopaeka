@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body p-4">
                    <h4 class="card-title mb-4">Complete Your Payment</h4>
                    <p class="text-muted mb-4">Order Number: <strong>{{ $order->order_number }}</strong></p>

                    <div id="snap-container"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script
        src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                console.log('success', result);
                window.location.href = "{{ route('checkout.finish') }}?order_id={{ $order->order_number }}";
            },
            onPending: function(result) {
                console.log('pending', result);
                window.location.href = "{{ route('checkout.unfinish') }}?order_id={{ $order->order_number }}";
            },
            onError: function(result) {
                console.log('error', result);
                window.location.href = "{{ route('checkout.error') }}?order_id={{ $order->order_number }}";
            },
            onClose: function() {
                console.log('customer closed the popup without finishing the payment');
            }
        });
    </script>
@endpush
