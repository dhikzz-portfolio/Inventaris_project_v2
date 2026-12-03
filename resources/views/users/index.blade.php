<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold leading-tight text-slate-900 dark:text-white">Akun Pengguna</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">Kelola akun dan hak akses. Super Admin tidak memiliki akses operasional inventaris.</p>
        </div>
    </x-slot>

    @if (session('success'))
        <div role="status" class="mb-4 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-900 dark:bg-green-950/40 dark:text-green-200">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div role="alert" class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/40 dark:text-red-200">
            <ul class="list-disc ms-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900">
            <div class="flex items-start justify-between gap-2">
                <p class="text-[11px] font-semibold uppercase leading-4 tracking-wide text-slate-500 dark:text-slate-400">Total akun</p>
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                    <span class="material-icons-round text-lg" aria-hidden="true">group</span>
                </span>
            </div>
            <p class="mt-2 text-2xl font-bold leading-none tabular-nums text-slate-900 dark:text-slate-100">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900">
            <div class="flex items-start justify-between gap-2">
                <p class="text-[11px] font-semibold uppercase leading-4 tracking-wide text-slate-500 dark:text-slate-400">Aktif</p>
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-600 dark:bg-green-950/50 dark:text-green-300">
                    <span class="material-icons-round text-lg" aria-hidden="true">check_circle</span>
                </span>
            </div>
            <p class="mt-2 text-2xl font-bold leading-none tabular-nums text-slate-900 dark:text-slate-100">{{ $stats['active'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900">
            <div class="flex items-start justify-between gap-2">
                <p class="text-[11px] font-semibold uppercase leading-4 tracking-wide text-slate-500 dark:text-slate-400">Nonaktif</p>
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600 dark:bg-red-950/50 dark:text-red-300">
                    <span class="material-icons-round text-lg" aria-hidden="true">block</span>
                </span>
            </div>
            <p class="mt-2 text-2xl font-bold leading-none tabular-nums text-slate-900 dark:text-slate-100">{{ $stats['inactive'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900">
            <div class="flex items-start justify-between gap-2">
                <p class="text-[11px] font-semibold uppercase leading-4 tracking-wide text-slate-500 dark:text-slate-400">Super Admin</p>
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600 dark:bg-purple-950/50 dark:text-purple-300">
                    <span class="material-icons-round text-lg" aria-hidden="true">admin_panel_settings</span>
                </span>
            </div>
            <p class="mt-2 text-2xl font-bold leading-none tabular-nums text-slate-900 dark:text-slate-100">{{ $stats['account_admins'] }}</p>
        </div>
    </div>

    @php($selectedFilterCount = collect([$filters['role'], $filters['category'], $filters['status']])->filter(fn ($value) => $value !== '')->count())
    <form method="GET" action="{{ route('users.index') }}"
          x-data="{ filtersOpen: {{ $selectedFilterCount > 0 ? 'true' : 'false' }} }"
          onchange="this.requestSubmit()"
          class="mb-4 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm dark:border-slate-700 dark:bg-slate-900">
        <div class="flex flex-col gap-2 sm:flex-row">
          <div class="min-w-0 flex-1">
            <label for="user-search" class="sr-only">Cari akun</label>
            <input id="user-search" type="search" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama, email, kelas, atau unit kerja"
                   class="min-h-10 w-full rounded-xl border-slate-300 bg-white px-3 text-sm text-slate-800 placeholder:text-slate-400 focus:border-brand-500 focus:ring-brand-500 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100">
          </div>
          <button type="button" x-on:click="filtersOpen = !filtersOpen" x-bind:aria-expanded="filtersOpen" aria-controls="user-filter-panel"
                  class="inline-flex min-h-10 shrink-0 items-center justify-center gap-2 rounded-xl border border-brand-200 bg-white px-4 text-sm font-semibold text-brand-700 transition hover:bg-brand-50 focus:outline-none focus:ring-2 focus:ring-brand-500 dark:border-brand-800 dark:bg-slate-900 dark:text-brand-300 dark:hover:bg-brand-900/30">
              <span class="material-icons-round text-base" aria-hidden="true">filter_list</span>
              Filter
              @if ($selectedFilterCount > 0)
                  <span class="rounded-full bg-brand-100 px-2 py-0.5 text-[11px] font-bold text-brand-800 dark:bg-brand-900 dark:text-brand-200">{{ $selectedFilterCount }}</span>
              @endif
          </button>
        </div>

        <div id="user-filter-panel" x-show="filtersOpen" x-cloak x-transition class="mt-3 border-t border-slate-100 pt-3 dark:border-slate-800">
          <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
            <div>
            <label for="user-role" class="sr-only">Filter role</label>
            <x-searchable-select id="user-role" name="role" :selected="$filters['role']" submit
                :options="collect([['value' => '', 'label' => 'Semua role']])->merge(collect(\App\Enums\Role::cases())->map(fn ($roleOption) => ['value' => $roleOption->value, 'label' => $roleOption->label()]))->values()->all()"
                placeholder="Cari role…" class="mt-1 w-full" />
            </div>
            <div>
            <label for="user-category" class="sr-only">Filter kategori pengguna</label>
            <x-searchable-select id="user-category" name="category" :selected="$filters['category']" submit
                :options="[
                    ['value' => '', 'label' => 'Semua kategori'],
                    ['value' => 'SISWA', 'label' => 'Siswa'],
                    ['value' => 'GURU', 'label' => 'Guru'],
                    ['value' => 'STAF', 'label' => 'Staf / Tenaga Kependidikan'],
                    ['value' => 'LABORAN', 'label' => 'Operator — Laboran'],
                    ['value' => 'K3', 'label' => 'Operator — K3'],
                    ['value' => 'LAINNYA', 'label' => 'Lainnya (tanpa kategori)'],
                ]"
                placeholder="Cari kategori…" class="mt-1 w-full" />
            </div>
            <div>
            <x-searchable-select name="status" :selected="$filters['status']" submit
                :options="[
                    ['value' => '', 'label' => 'Semua status'],
                    ['value' => 'active', 'label' => 'Aktif'],
                    ['value' => 'inactive', 'label' => 'Nonaktif'],
                ]"
                placeholder="Cari status akun…" class="mt-1 w-full" />
            </div>
          </div>
          <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
            @if ($selectedFilterCount > 0 || $filters['search'] !== '')
                <a href="{{ route('users.index') }}" class="text-xs font-semibold text-slate-500 hover:underline dark:text-slate-400">Reset filter</a>
            @else
                <span></span>
            @endif
          </div>
        </div>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-1">
            @if ($editUser)
                @include('users._form', [
                    'user' => $editUser,
                    'action' => route('users.update', $editUser),
                    'method' => 'PUT',
                    'submitLabel' => 'Simpan Perubahan',
                ])
            @else
                @include('users._form', [
                    'user' => null,
                    'action' => route('users.store'),
                    'method' => 'POST',
                    'submitLabel' => 'Buat Pengguna',
                ])
            @endif
        </div>

        <div class="lg:col-span-2 self-start overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700 dark:bg-slate-900">
            <div class="border-b border-slate-100 px-4 py-3 text-sm font-semibold text-slate-800 dark:border-slate-800 dark:text-slate-100">Daftar Pengguna</div>
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[820px] table-fixed text-sm">
                    <colgroup>
                        <col class="w-[25%]">
                        <col class="w-[18%]">
                        <col class="w-[23%]">
                        <col class="w-[16%]">
                        <col class="w-[18%]">
                    </colgroup>
                    <thead class="border-b border-slate-200 bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-3 py-3.5 text-left">Pengguna</th>
                            <th scope="col" class="px-3 py-3.5 text-left">Role</th>
                            <th scope="col" class="px-3 py-3.5 text-left">Kategori / Cakupan</th>
                            <th scope="col" class="px-2 py-3.5 text-center">Login Terakhir</th>
                            <th scope="col" class="px-2 py-3.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach ($users as $user)
                            @php($accessScope = $user->accessScopeSummary())
                            <tr class="{{ $editUser && $editUser->id === $user->id ? 'bg-brand-50 dark:bg-brand-950/30' : 'hover:bg-slate-50 dark:hover:bg-slate-800/60' }}">
                                <td class="px-3 py-4">
                                    <div class="flex flex-wrap items-center gap-1.5 font-medium text-slate-800 dark:text-slate-100">
                                        {{ $user->displayName() }}
                                        @unless ($user->isActive())
                                            <span class="rounded-full bg-red-100 px-2 py-0.5 text-[10px] font-bold text-red-700">NONAKTIF</span>
                                        @endunless
                                    </div>
                                    <div class="font-mono text-[11px] text-slate-500 dark:text-slate-400">{{ $user->email }}</div>
                                </td>
                                <td class="px-3 py-4">
                                    <span @class([
                                        'inline-flex rounded-lg px-2.5 py-1 text-[10px] font-bold',
                                        'bg-purple-100 text-purple-700' => $user->role === 'SUPER_ADMIN',
                                        'bg-brand-100 text-brand-700' => $user->role === 'ADMIN',
                                        'bg-teal-100 text-teal-700' => $user->role === 'EDITOR_VALIDATOR',
                                        'bg-amber-100 text-amber-700' => $user->role === 'OPERATOR',
                                        'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' => $user->role === 'MEMBER',
                                    ])>{{ \App\Enums\Role::tryFrom($user->role)?->label() }}</span>
                                </td>
                                <td class="px-3 py-4 text-xs text-slate-600 dark:text-slate-300">
                                    <div>{{ $accessScope['label'] }}</div>
                                    @if ($accessScope['detail'])
                                        <div class="mt-1 text-[10px] text-slate-500 dark:text-slate-400">{{ $accessScope['detail'] }}</div>
                                    @endif
                                    @if ($user->role === 'OPERATOR' && $user->roomScopes->isNotEmpty())
                                        <div class="mt-1 truncate text-[10px] text-brand-700 dark:text-brand-300" title="{{ $user->roomScopes->pluck('room.name')->implode(', ') }}">Lab: {{ $user->roomScopes->pluck('room.name')->implode(', ') }}</div>
                                    @endif
                                </td>
                                <td class="px-2 py-4 text-center text-xs text-slate-500 dark:text-slate-400">{{ $user->last_login_at?->format('d M Y H:i') ?: 'belum pernah' }}</td>
                                <td class="px-2 py-4 text-center align-middle">
                                    <div class="mx-auto flex w-[96px] flex-col items-stretch gap-1.5">
                                        <a href="{{ route('users.show', $user) }}"
                                           class="inline-flex min-h-8 w-full items-center justify-center rounded-lg border border-slate-200 bg-white px-2 text-[11px] font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-brand-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">Detail</a>
                                        @if ($user->isSuperAdmin())
                                            <span class="inline-flex min-h-8 w-full items-center justify-center rounded-lg bg-slate-100 px-2 text-[10px] font-semibold text-slate-500 dark:bg-slate-800 dark:text-slate-400" title="Akun Super Admin utama tidak dapat diubah Super Admin Pengguna">Terkunci</span>
                                        @else
                                            <a href="{{ route('users.index', ['edit' => $user->id]) }}"
                                               class="inline-flex min-h-8 w-full items-center justify-center rounded-lg border border-brand-600 bg-brand-600 px-2 text-[11px] font-semibold text-white transition hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 dark:border-brand-500 dark:bg-brand-500 dark:hover:bg-brand-400">Ubah</a>
                                            @if ($user->id !== auth()->id())
                                                <form method="POST" action="{{ route('users.status', $user) }}" class="w-full" onsubmit="return confirm('Ubah status akun {{ $user->name }}?')">
                                                    @csrf
                                                    <button class="inline-flex min-h-8 w-full items-center justify-center rounded-lg border px-2 text-[11px] font-semibold transition focus:outline-none focus:ring-2 {{ $user->isActive() ? 'border-red-200 bg-red-50 text-red-700 hover:bg-red-100 focus:ring-red-500 dark:border-red-900 dark:bg-red-950/40 dark:text-red-300 dark:hover:bg-red-950/60' : 'border-green-200 bg-green-50 text-green-700 hover:bg-green-100 focus:ring-green-500 dark:border-green-900 dark:bg-green-950/40 dark:text-green-300 dark:hover:bg-green-950/60' }}">
                                                        {{ $user->isActive() ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="divide-y divide-slate-100 md:hidden dark:divide-slate-800">
                @foreach ($users as $user)
                    @php($accessScope = $user->accessScopeSummary())
                    <article @class([
                        'space-y-3 p-4',
                        'bg-brand-50 dark:bg-brand-950/30' => $editUser && $editUser->id === $user->id,
                    ])>
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-800 dark:text-slate-100">{{ $user->displayName() }}</p>
                                @if ($user->email)
                                    <p class="truncate font-mono text-[11px] text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                                @endif
                            </div>                                    <span @class([
                                'shrink-0 rounded-full px-2 py-1 text-[10px] font-bold',
                                'bg-purple-100 text-purple-700' => $user->role === 'SUPER_ADMIN',
                                'bg-brand-100 text-brand-700' => $user->role === 'ADMIN',
                                'bg-teal-100 text-teal-700' => $user->role === 'EDITOR_VALIDATOR',
                                'bg-amber-100 text-amber-700' => $user->role === 'OPERATOR',
                                'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' => $user->role === 'MEMBER',
                            ])>{{ \App\Enums\Role::tryFrom($user->role)?->label() }}</span>
                        </div>
                        <div class="space-y-0.5 text-xs text-slate-500 dark:text-slate-400">
                            <p>{{ $accessScope['label'] }}</p>
                            @if ($accessScope['detail'])
                                <p class="text-[11px]">{{ $accessScope['detail'] }}</p>
                            @endif
                            @if ($user->role === 'OPERATOR' && $user->roomScopes->isNotEmpty())
                                <p class="text-[11px] text-brand-700 dark:text-brand-300">Lab: {{ $user->roomScopes->pluck('room.name')->implode(', ') }}</p>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-400 dark:text-slate-500">
                            <p>Login terakhir: {{ $user->last_login_at?->format('d M Y H:i') ?: 'belum pernah' }}</p>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('users.show', $user) }}"
                                   class="inline-flex min-h-9 items-center rounded-lg px-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">Detail</a>
                                @unless ($user->isSuperAdmin())
                                    <a href="{{ route('users.index', ['edit' => $user->id]) }}"
                                       class="inline-flex min-h-9 items-center rounded-lg px-2.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-50 dark:text-brand-300 dark:hover:bg-slate-800">Ubah</a>
                                @endunless
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="px-4 py-3">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
