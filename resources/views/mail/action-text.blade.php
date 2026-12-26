{{-- Plain text, so nothing may be escaped: "&" in the link must stay "&". --}}
{!! $greeting !!}

{!! implode("\n", $introLines) !!}

{!! $actionText !!}:
{!! $actionUrl !!}

{!! implode("\n", $outroLines) !!}

Rookology
