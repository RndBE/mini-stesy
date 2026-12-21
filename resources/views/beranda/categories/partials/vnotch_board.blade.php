{{-- Papan peil v-notch. Variabel dari vnotch_weir.blade.php; posisinya ikut $vnBack. --}}
{{-- Papan peil: rentang elevasi_min .. elevasi_max (Batas Atas Peil) --}}
<path
    d="M{{ $vnBoardX + $vnBoardW - 4 }} {{ $vnBoardBot }}H{{ $vnBoardX + 4 }}C{{ $vnBoardX + 1.79 }} {{ $vnBoardBot }} {{ $vnBoardX }} {{ $vnBoardBot - 1.79 }} {{ $vnBoardX }} {{ $vnBoardBot - 4 }}V{{ $vnBoardTop + 4 }}C{{ $vnBoardX }} {{ $vnBoardTop + 1.79 }} {{ $vnBoardX + 1.79 }} {{ $vnBoardTop }} {{ $vnBoardX + 4 }} {{ $vnBoardTop }}H{{ $vnBoardX + $vnBoardW - 4 }}C{{ $vnBoardX + $vnBoardW - 1.79 }} {{ $vnBoardTop }} {{ $vnBoardX + $vnBoardW }} {{ $vnBoardTop + 1.79 }} {{ $vnBoardX + $vnBoardW }} {{ $vnBoardTop + 4 }}V{{ $vnBoardBot - 4 }}C{{ $vnBoardX + $vnBoardW }} {{ $vnBoardBot - 1.79 }} {{ $vnBoardX + $vnBoardW - 1.79 }} {{ $vnBoardBot }} {{ $vnBoardX + $vnBoardW - 4 }} {{ $vnBoardBot }}Z"
    fill="#FFD178" stroke="black" stroke-linecap="round" stroke-linejoin="round" />

@foreach ($vnTicks as $vnT)
    @php $ty = $vnElevToY($vnT['e']); @endphp
    @if ($vnT['major'])
        {{-- Tick mayor: baji merah seperti artwork --}}
        <path
            d="M{{ $vnTickX }} {{ $ty - 1.2 }}H{{ $vnTickX + $vnMajorLen }}L{{ $vnTickX + $vnMajorLen - 1.45 }} {{ $ty + 1.2 }}H{{ $vnTickX }}Z"
            fill="#FF0000" />
        <text x="{{ $vnLabelX }}" y="{{ $ty + $vnLabelFont * 0.35 }}"
            font-size="{{ $vnLabelFont }}" text-anchor="start"
            font-family="ui-sans-serif, system-ui, sans-serif" fill="#1f2937"
            font-weight="700">{{ $vnT['label'] }}</text>
    @else
        <path d="M{{ $vnTickX }} {{ $ty }}H{{ $vnTickX + $vnMinorLen }}" stroke="black"
            stroke-width="0.9" stroke-linejoin="round" />
    @endif
@endforeach

