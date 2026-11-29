(function () {
    'use strict';

    const onReady = (callback) => {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback);
        } else {
            callback();
        }
    };

    onReady(function () {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }

        document.querySelectorAll('img[data-cover]').forEach(function (image) {
            image.addEventListener('error', function () {
                image.src = '/assets/images/cover-placeholder.svg';
                image.classList.add('is-fallback');
            }, { once: true });
        });

        document.querySelectorAll('[data-confirm]').forEach(function (element) {
            const message = element.getAttribute('data-confirm') || 'Lanjutkan tindakan ini?';

            if (element.tagName === 'FORM') {
                element.addEventListener('submit', function (event) {
                    if (!window.confirm(message)) {
                        event.preventDefault();
                    }
                });
            } else {
                element.addEventListener('click', function (event) {
                    if (!window.confirm(message)) {
                        event.preventDefault();
                    }
                });
            }
        });

        document.querySelectorAll('[data-nav-toggle]').forEach(function (button) {
            const target = document.querySelector(button.getAttribute('data-nav-toggle'));
            if (!target) {
                return;
            }

            button.addEventListener('click', function () {
                const isHidden = target.classList.toggle('hidden');
                button.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            });
        });

        document.querySelectorAll('[data-flash-close]').forEach(function (button) {
            button.addEventListener('click', function () {
                const flash = button.closest('[data-flash]');
                if (flash) {
                    flash.remove();
                }
            });
        });

        document.querySelectorAll('[data-field-select]').forEach(function (select) {
            const form = select.closest('form') || document;
            const update = function () {
                const selectedField = select.value;
                form.querySelectorAll('[data-subject-group]').forEach(function (group) {
                    const matches = selectedField === '' || group.getAttribute('data-subject-group') === selectedField;
                    group.classList.toggle('hidden', !matches);
                    if (!matches) {
                        group.querySelectorAll('input[type="checkbox"]').forEach(function (checkbox) {
                            checkbox.checked = false;
                        });
                    }
                });
            };

            select.addEventListener('change', update);
            update();
        });

        document.querySelectorAll('[data-subject-checkbox]').forEach(function (checkbox) {
            const counter = document.querySelector('[data-selected-count]');
            if (!counter) {
                return;
            }

            const updateCount = function () {
                const checked = document.querySelectorAll('[data-subject-checkbox]:checked').length;
                counter.textContent = String(checked);
            };

            checkbox.addEventListener('change', updateCount);
            updateCount();
        });

        document.querySelectorAll('[data-print]').forEach(function (button) {
            button.addEventListener('click', function () {
                window.print();
            });
        });

        document.querySelectorAll('canvas[data-chart]').forEach(function (canvas) {
            if (!window.Chart) {
                return;
            }

            const type = canvas.getAttribute('data-chart');
            const labels = JSON.parse(canvas.getAttribute('data-chart-labels') || '[]');
            const values = JSON.parse(canvas.getAttribute('data-chart-values') || '[]');

            const isBar = type === 'bar';

            new window.Chart(canvas, {
                type: isBar ? 'bar' : 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: canvas.getAttribute('data-chart-label') || 'Total',
                        data: values,
                        borderColor: '#1d4ed8',
                        backgroundColor: isBar ? 'rgba(29, 78, 216, 0.72)' : 'rgba(29, 78, 216, 0.12)',
                        borderWidth: isBar ? 0 : 2,
                        borderRadius: isBar ? 4 : 0,
                        maxBarThickness: 34,
                        tension: 0.35,
                        fill: !isBar,
                        pointBackgroundColor: '#1d4ed8',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 3,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f2744',
                            padding: 10,
                            cornerRadius: 6,
                            displayColors: false,
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#64748b', font: { size: 11 } },
                            border: { display: false },
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#94a3b8', font: { size: 11 }, precision: 0 },
                            grid: { color: 'rgba(148, 163, 184, 0.18)' },
                            border: { display: false },
                        },
                    },
                },
            });
        });
    });
})();
