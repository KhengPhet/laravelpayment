@extends('layouts.app')

@section('content')
<div class="container text-center mt-5">
    <h3>Scan KHQR to Pay</h3>
    <p><strong>{{ $product->name }}</strong> - ${{ number_format($product->price,0) }}</p>

    @if($qr)
    {!! QrCode::size(300)->generate($qr) !!}
    <p class="mt-2 text-muted">MD5: {{ $md5 }}</p>
    @else
    <p class="text-danger">QR generation failed</p>
    @endif

    <h2 class="text-danger mt-3" id="countdown">120</h2>
    <p>Expires in <span id="seconds">120</span> seconds</p>

    <a href="{{ route('home') }}" class="btn btn-secondary">Cancel</a>
</div>

<script>
    let seconds = 120;
const timer = setInterval(() => {
    seconds--;
    document.getElementById('countdown').innerText = seconds;
    document.getElementById('seconds').innerText = seconds;

    if (seconds % 5 === 0 && seconds > 0) {
        fetch("{{ route('verify.transaction') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ md5: "{{ $md5 }}" })
        })
        .then(res => res.json())
        .then(data => {
            if (data.responseCode === 0) {
                clearInterval(timer);
                alert("Payment Success ✅");
                window.location.href = "{{ route('home') }}";
            }
        });
    }

    if (seconds <= 0) {
        clearInterval(timer);
        alert("QR Expired ❌");
        window.location.href = "{{ route('home') }}";
    }
}, 1000);
</script>
@endsection