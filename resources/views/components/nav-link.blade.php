@props(['active' => false])

<a {{ $attributes }}  aria-current="{{ $active ? 'page' : null }}"
class={{ $active ? 'font-medium text-indigo-600 bg-indigo-50' : 'font-medium text-slate-700 hover:text-indigo-600 hover:bg-indigo-50' }}>
 {{ $slot }}
</a>