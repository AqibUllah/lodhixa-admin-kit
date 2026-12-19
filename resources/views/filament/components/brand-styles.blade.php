@php
    use App\Support\Adminkit;

    $secondary = Adminkit::secondaryColor();
    $sidebarBranding = Adminkit::sidebarBranding();
@endphp

<style>
    :root {
        --lodhixa-secondary: {{ $secondary }};
    }

    .lodhixa-footer {
        padding: 1rem 1.5rem;
        text-align: center;
        font-size: 0.75rem;
        color: rgb(113 113 122);
    }

    .dark .lodhixa-footer {
        color: rgb(161 161 170);
    }

    .lodhixa-footer a:hover {
        color: var(--lodhixa-secondary);
    }
    @if (! $sidebarBranding)
        .fi-sidebar-header .fi-logo {
            display: none;
        }
    @endif
</style>
