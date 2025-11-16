document.addEventListener('DOMContentLoaded', function () {
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
            }
        });
    });

    const targets = document.querySelectorAll('.wp-block-columns');
    targets.forEach(target => {
        observer.observe(target);
    });
});