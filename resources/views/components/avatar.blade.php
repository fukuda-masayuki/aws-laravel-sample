@props(['user'])
<span class="person"><span aria-hidden="true" class="avatar tone-{{ $user->id % 6 }}">{{ mb_substr($user->name, 0, 1) }}</span>{{ $user->name }}</span>
