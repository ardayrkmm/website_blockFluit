<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-slug-form]').forEach(function (form) {
            const source = form.querySelector('[data-slug-source]');
            const target = form.querySelector('[data-slug-target]');
            let editedSlug = Boolean(target.value);

            target.addEventListener('input', function () {
                editedSlug = true;
            });

            source.addEventListener('input', function () {
                if (editedSlug) {
                    return;
                }

                target.value = source.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            });
        });
    });
</script>
