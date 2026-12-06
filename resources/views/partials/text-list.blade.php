{{-- Hiển thị text nhiều dòng thành danh sách gạch đầu dòng --}}
<ul>
    @foreach (preg_split('/\R/', (string) $text, -1, PREG_SPLIT_NO_EMPTY) as $line)
        <li>{{ $line }}</li>
    @endforeach
</ul>
