
'use strict';

const urlInput = document.getElementById('url');
const videoBtn = document.getElementById('videoBtn');
const audioBtn = document.getElementById('audioBtn');
const pasteBtn = document.getElementById('pasteBtn');

const loading = document.getElementById('loading');
const result = document.getElementById('result');
const error = document.getElementById('error');

function showError(message) {
    error.textContent = message;
    error.classList.remove('hidden');
    result.classList.add('hidden');
}

function hideError() {
    error.textContent = '';
    error.classList.add('hidden');
}

function validTikTokUrl(value) {
    try {
        const url = new URL(value);

        return [
            'tiktok.com',
            'www.tiktok.com',
            'm.tiktok.com',
            'vm.tiktok.com',
            'vt.tiktok.com'
        ].includes(url.hostname.toLowerCase());
    } catch {
        return false;
    }
}

async function readJson(response) {
    const text = await response.text();

    try {
        return JSON.parse(text);
    } catch {
        throw new Error(
            'Respons server bukan JSON. HTTP ' +
            response.status + ': ' + text.substring(0, 500)
        );
    }
}

async function download(type) {
    const url = urlInput.value.trim();

    hideError();
    result.classList.add('hidden');

    if (!url) {
        showError('Silakan masukkan link TikTok.');
        return;
    }

    if (!validTikTokUrl(url)) {
        showError('Link TikTok tidak valid.');
        return;
    }

    loading.classList.remove('hidden');
    videoBtn.disabled = true;
    audioBtn.disabled = true;

    try {
        const response = await fetch('api/proxy.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                action: 'download',
                url: url,
                type: type
            })
        });

        const data = await readJson(response);

        if (!response.ok || !data.success) {
            throw new Error(
                data.message || 'Gagal memproses download.'
            );
        }

        const item = data.data || data;

        if (!item.filename) {
            throw new Error('Nama file tidak ditemukan dari API.');
        }

        result.replaceChildren();

        const heading = document.createElement('h3');
        heading.textContent = 'Download berhasil diproses';

        const title = document.createElement('p');
        title.textContent = 'Judul: ' + (item.title || '-');

        const filename = document.createElement('p');
        filename.textContent = 'File: ' + item.filename;

        const size = document.createElement('p');
        const fileSize = Number(item.size || 0);

        size.textContent = 'Ukuran: ' +
            (fileSize > 0
                ? (fileSize / 1024 / 1024).toFixed(2) + ' MB'
                : 'Tidak diketahui');

        const link = document.createElement('a');
        link.href = '#';
        link.textContent = type === 'audio'
            ? 'Download MP3'
            : 'Download MP4';

        link.addEventListener('click', function(event) {
            event.preventDefault();
            downloadFile(item.filename);
        });

        result.append(heading, title, filename, size, link);
        result.classList.remove('hidden');

    } catch (e) {
        console.error('Download error:', e);
        showError(e.message);

    } finally {
        loading.classList.add('hidden');
        videoBtn.disabled = false;
        audioBtn.disabled = false;
    }
}

async function downloadFile(filename) {
    hideError();

    try {
        if (!filename) {
            throw new Error('Nama file tidak valid.');
        }

        const response = await fetch('api/proxy.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': '*/*'
            },
            body: JSON.stringify({
                action: 'file',
                filename: filename
            })
        });

        if (!response.ok) {
            const errorText = await response.text();
            let message = errorText;

            try {
                const errorData = JSON.parse(errorText);
                message = errorData.message || errorText;
            } catch {
                // Respons bukan JSON.
            }

            throw new Error(
                'HTTP ' + response.status + ': ' +
                message.substring(0, 1000)
            );
        }

        const contentType =
            response.headers.get('content-type') || '';

        if (contentType.includes('application/json')) {
            const errorData = await response.json();

            throw new Error(
                errorData.message || 'Server tidak mengirim file.'
            );
        }

        const blob = await response.blob();

        if (blob.size === 0) {
            throw new Error('File yang diterima kosong.');
        }

        const objectUrl = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = objectUrl;
        link.download = filename;

        document.body.appendChild(link);
        link.click();
        link.remove();

        setTimeout(function() {
            URL.revokeObjectURL(objectUrl);
        }, 5000);

    } catch (e) {
        console.error('File download error:', e);
        showError(e.message);
    }
}

videoBtn.addEventListener('click', function() {
    download('video');
});

audioBtn.addEventListener('click', function() {
    download('audio');
});

pasteBtn.addEventListener('click', async function() {
    hideError();

    try {
        urlInput.value = (await navigator.clipboard.readText()).trim();
    } catch {
        showError(
            'Tidak dapat membaca clipboard. Tempel link secara manual.'
        );
    }
});
