{{-- Username and full name, shared by create and edit. $user is a new or existing User. --}}
<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <x-input-label for="username">Username <span class="font-normal text-graphite">(required)</span></x-input-label>
        <x-text-input id="username" name="username" type="text" maxlength="50" autocomplete="off"
                      :value="old('username', $user->username)" :invalid="$errors->has('username')" />
        <x-input-error :messages="$errors->get('username')" />
        <p class="field-hint">Must be unique. Letters, numbers, - and _ only.</p>
    </div>
    <div>
        <x-input-label for="full_name">Full name <span class="font-normal text-graphite">(required)</span></x-input-label>
        <x-text-input id="full_name" name="full_name" type="text" maxlength="100" autocomplete="off"
                      :value="old('full_name', $user->full_name)" :invalid="$errors->has('full_name')" />
        <x-input-error :messages="$errors->get('full_name')" />
    </div>
</div>
