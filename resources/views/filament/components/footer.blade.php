@php
    use App\Support\Adminkit;

    $footerText = Adminkit::footerText();
    $footerUrl = Adminkit::footerUrl();
@endphp

@if (filled($footerText))
    <footer class="lodhixa-footer">
        @if (filled($footerUrl))
            <a href="{{ $footerUrl }}" target="_blank" rel="noopener noreferrer">{{ $footerText }}</a>
        @else
            <span>{{ $footerText }}</span>
        @endif
    </footer>
@endif
