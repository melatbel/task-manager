import Sortable from 'sortablejs';

const list = document.getElementById('task-list');

const refreshPriorities = () => {
    list.querySelectorAll('.priority').forEach((badge, index) => {
        badge.textContent = `${index + 1}`;
    });
};

const saveOrder = async () => {
    refreshPriorities();

    const response = await fetch(list.dataset.url, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({
            project_id: Number(list.dataset.project),
            tasks: [...list.children].map((item) => Number(item.dataset.id)),
        }),
    });

    if (!response.ok) {
        window.location.reload();
    }
};

if (list) {
    Sortable.create(list, {
        handle: '.drag-handle',
        ghostClass: 'task-ghost',
        chosenClass: 'task-chosen',
        animation: 150,
        onEnd: saveOrder,
    });
}

const alertBox = document.querySelector('.alert');

if (alertBox) {
    setTimeout(() => {
        alertBox.classList.add('alert-hide');
        alertBox.addEventListener('transitionend', () => alertBox.remove(), { once: true });
    }, 4000);
}
