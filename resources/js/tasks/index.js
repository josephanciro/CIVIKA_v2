/* Task page UI behavior: navigation, search, filtering, and empty state. */

/* TASK PAGE NAVIGATION */
const createTaskButton = document.getElementById("createTaskButton");

if (createTaskButton) {
    createTaskButton.addEventListener("click", function () {
        window.location.href = "/tasks/create";
    });
}

/* SEARCH AND FILTER UI */
const taskSearch = document.getElementById("taskSearch");
const statusFilter = document.getElementById("statusFilter");
const priorityFilter = document.getElementById("priorityFilter");
const resetFilters = document.getElementById("resetFilters");
const taskTableBody = document.getElementById("taskTableBody");
const emptyState = document.getElementById("emptyState");
const tableFooter = document.getElementById("tableFooter");

function filterTasks() {
    if (!taskTableBody || !taskSearch || !statusFilter || !priorityFilter) {
        return;
    }

    const searchValue = taskSearch.value.trim().toLowerCase();
    const selectedStatus = statusFilter.value;
    const selectedPriority = priorityFilter.value;

    const rows = Array.from(taskTableBody.querySelectorAll("tr"));
    let visibleCount = 0;

    rows.forEach(function (row) {
        const rowText = row.textContent.toLowerCase();
        const status = row.dataset.status;
        const priority = row.dataset.priority;

        const matchesSearch = rowText.includes(searchValue);
        const matchesStatus = !selectedStatus || status === selectedStatus;
        const matchesPriority = !selectedPriority || priority === selectedPriority;

        const visible = matchesSearch && matchesStatus && matchesPriority;
        row.hidden = !visible;

        if (visible) {
            visibleCount++;
        }
    });

    if (emptyState) {
        emptyState.hidden = visibleCount !== 0;
    }

    if (tableFooter) {
        tableFooter.textContent =
            "Showing " + visibleCount +
            (visibleCount === 1 ? " task" : " tasks");
    }
}

if (taskSearch) taskSearch.addEventListener("input", filterTasks);
if (statusFilter) statusFilter.addEventListener("change", filterTasks);
if (priorityFilter) priorityFilter.addEventListener("change", filterTasks);

if (resetFilters) {
    resetFilters.addEventListener("click", function () {
        if (taskSearch) taskSearch.value = "";
        if (statusFilter) statusFilter.value = "";
        if (priorityFilter) priorityFilter.value = "";
        filterTasks();
    });
}

/* INITIALIZE UI FILTERS */
filterTasks();
