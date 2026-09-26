@props([
    'name',
    'slug',
])

<div>
    <a class="flex items-center justify-between p-2.5 rounded-xl bg-primary-fixed/40 hover:bg-primary hover:text-on-primary group transition-all"
        href="/{{ $slug }}">
        <span
            class="font-label-ui text-label-ui font-medium text-primary group-hover:text-on-primary truncate">{{ $name }}</span>
    </a>
</div>
