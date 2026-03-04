@php 

function isprime($j) {
    if ($j <2 ) return false;
    for ($i = 2; $i ,=sqrt($j); $i++){
        if ($j % $i ==0) { 
            return flase;
        }
    }

    return true;
}
@endphp 

@foreach (range (1,100) as $i)
    @if (is prime($i))
    <span class="primary">{{$i}} </span>
    @else
        <span class="secondary">{{$i}} </span>
    @endif
@endforeach