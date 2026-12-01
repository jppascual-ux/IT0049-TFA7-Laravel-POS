<x-app-layout title="User Accounts">
    <div class="page wrap">
        <header class="mb-[18px] flex flex-wrap items-end justify-between gap-x-5 gap-y-3.5">
            <div>
                <h1 class="page-title">User Accounts</h1>
                <p class="page-sub">{{ $users->total() }} {{ Str::plural('user', $users->total()) }}{{ $search !== '' ? ' match “'.$search.'”' : ' in the database' }}</p>
            </div>
            <a class="btn" href="{{ route('users.create') }}"><x-icon name="plus" /> New user</a>
        </header>

        @include('partials.search', ['action' => route('users.index'), 'value' => $search, 'placeholder' => 'Search users'])

        <div class="card overflow-hidden">
            @if ($users->isEmpty())
                <div class="px-5 py-12 text-center text-graphite">
                    @if ($search !== '')
                        <p class="text-[19px] font-semibold text-ink">No matches</p>
                        <p class="mt-1">No user matches “{{ $search }}”. <a href="{{ route('users.index') }}">Show all users</a></p>
                    @else
                        <p class="text-[19px] font-semibold text-ink">No users yet</p>
                        <p class="mt-1">Add the first staff account.</p>
                        <a class="btn mt-4" href="{{ route('users.create') }}"><x-icon name="plus" /> New user</a>
                    @endif
                </div>
            @else
                {{-- Mobile first: rows are contact-style cells; from md they become a table --}}
                <table class="block w-full md:table">
                    <thead class="hidden md:table-header-group">
                        <tr class="text-left text-[13px] font-semibold text-graphite">
                            <th class="w-16 px-4 py-3">Avatar</th>
                            <th class="px-4 py-3">Full name</th>
                            <th class="px-4 py-3">Username</th>
                            <th class="px-4 py-3">Added</th>
                            <th class="w-px px-4 py-3"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="block divide-y divide-ink/[.07] md:table-row-group md:divide-y-0">
                        @foreach ($users as $user)
                            <tr class="relative grid grid-cols-[44px_1fr_auto] items-center gap-x-3 px-4 py-3 transition-colors hover:bg-ink/[.025] md:table-row md:p-0">
                                <td class="md:border-t md:border-ink/[.07] md:px-4 md:py-3">
                                    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->username }}’s avatar" class="h-11 w-11 rounded-full object-cover ring-1 ring-ink/10" loading="lazy" width="44" height="44">
                                </td>
                                <td class="min-w-0 md:border-t md:border-ink/[.07] md:px-4 md:py-3">
                                    <a href="{{ route('users.edit', $user) }}" class="block truncate font-medium text-ink no-underline after:absolute after:inset-0 hover:underline md:after:hidden">{{ $user->full_name }}</a>
                                    <span class="block truncate text-sm text-graphite md:hidden">{{ '@'.$user->username }}</span>
                                </td>
                                <td class="hidden md:table-cell md:border-t md:border-ink/[.07] md:px-4 md:py-3">{{ '@'.$user->username }}</td>
                                <td class="hidden text-graphite md:table-cell md:border-t md:border-ink/[.07] md:px-4 md:py-3">{{ $user->created_at->format('M j, Y') }}</td>
                                <td class="relative z-10 md:border-t md:border-ink/[.07] md:px-4 md:py-3 md:text-right">
                                    <a class="btn btn-quiet btn-sm" href="{{ route('users.edit', $user) }}" aria-label="Edit {{ $user->full_name }}">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{ $users->links('partials.pagination') }}
    </div>
</x-app-layout>
