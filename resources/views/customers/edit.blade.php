<x-app-layout title="Edit customer">
    <div class="page wrap-narrow">
        <a class="back-link" href="{{ route('customers.index') }}"><x-icon name="chevron-left" class="h-4 w-4" /> Customer Accounts</a>
        <header class="mb-[18px]">
            <h1 class="page-title">Edit customer</h1>
            <p class="page-sub">Editing customer #{{ $customer->id }}, {{ $customer->full_name }}.</p>
        </header>

        <form method="POST" action="{{ route('customers.update', $customer) }}" class="card p-[22px] sm:p-8" novalidate>
            @csrf
            @include('partials.error-summary')
            @method('PUT')
            @include('customers._form')
            <div class="form-actions">
                <a class="btn btn-quiet" href="{{ route('customers.index') }}">Cancel</a>
                <x-primary-button>Save changes</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
