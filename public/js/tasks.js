const modal = document.getElementById("task-modal");
const modalTitle = modal.querySelector(".modal-header h2");
const modalBody = modal.querySelector(".modal-body");
async function openDeleteConfirmation(button) {
    modal.classList.add("open");
    modalTitle.textContent = "Confirm Delete!";
    modalBody.innerHTML = "Loading...";

    const id = button.dataset.id;
    try {
        const response = await fetch(`/tasks/${id}/delete`);
        if (!response.ok) throw new Error();
        const deleteForm = await response.text();
        modalBody.innerHTML = deleteForm;
    } catch (err) {
        modalBody.innerHTML = "Could not load UI";
        setTimeout(() => {
            modal.classList.remove("open");
        }, 1000);
    }
}

document.addEventListener("click", (e) => {
    if (
        e.target === modal ||
        e.target.closest([".modal-close", "[data-modal-close]"])
    ) {
        modal.classList.remove("open");
    }
});

async function confirmDelete(button) {
    button.disabled = true;
    button.innerText = "Deleting...";
    const id = button.dataset.id;

    const csrf_token = document
        .querySelector('meta[name="csrf_token"]')
        ?.getAttribute("content");
    try {
        const response = await fetch(`/tasks/${id}`, {
            method: "delete",
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": csrf_token,
            },
        });

        if (!response.ok) throw new Error();

        modalBody.innerHTML = "Deleted Successfully!";

        setTimeout(() => {
            modal.classList.remove("open");
            document
                .querySelector(`#tasks-grid button[data-id="${id}"]`)
                ?.closest(".task-card")
                ?.remove();

            // Last card gone: show the empty state
            if (!document.querySelector("#tasks-grid .task-card")) {
                renderTaskCards([]);
            }
        }, 1000);
    } catch (err) {
        console.log("Error", err);
        //
    } finally {
        button.disabled = false;
        button.innerText = "Yes! Delete";
    }
}

const searchInput = document.getElementById("task-search");
let controller = null;
let searchTimeoutId;

searchInput.addEventListener("input", () => {
    clearTimeout(searchTimeoutId);
    searchTimeoutId = setTimeout(searchTasks, 300);
});

async function searchTasks() {
    if (controller) controller.abort();
    controller = new AbortController();

    const searchTerm = searchInput.value;

    const params = new URLSearchParams({
        search: searchTerm,
    });

    try {
        const response = await fetch(`/tasks/search?${params}`, {
            signal: controller.signal,
        });

        if (!response.ok) throw new Error("Failed to load tasks");

        const tasks = await response.json();
        renderTaskCards(tasks);
    } catch (err) {
        console.log("Error occurred");
    }
}

function renderTaskCards(tasks) {
    const grid = document.getElementById("tasks-grid");
    grid.innerHTML = "";

    // Empty state
    if (tasks.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full rounded-lg border border-gray-200 bg-white p-8 text-center">
                <h3 class="text-lg font-semibold text-gray-800">
                    No tasks found
                </h3>
                <p class="mt-2 text-sm text-gray-500">
                    ${searchInput.value ? "Try a different search term." : "Create your first task to get started."}
                </p>
            </div>
        `;
        return;
    }

    tasks.forEach((task) => {
        const statusLabel = formatStatus(task.status);
        const dueDate = task.due_date ? formatDate(task.due_date) : "Not set";

        const statusClasses = {
            pending: "bg-yellow-100 text-yellow-800",
            in_progress: "bg-blue-100 text-blue-800",
            completed: "bg-green-100 text-green-800",
        };

        const card = document.createElement("div");

        card.className =
            "task-card flex h-full flex-col rounded-lg border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md";

        card.innerHTML = `
            <h3 class="mb-2 text-lg font-semibold wrap-break-word text-gray-900">
                ${escapeHtml(task.title)}
            </h3>

            <p class="mb-4 line-clamp-3 text-sm leading-relaxed text-gray-600">
                ${escapeHtml(task.description || "No description provided.")}
            </p>

            <div class="mt-auto mb-4 flex flex-wrap items-center justify-between gap-2">
                <span class="rounded-full px-3 py-1 text-xs font-medium ${
                    statusClasses[task.status] ?? "bg-gray-100 text-gray-800"
                }">
                    ${escapeHtml(statusLabel)}
                </span>

                <span class="text-sm text-gray-500">
                    Due: ${escapeHtml(dueDate)}
                </span>
            </div>

            <div class="flex items-center gap-2 border-t border-gray-100 pt-4">
                <a href="/tasks/${encodeURIComponent(task.id)}"
                    class="rounded-md border border-gray-300 px-3 py-2 text-sm hover:bg-gray-100">
                    View
                </a>

                <a href="/tasks/${encodeURIComponent(task.id)}/edit"
                    class="rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">
                    Edit
                </a>

                <button type="button" data-id="${escapeHtml(task.id)}" onclick="openDeleteConfirmation(this)"
                    class="ml-auto cursor-pointer rounded-md bg-red-50 px-3 py-2 text-sm text-red-700 hover:bg-red-100">
                    Delete
                </button>
            </div>
        `;

        grid.appendChild(card);
    });
}

// "in_progress" -> "In progress" (matches ucfirst(str_replace('_', ' ', ...)))
function formatStatus(status) {
    const text = status.replace(/_/g, " ");
    return text.charAt(0).toUpperCase() + text.slice(1);
}

// "2026-11-30" -> "Nov 30, 2026" (matches format('M d, Y'))
function formatDate(dateString) {
    return new Date(dateString).toLocaleDateString("en-US", {
        month: "short",
        day: "2-digit",
        year: "numeric",
        timeZone: "UTC", // stop the date shifting a day
    });
}

// Prevent XSS, since task titles are user-provided
function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}
