{{-- Shown at the top of a form when validation fails --}}
@if ($errors->any())
    <div class="notice notice-error" role="alert">
        <x-icon name="alert" />
        <div><strong class="text-ink">Fix {{ $errors->count() === 1 ? '1 field' : $errors->count().' fields' }} to continue.</strong></div>
    </div>
@endif
