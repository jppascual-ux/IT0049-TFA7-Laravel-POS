<x-app-layout variant="marketing" title="Activities">
    <section class="wrap pb-9 pt-[52px] text-center sm:pb-14 sm:pt-[92px]">
        <h1 class="rise mx-auto max-w-[13ch] text-[40px] font-bold leading-[1.07] tracking-tightest sm:text-[64px] lg:max-w-[15ch] lg:text-[80px]" style="--i:0">The POS, rebuilt in Laravel.</h1>
        <p class="rise mx-auto mt-4 max-w-[34ch] text-[19px] leading-[1.42] text-graphite sm:text-[21px]" style="--i:1">IT0049 activities TFA5 to TFA7. Choose one to see what it added, then try it live.</p>
        <div class="rise mt-7 flex flex-wrap justify-center gap-3" style="--i:2">
            <a class="btn" href="{{ route('users.index') }}">Open User Accounts</a>
            <a class="btn btn-ghost" href="#activities">Choose an activity</a>
        </div>
    </section>

    <section id="activities" class="wrap scroll-mt-16" aria-label="Activities">
        <div class="grid gap-3 md:grid-cols-2">
            @php $tfa7 = $activities[7]; @endphp
            <article class="flex min-h-[580px] flex-col overflow-hidden rounded-4xl bg-black px-[22px] pt-11 text-center text-[#f5f5f7] sm:min-h-[640px] sm:pt-[60px] md:col-span-2" data-reveal>
                <p class="hue hue-form text-[17px] font-semibold">TFA7</p>
                <h2 class="mx-auto mt-1.5 max-w-[16ch] text-[32px] font-bold leading-[1.1] tracking-[-.03em] sm:text-[40px] lg:text-[56px]">{{ $tfa7['title'] }}</h2>
                <p class="mx-auto mt-3 max-w-[38ch] text-[#a1a1a6]">Create and edit customers and users with validated forms. Profile pictures are cropped into thumbnails and stored on the public disk.</p>
                <div class="mt-[22px] flex flex-wrap justify-center gap-3">
                    <a class="btn btn-light" href="{{ route('tfa.show', 7) }}">Explore TFA7</a>
                    <a class="btn btn-ghost-light" href="{{ route('customers.create') }}">New customer</a>
                </div>
                <div class="mt-auto flex justify-center pb-10 pt-9">@include('partials.art.avatar')</div>
            </article>

            @foreach ([6, 5] as $n)
                @php $a = $activities[$n]; @endphp
                <article class="flex min-h-[520px] flex-col overflow-hidden rounded-4xl bg-mist px-[22px] pt-11 text-center sm:pt-[60px]" data-reveal style="--i: {{ $loop->iteration }}">
                    <p class="hue hue-{{ $a['theme'] }} text-[17px] font-semibold">TFA{{ $n }}</p>
                    <h2 class="mx-auto mt-1.5 max-w-[16ch] text-[32px] font-bold leading-[1.1] tracking-[-.03em] sm:text-[40px]">{{ $a['title'] }}</h2>
                    <p class="mx-auto mt-3 max-w-[36ch] text-graphite">{{ $a['tagline'] }}</p>
                    <div class="mt-[22px] flex flex-wrap justify-center gap-3">
                        <a class="btn" href="{{ route('tfa.show', $n) }}">Explore TFA{{ $n }}</a>
                    </div>
                    <div class="mt-auto pb-10 pt-9">@include('partials.art.'.$a['art'])</div>
                </article>
            @endforeach
        </div>

        <p class="pb-2 pt-10 text-center text-sm text-graphite">Login and protected pages arrive in TFA8.</p>
    </section>
</x-app-layout>
