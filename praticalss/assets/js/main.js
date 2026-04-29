function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

async function loadPublicFeed(type, containerId, renderer, emptyMessage) {
    const container = document.getElementById(containerId);
    if (!container) {
        return;
    }

    try {
        const response = await fetch(`../api/public_feed.php?type=${encodeURIComponent(type)}`);
        if (!response.ok) {
            throw new Error('Request failed');
        }

        const payload = await response.json();
        const items = Array.isArray(payload.items) ? payload.items : [];

        if (items.length === 0) {
            container.innerHTML = `<div class="bg-white p-4 rounded shadow text-sm text-gray-500">${escapeHtml(emptyMessage)}</div>`;
            return;
        }

        container.innerHTML = items.map(renderer).join('');
    } catch (error) {
        container.innerHTML = '<div class="bg-white p-4 rounded shadow text-sm text-red-700">Unable to load content right now.</div>';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    loadPublicFeed(
        'announcements',
        'announcements-list',
        function (item) {
            return `
                <article class="bg-white p-5 rounded shadow">
                    <h4 class="font-bold text-lg text-green-900">${escapeHtml(item.title)}</h4>
                    <p class="text-sm text-gray-500 mt-1">${escapeHtml(item.date)}</p>
                    <p class="text-sm text-gray-700 mt-3">${escapeHtml(item.content)}</p>
                </article>
            `;
        },
        'Announcements will appear here once they are published.'
    );

    loadPublicFeed(
        'activities',
        'activities-list',
        function (item) {
            return `
                <article class="bg-white p-5 rounded shadow">
                    <h4 class="font-bold text-lg text-green-900">${escapeHtml(item.title)}</h4>
                    <p class="text-sm text-gray-500 mt-1">${escapeHtml(item.date)}</p>
                    <p class="text-sm text-gray-700 mt-3">${escapeHtml(item.description || 'No description provided.')}</p>
                </article>
            `;
        },
        'Upcoming activities will appear here once they are created.'
    );
});
