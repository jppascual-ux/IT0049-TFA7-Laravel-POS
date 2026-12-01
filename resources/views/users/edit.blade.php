<x-app-layout title="Edit user">
    <div class="page wrap-narrow">
        <a class="back-link" href="{{ route('users.index') }}"><x-icon name="chevron-left" class="h-4 w-4" /> User Accounts</a>
        <header class="mb-[18px]">
            <h1 class="page-title">Edit user</h1>
            <p class="page-sub">Update {{ '@'.$user->username }} or their profile picture.</p>
        </header>

        {{-- enctype is required for the file upload --}}
        <form method="POST" action="{{ route('users.update', $user) }}" enctype="multipart/form-data" class="card p-[22px] sm:p-8" novalidate>
            @csrf
            @method('PUT')
            @include('partials.error-summary')

            <div class="mb-7 border-b border-ink/[.07] pb-7" data-avatar-field>
                <p class="field-label" id="avatar-label">Profile picture</p>
                <div class="grid items-center gap-4 sm:grid-cols-[112px_1fr]">
                    <img src="{{ $user->avatarUrl() }}" alt="Current profile picture" data-avatar-preview
                         class="h-28 w-28 rounded-full object-cover shadow-[0_12px_30px_-10px_rgba(0,0,0,.3)] ring-1 ring-ink/10" width="112" height="112">
                    <div>
                        <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp" class="peer sr-only"
                               data-avatar-input aria-labelledby="avatar-label" @error('avatar') aria-invalid="true" @enderror>
                        <label for="avatar" data-avatar-zone @class([
                            'flex min-h-[112px] cursor-pointer flex-col items-center justify-center gap-1 rounded-[14px] border-[1.5px] border-dashed p-4 text-center transition duration-300 ease-apple hover:border-action peer-focus-visible:ring-4 peer-focus-visible:ring-action/30',
                            'border-danger' => $errors->has('avatar'),
                            'border-hair' => ! $errors->has('avatar'),
                        ])>
                            <svg class="h-[26px] w-[26px] text-action" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 15.5V4.5M7.5 9L12 4.5 16.5 9"/><path d="M4.5 15v2.5a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2V15"/></svg>
                            <span class="font-semibold text-link">Choose a photo</span>
                            <span class="text-[13px] text-graphite">or drag it here. JPG, PNG or WebP, up to 2 MB.</span>
                            <span class="text-[13px] text-ink empty:hidden" data-avatar-name></span>
                        </label>
                        <p class="mt-2 text-[13px] text-danger empty:hidden" data-avatar-note aria-live="polite"></p>
                        <x-input-error :messages="$errors->get('avatar')" />
                        <p class="field-hint">Cropped to a 200 × 200 thumbnail. Leave empty to keep the current picture.</p>
                    </div>
                </div>
            </div>

            @include('users._form')

            <div class="form-actions">
                <a class="btn btn-quiet" href="{{ route('users.index') }}">Cancel</a>
                <x-primary-button>Save changes</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
