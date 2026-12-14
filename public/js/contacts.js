const modal = document.getElementById("contact-modal");
const modalTitle = modal ? modal.querySelector(".modal-header h2") : null;
const modalBody = modal ? modal.querySelector(".modal-body") : null;

async function openDeleteModal(button) {
    const id = button.dataset.id;

    modalTitle.textContent = "Confirm Deletion?";
    modalBody.innerHTML = "<p>Loading...</p>";
    modal.classList.add("open");

    try {
        const response = await fetch(`/contacts/${id}/delete`);

        if (!response.ok) {
            throw new Error("Could not load content");
        }

        modalBody.innerHTML = await response.text();
    } catch (error) {
        modalBody.innerHTML = "<p>Failed to load content.</p>";
    }
}

document.addEventListener("click", (e) => {
    if (
        modal &&
        (e.target.closest(".modal-close, [data-modal-close]") || e.target === modal)
    ) {
        modal.classList.remove("open");
    }
});

async function confirmDelete(button) {
    const id = button.dataset.id;
    const form = document.getElementById("delete-confirmation");
    const token = form.querySelector('input[name="_token"]').value;

    button.disabled = true;
    button.textContent = "Deleting...";

    try {
        const response = await fetch(`/contacts/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": token,
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
            },
        });

        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        modal.classList.remove("open");
        await fetchContacts();
    } catch (error) {
        console.error(error);
        alert("Could not delete the contact. Please try again.");
    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

const searchInput = document.getElementById("search");
let controller = null;
let timeoutId = null;

function escapeHtml(value) {
    return String(value ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");
}

function renderTable(contacts) {
    const tbody = document.querySelector("table tbody");
    if (!tbody) return;

    if (!contacts || contacts.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4">
                    <div class="empty-state">
                        <h3>No contacts found</h3>
                        <p>Try a different search term.</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = contacts
        .map(
            (contact) => `
            <tr>
                <td>${contact.id}</td>
                <td>${escapeHtml(contact.name)}</td>
                <td>${escapeHtml(contact.email)}</td>
                <td>
                    <a href="/contacts/${contact.id}" class="btn btn-secondary">View</a>
                    <a href="/contacts/${contact.id}/edit" class="btn btn-secondary">Edit</a>
                    <button type="button" class="btn btn-danger" data-id="${contact.id}" onclick="openDeleteModal(this)">Delete</button>
                </td>
            </tr>
        `
        )
        .join("");
}

async function fetchContacts(url = null) {
    if (controller) {
        controller.abort();
    }
    controller = new AbortController();

    const searchTerm = searchInput ? searchInput.value : "";
    const targetUrl =
        url || `/contacts?${new URLSearchParams({ search: searchTerm })}`;

    try {
        const response = await fetch(targetUrl, {
            headers: {
                Accept: "application/json",
                "X-Requested-With": "XMLHttpRequest",
            },
            signal: controller.signal,
        });

        if (!response.ok) {
            throw new Error(`Server responded with: ${response.status}`);
        }

        const payload = await response.json();
        renderTable(payload.data);

        const paginationEl = document.getElementById("pagination-links");
        if (paginationEl && payload.pagination !== undefined) {
            paginationEl.innerHTML = payload.pagination;
        }
    } catch (error) {
        if (error.name !== "AbortError") {
            console.error("Error occurred while fetching contacts.");
        }
    }
}

if (searchInput) {
    searchInput.addEventListener("input", () => {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => fetchContacts(), 300);
    });
}

document.addEventListener("click", (e) => {
    const link = e.target.closest("#pagination-links a");
    if (link) {
        e.preventDefault();
        fetchContacts(link.href);
    }
});
