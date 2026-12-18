const modal = document.getElementById("contact-modal");
const modalTitle = modal ? modal.querySelector(".modal-header h2") : null;
const modalBody = modal ? modal.querySelector(".modal-body") : null;

async function openDeleteModal(button) {
    const id = button.dataset.id;

    modalTitle.textContent = "Confirm Deletion?";
    modalBody.innerHTML = '<p class="text-sm text-slate-500">Loading...</p>';
    modal.classList.add("open");

    try {
        const response = await fetch(`/contacts/${id}/delete`);

        if (!response.ok) {
            throw new Error("Could not load content");
        }

        modalBody.innerHTML = await response.text();
    } catch (error) {
        modalBody.innerHTML = '<p class="text-sm text-red-600">Failed to load content.</p>';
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

function formatDate(dateString) {
    if (!dateString) return "";
    const date = new Date(dateString);
    if (Number.isNaN(date.getTime())) return "";
    return date.toLocaleDateString("en-US", {
        month: "short",
        day: "2-digit",
        year: "numeric",
    });
}

function renderCards(contacts) {
    const grid = document.getElementById("contacts-grid");
    if (!grid) return;

    if (!contacts || contacts.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full bg-white border border-slate-200 rounded-xl p-8 text-center text-slate-500">
                <h3 class="text-base font-semibold text-slate-700">No contacts found</h3>
                <p class="text-sm mt-1">Try a different search term.</p>
            </div>
        `;
        return;
    }

    grid.innerHTML = contacts
        .map(
            (contact) => `
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 flex flex-col justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">${escapeHtml(contact.name)}</h3>
                    <p class="text-sm text-slate-600 mt-1 line-clamp-2">${escapeHtml(contact.email)}</p>
                    <div class="mt-4 flex items-center justify-between text-xs">
                        <span class="bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full font-medium">Contact</span>
                        <span class="text-slate-500">Added: ${formatDate(contact.created_at)}</span>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <a href="/contacts/${contact.id}" class="px-3 py-1.5 text-sm border border-slate-300 rounded-md hover:bg-slate-50 text-slate-700 font-medium transition">View</a>
                        <a href="/contacts/${contact.id}/edit" class="px-3 py-1.5 text-sm bg-blue-600 hover:bg-blue-700 text-white rounded-md font-medium transition">Edit</a>
                    </div>
                    <button type="button" class="px-3 py-1.5 text-sm bg-red-50 hover:bg-red-100 text-red-600 rounded-md font-medium transition cursor-pointer" data-id="${contact.id}" onclick="openDeleteModal(this)">Delete</button>
                </div>
            </div>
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
        renderCards(payload.data);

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
