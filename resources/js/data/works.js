// Turns the links in works.json into what the page needs.
// To change captions or add/remove videos, edit works.json — not this file.
import data from './works.json';

const driveId = (url) => url.match(/\/d\/([\w-]+)/)?.[1] ?? url.match(/[?&]id=([\w-]+)/)?.[1];

export const videos = data.videos
    .map((v) => ({ ...v, id: driveId(v.drive) }))
    .filter((v) => v.id)
    .map((v) => ({
        ...v,
        thumb: `https://drive.google.com/thumbnail?id=${v.id}&sz=w1280`,
        embed: `https://drive.google.com/file/d/${v.id}/preview`,
        url: `https://drive.google.com/file/d/${v.id}/view`,
    }));

export const reels = data.reels
    .map((url) => {
        let m = url.match(/tiktok\.com\/@([^/]+)\/video\/(\d+)/);
        if (m) {
            return {
                type: 'tiktok',
                id: m[2],
                author: '@' + m[1],
                url: `https://www.tiktok.com/@${m[1]}/video/${m[2]}`,
                embed: `https://www.tiktok.com/player/v1/${m[2]}?description=0&music_info=0&rel=0&closed_caption=0`,
            };
        }
        m = url.match(/instagram\.com\/(?:reel|p)\/([\w-]+)/);
        if (m) {
            return {
                type: 'instagram',
                id: m[1],
                url: `https://www.instagram.com/reel/${m[1]}/`,
                embed: `https://www.instagram.com/reel/${m[1]}/embed`,
            };
        }
        return null;
    })
    .filter(Boolean);
