const PROVIDER_LABELS = {
    youtube: 'YouTube',
    vimeo: 'Vimeo',
    instagram: 'Instagram',
    facebook: 'Facebook',
    tiktok: 'TikTok',
    dailymotion: 'Dailymotion',
    file: 'File video',
    link: 'Tautan video',
};

/**
 * Deteksi penyedia video dari sebuah URL agar form admin bisa menampilkan pratinjau.
 * Logika ini mengikuti App\Models\Video::parseVideoSource pada sisi server.
 */
export function resolveVideoSource(rawUrl) {
    const url = (rawUrl || '').trim();
    const source = {
        provider: null,
        provider_label: null,
        id: null,
        embed_url: null,
        watch_url: url || null,
        playback_url: null,
    };

    if (!url) {
        return source;
    }

    const youtube = (id) => ({
        provider: 'youtube',
        provider_label: PROVIDER_LABELS.youtube,
        id,
        embed_url: `https://www.youtube.com/embed/${id}?autoplay=1&rel=0`,
        watch_url: `https://www.youtube.com/watch?v=${id}`,
        playback_url: null,
    });

    if (/^[A-Za-z0-9_-]{11}$/.test(url)) {
        return youtube(url);
    }

    let match = url.match(/(?:youtu\.be\/|youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/|v\/))([A-Za-z0-9_-]{11})/i);
    if (match) {
        return youtube(match[1]);
    }

    match = url.match(/vimeo\.com\/(?:[^/?#]+\/)*(\d+)/i);
    if (match) {
        return {
            provider: 'vimeo',
            provider_label: PROVIDER_LABELS.vimeo,
            id: match[1],
            embed_url: `https://player.vimeo.com/video/${match[1]}?autoplay=1`,
            watch_url: `https://vimeo.com/${match[1]}`,
            playback_url: null,
        };
    }

    match = url.match(/instagram\.com\/(p|reel|reels|tv)\/([A-Za-z0-9_-]+)/i);
    if (match) {
        const type = match[1].toLowerCase() === 'reels' ? 'reel' : match[1].toLowerCase();
        const code = match[2];

        return {
            provider: 'instagram',
            provider_label: PROVIDER_LABELS.instagram,
            id: code,
            embed_url: `https://www.instagram.com/${type}/${code}/embed`,
            watch_url: `https://www.instagram.com/${type}/${code}/`,
            playback_url: null,
        };
    }

    if (/fb\.watch\//i.test(url) || /facebook\.com\/(?:watch|reel|share|.*?\/videos?\/)/i.test(url)) {
        return {
            provider: 'facebook',
            provider_label: PROVIDER_LABELS.facebook,
            id: null,
            embed_url: `https://www.facebook.com/plugins/video.php?href=${encodeURIComponent(url)}&show_text=false&autoplay=1`,
            watch_url: url,
            playback_url: null,
        };
    }

    match = url.match(/tiktok\.com\/(?:@[^/]+\/video|embed\/v2)\/(\d+)/i);
    if (match) {
        return {
            provider: 'tiktok',
            provider_label: PROVIDER_LABELS.tiktok,
            id: match[1],
            embed_url: `https://www.tiktok.com/embed/v2/${match[1]}`,
            watch_url: url,
            playback_url: null,
        };
    }

    if (/tiktok\.com|vt\.tiktok\.com|vm\.tiktok\.com/i.test(url)) {
        return { ...source, provider: 'tiktok', provider_label: PROVIDER_LABELS.tiktok };
    }

    match = url.match(/dailymotion\.com\/video\/([A-Za-z0-9]+)/i) || url.match(/dai\.ly\/([A-Za-z0-9]+)/i);
    if (match) {
        return {
            provider: 'dailymotion',
            provider_label: PROVIDER_LABELS.dailymotion,
            id: match[1],
            embed_url: `https://www.dailymotion.com/embed/video/${match[1]}?autoplay=1`,
            watch_url: `https://www.dailymotion.com/video/${match[1]}`,
            playback_url: null,
        };
    }

    if (/\.(mp4|webm|ogg|ogv|m4v|mov)(?:\?.*)?$/i.test(url)) {
        return { ...source, provider: 'file', provider_label: PROVIDER_LABELS.file, playback_url: url };
    }

    return { ...source, provider: 'link', provider_label: PROVIDER_LABELS.link };
}
