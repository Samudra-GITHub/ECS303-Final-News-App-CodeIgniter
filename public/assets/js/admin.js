// Client-side check of the article form. A convenience only: the server validates again.
(function () {
    const form = document.getElementById('article-form');
    if (!form) return;

    const rules = { title: [5, 255], summary: [10, 500], body: [20, 100000] };

    form.addEventListener('submit', function (event) {
        for (const [name, [min, max]] of Object.entries(rules)) {
            const field = form.elements[name];
            const length = field.value.trim().length;
            if (length < min || length > max) {
                event.preventDefault();
                alert(name.charAt(0).toUpperCase() + name.slice(1) + ' must be ' + min + ' to ' + max + ' characters.');
                field.focus();
                return;
            }
        }
    });
})();
