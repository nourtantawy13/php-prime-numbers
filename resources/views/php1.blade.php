<style>
.primary {
    color: #15803d;
    font-weight: 700;
}

.secondary {
    color: #64748b;
}
</style>

@php
function isprime($j) {
    if ($j < 2) return false;

    for ($i = 2; $i <= sqrt($j); $i++) {
        if ($j % $i == 0) {
            return false;
        }
    }

    return true;
}
@endphp

@foreach (range(1, 100) as $i)
    @if (isprime($i))
        <span class="primary">{{ $i }} </span>
    @else
        <span class="secondary">{{ $i }} </span>
    @endif
@endforeach
