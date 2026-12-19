import Chart from 'chart.js/auto';
const deleteConfirmDialog = document.querySelector('#delete-confirm-dialog');

if (deleteConfirmDialog instanceof HTMLDialogElement) {
    const title = deleteConfirmDialog.querySelector('#delete-confirm-title');
    const message = deleteConfirmDialog.querySelector('#delete-confirm-message');
    const submit = deleteConfirmDialog.querySelector('#delete-confirm-submit');
    const cancel = deleteConfirmDialog.querySelector('#delete-confirm-cancel');
    const close = deleteConfirmDialog.querySelector('#delete-confirm-close');
    let pendingForm = null;

    document.addEventListener('click', (event) => {
        const trigger = event.target instanceof Element
            ? event.target.closest('[data-open-delete-confirm]')
            : null;

        if (!trigger) {
            return;
        }

        const form = trigger.closest('.delete-work-order-form');
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        pendingForm = form;
        title.textContent = form.dataset.confirmTitle || 'Delete work order?';
        message.textContent = form.dataset.confirmMessage || 'This action cannot be undone.';
        submit.textContent = form.dataset.confirmLabel || 'Delete work order';
        deleteConfirmDialog.showModal();
    });

    const closeDialog = () => {
        pendingForm = null;
        deleteConfirmDialog.close();
    };

    cancel.addEventListener('click', closeDialog);
    close.addEventListener('click', closeDialog);

    submit.addEventListener('click', () => {
        if (pendingForm instanceof HTMLFormElement) {
            pendingForm.requestSubmit();
        }
    });

    deleteConfirmDialog.addEventListener('click', (event) => {
        if (event.target === deleteConfirmDialog) {
            closeDialog();
        }
    });
}
// AI4I 2020 Machine Failure Analytics Charts
const machineAnalyticsElement = document.querySelector('#machine-analytics-data');

if (machineAnalyticsElement instanceof HTMLScriptElement) {
    const machineData = JSON.parse(machineAnalyticsElement.textContent || '{}');

    // 1. Machine failure distribution
    const failureCanvas = document.querySelector('#machineFailureChart');

    if (failureCanvas instanceof HTMLCanvasElement) {
        new Chart(failureCanvas, {
            type: 'doughnut',
            data: {
                labels: machineData.failureLabels,
                datasets: [{
                    data: machineData.failureValues,
                    backgroundColor: ['#e11d48', '#10b981'],
                    borderWidth: 0,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                },
            },
        });
    }

    // 2. Failures by product type
    const typeCanvas = document.querySelector('#machineTypeChart');

    if (typeCanvas instanceof HTMLCanvasElement) {
        new Chart(typeCanvas, {
            type: 'bar',
            data: {
                labels: machineData.typeLabels,
                datasets: [{
                    label: 'Machine failures',
                    data: machineData.typeValues,
                    backgroundColor: '#0f766e',
                    borderRadius: 6,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                        },
                    },
                },
                plugins: {
                    legend: {
                        display: false,
                    },
                },
            },
        });
    }

    // 3. Recorded failure causes
    const causeCanvas = document.querySelector('#machineCauseChart');

    if (causeCanvas instanceof HTMLCanvasElement) {
        new Chart(causeCanvas, {
            type: 'bar',
            data: {
                labels: machineData.causeLabels,
                datasets: [{
                    label: 'Recorded occurrences',
                    data: machineData.causeValues,
                    backgroundColor: '#0284c7',
                    borderRadius: 6,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                        },
                    },
                },
                plugins: {
                    legend: {
                        display: false,
                    },
                },
            },
        });
    }
}
// AI4I 2020 Diagnostic Analytics Charts
const diagnosticElement = document.querySelector('#diagnostic-machine-data');

if (diagnosticElement instanceof HTMLScriptElement) {
    const diagnosticData = JSON.parse(diagnosticElement.textContent || '{}');

    // 1. Recorded failure causes
    const diagnosticCauseCanvas = document.querySelector('#diagnosticCauseChart');

    if (diagnosticCauseCanvas instanceof HTMLCanvasElement) {
        new Chart(diagnosticCauseCanvas, {
            type: 'bar',
            data: {
                labels: diagnosticData.causeLabels,
                datasets: [{
                    label: 'Recorded occurrences',
                    data: diagnosticData.causeValues,
                    backgroundColor: '#7c3aed',
                    borderRadius: 6,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                    },
                },
                plugins: {
                    legend: { display: false },
                },
            },
        });
    }

    // 2. Relative operating-condition differences
    const diagnosticConditionCanvas = document.querySelector('#diagnosticConditionChart');

    if (diagnosticConditionCanvas instanceof HTMLCanvasElement) {
        const relativeDifferences = diagnosticData.normalValues.map((normal, index) => {
            const failure = diagnosticData.failureValues[index];

            return normal !== 0
                ? Number((((failure - normal) / normal) * 100).toFixed(2))
                : 0;
        });

        new Chart(diagnosticConditionCanvas, {
            type: 'bar',
            data: {
                labels: diagnosticData.conditionLabels,
                datasets: [{
                    label: 'Difference from no-failure average (%)',
                    data: relativeDifferences,
                    backgroundColor: '#7c3aed',
                    borderRadius: 6,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        ticks: {
                            callback: (value) => `${value}%`,
                        },
                    },
                },
                plugins: {
                    legend: { display: false },
                },
            },
        });
    }
}