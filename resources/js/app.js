import "./bootstrap";

// A double click sends a form only once
document.addEventListener("submit", (event) => {
    const form = event.target;

    if (event.defaultPrevented || form.method !== "post") {
        return;
    }

    if (form.dataset.sent) {
        event.preventDefault();
    }

    form.dataset.sent = "yes";
});

// After the browser's back button, forms can be sent again
window.addEventListener("pageshow", () => {
    document.querySelectorAll("form[data-sent]").forEach((form) => delete form.dataset.sent);
});
