@component('mail::layout')
    {{-- Header --}}
    @slot('header')
        @component('mail::header', ['url' => config('app.url')])
            {{ config('app.name') }}
        @endcomponent
    @endslot

    {{-- Body --}}
    {{ $slot }}

    {{-- Subcopy --}}
    @isset($subcopy)
        @slot('subcopy')
            @component('mail::subcopy')
                {{ $subcopy }}
            @endcomponent
        @endslot
    @endisset

    {{-- Footer --}}
    @slot('footer')
        @component('mail::footer')
            <p style="text-align: center">
                Please don't reply to this email! Click
                <a href="https://www.google.com.ua" target="_blank"
                >here</a
                >
                if you want to contact us. Best regards from the Ghana
                Water Company Limited!
            </p>
        @endcomponent
    @endslot
@endcomponent
