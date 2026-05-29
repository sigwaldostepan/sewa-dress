{{-- slug input --}}
@php
    $target = $field['target'] ?? 'name';
@endphp

@include('crud::fields.inc.wrapper_start')
    <label>{!! $field['label'] !!}</label>
    @include('crud::fields.inc.translatable_icon')

    @if(isset($field['prefix']) || isset($field['suffix'])) <div class="input-group"> @endif
        @if(isset($field['prefix'])) <span class="input-group-text">{!! $field['prefix'] !!}</span> @endif
        <input
            type="text"
            name="{{ $field['name'] }}"
            value="{{ old_empty_or_null($field['name'], '') ??  $field['value'] ?? $field['default'] ?? '' }}"
            data-target="{{ $target }}"
            @include('crud::fields.inc.attributes')
        >
        @if(isset($field['suffix'])) <span class="input-group-text">{!! $field['suffix'] !!}</span> @endif
    @if(isset($field['prefix']) || isset($field['suffix'])) </div> @endif

    {{-- HINT --}}
    @if (isset($field['hint']))
        <p class="help-block">{!! $field['hint'] !!}</p>
    @endif
@include('crud::fields.inc.wrapper_end')


@loadOnce('bpFieldInitSlugScript')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        initSlugs();

        // Also watch for DOM mutations to support dynamically loaded forms (like modals or tabs)
        const observer = new MutationObserver(function(mutations) {
            initSlugs();
        });
        observer.observe(document.body, { childList: true, subtree: true });

        function initSlugs() {
            const slugInputs = document.querySelectorAll('input[data-target]:not([data-slug-initialized])');
            slugInputs.forEach(function(slugInput) {
                slugInput.setAttribute('data-slug-initialized', 'true');
                const targetName = slugInput.getAttribute('data-target');
                const form = slugInput.closest('form');
                if (!form) return;
                const targetInput = form.querySelector(`input[name="${targetName}"]`);
                if (!targetInput) return;

                let isUserEdited = slugInput.value !== '';

                slugInput.addEventListener('input', function() {
                    isUserEdited = true;
                });

                targetInput.addEventListener('input', function() {
                    if (!isUserEdited) {
                        slugInput.value = slugify(targetInput.value);
                    }
                });
            });
        }

        function slugify(text) {
            return text.toString().toLowerCase()
                .trim()
                .replace(/\s+/g, '-')           // Replace spaces with -
                .replace(/[^\w\-]+/g, '')       // Remove all non-word chars
                .replace(/\-\-+/g, '-')         // Replace multiple - with single -
                .replace(/^-+/, '')             // Trim - from start
                .replace(/-+$/, '');            // Trim - from end
        }
    });
</script>
@endLoadOnce
