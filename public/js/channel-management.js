
const channelContainer = document.getElementById('channelContainer');

const channelModal = new bootstrap.Modal(
    document.getElementById('channelModal')
);

const serverModal = new bootstrap.Modal(
    document.getElementById('serverModal')
);

let channels = [];
let servers = [];

const headers = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    'X-CSRF-TOKEN': channelConfig.csrf
};

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function alertMessage(message, type = 'success') {
    document.getElementById('alertBox').innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show">
            ${escapeHtml(message)}
            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    `;
}

async function request(url, method = 'GET', body = null) {

    const options = {
        method,
        headers
    };

    if (body !== null) {
        options.body = JSON.stringify(body);
    }

    const response = await fetch(url, options);

    const data = await response.json();

    if (!response.ok || data.success === false || data.status === false) {
        throw new Error(data.message || 'Something went wrong.');
    }

    return data;
}

async function loadChannels() {

    try {

        channelContainer.innerHTML = `
            <div class="col-12 text-center py-5">
                Loading...
            </div>
        `;

        const data = await request(channelConfig.dataUrl);

        channels = data.channels || [];
        servers = data.servers || [];

        renderChannels();

    } catch (error) {

        channelContainer.innerHTML = `
            <div class="col-12">
                <div class="alert alert-danger">
                    ${escapeHtml(error.message)}
                </div>
            </div>
        `;
    }
}

function renderChannels() {

    if (!channels.length) {

        channelContainer.innerHTML = `
            <div class="col-12 text-center py-5">
                <h5>No channels found.</h5>
            </div>
        `;

        return;
    }

    channelContainer.innerHTML = channels.map(channel => {

        const channelServers = servers.filter(
            server => String(server.channel_id) === String(channel.id)
        );

        return `
            <div class="col-md-6 col-lg-4 mb-4">

                <div class="card shadow-sm h-100">

                    <div class="card-body">

                        <h5 class="card-title">
                            ${escapeHtml(channel.name)}
                        </h5>

                        <p class="text-muted mb-2">
                            Category:
                            ${escapeHtml(channel.category_name)}
                        </p>

                        <p>
                            Servers:
                            <strong>${channelServers.length}</strong>
                        </p>

                        <div class="d-flex flex-wrap gap-2 mb-3">

                            <button class="btn btn-sm btn-warning"
                                onclick="editChannel(${Number(channel.id)})">
                                Edit
                            </button>

                            <button class="btn btn-sm btn-danger"
                                onclick="deleteChannel(${Number(channel.id)})">
                                Delete
                            </button>

                            <button class="btn btn-sm btn-primary"
                                onclick="openServerModal(${Number(channel.id)})">
                                + Add Server
                            </button>

                        </div>

                        <hr>

                        <h6>Server List</h6>

                        ${
                            channelServers.length
                            ? channelServers.map(server => `
                                <div class="border rounded p-2 mb-2">

                                    <strong>
                                        ${escapeHtml(server.name)}
                                    </strong>

                                    <div class="small text-break">
                                        ${escapeHtml(server.url)}
                                    </div>

                                    <div class="mt-2">

                                        <button class="btn btn-sm btn-warning"
                                            onclick="editServer(${Number(server.id)})">
                                            Edit
                                        </button>

                                        <button class="btn btn-sm btn-danger"
                                            onclick="deleteServer(${Number(server.id)})">
                                            Delete
                                        </button>

                                    </div>

                                </div>
                            `).join('')
                            : '<p class="text-muted">No servers available.</p>'
                        }

                    </div>

                </div>

            </div>
        `;

    }).join('');
}


// Channel Add

function openChannelModal() {

    document.getElementById('channelForm').reset();

    document.getElementById('channelId').value = '';

    document.getElementById('channelModalTitle').innerText = 'Add Channel';

    channelModal.show();
}


// Channel Edit

function editChannel(id) {

    const channel = channels.find(item => Number(item.id) === Number(id));

    if (!channel) return;

    document.getElementById('channelId').value = channel.id;

    document.getElementById('channelName').value = channel.name;

    document.getElementById('categoryId').value = channel.category_id;

    document.getElementById('channelModalTitle').innerText = 'Edit Channel';

    channelModal.show();
}


// Channel Save

document.getElementById('channelForm').addEventListener('submit', async function(e) {

    e.preventDefault();

    const id = document.getElementById('channelId').value;

    const payload = {
        name: document.getElementById('channelName').value,
        category_id: Number(document.getElementById('categoryId').value)
    };

    try {

        const url = id
            ? `${channelConfig.baseUrl}/channels/${id}`
            : channelConfig.storeUrl;

        await request(url, id ? 'PUT' : 'POST', payload);

        channelModal.hide();

        alertMessage('Channel saved successfully.');

        loadChannels();

    } catch (error) {

        alertMessage(error.message, 'danger');
    }
});


// Channel Delete

async function deleteChannel(id) {

    if (!confirm('Are you sure you want to delete this channel?')) return;

    try {

        await request(
            `${channelConfig.baseUrl}/channels/${id}`,
            'DELETE'
        );

        alertMessage('Channel deleted successfully.');

        loadChannels();

    } catch (error) {

        alertMessage(error.message, 'danger');
    }
}


// Server Add

function openServerModal(channelId) {

    document.getElementById('serverForm').reset();

    document.getElementById('serverId').value = '';

    document.getElementById('serverChannelId').value = channelId;

    serverModal.show();
}


// Server Edit

function editServer(id) {

    const server = servers.find(item => Number(item.id) === Number(id));

    if (!server) return;

    document.getElementById('serverId').value = server.id;

    document.getElementById('serverChannelId').value = server.channel_id;

    document.getElementById('serverName').value = server.name;

    document.getElementById('serverUrl').value = server.url;

    serverModal.show();
}


// Server Save

document.getElementById('serverForm').addEventListener('submit', async function(e) {

    e.preventDefault();

    const id = document.getElementById('serverId').value;

    const channelId = document.getElementById('serverChannelId').value;

    const payload = {
        name: document.getElementById('serverName').value,
        url: document.getElementById('serverUrl').value
    };

    try {

        const url = id
            ? `${channelConfig.baseUrl}/servers/${id}`
            : `${channelConfig.baseUrl}/channels/${channelId}/servers`;

        await request(url, id ? 'PUT' : 'POST', payload);

        serverModal.hide();

        alertMessage('Server saved successfully.');

        loadChannels();

    } catch (error) {

        alertMessage(error.message, 'danger');
    }
});


// Server Delete

async function deleteServer(id) {

    if (!confirm('Are you sure you want to delete this server?')) return;

    try {

        await request(
            `${channelConfig.baseUrl}/servers/${id}`,
            'DELETE'
        );

        alertMessage('Server deleted successfully.');

        loadChannels();

    } catch (error) {

        alertMessage(error.message, 'danger');
    }
}


// Initial Load

document.addEventListener('DOMContentLoaded', loadChannels);
