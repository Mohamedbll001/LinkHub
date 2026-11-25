/* keys */
const KEYS = {
    users: "linkhub_users",
    session: "linkhub_session",
    links: "linkhub_links",
    products: "linkhub_products",
    posts: "linkhub_posts",
    orders: "linkhub_orders",
};

/* reqd w save */

function reqddata(key, fallback) 
{
    try {
        const raw = localStorage.getItem(key)
        return raw ? JSON.parse(raw) : fallback;
    } catch (error) {
        console.error("broo read error: ", error);
        return fallback;
    }
}

function writedata(key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
        return false
    } catch {
        console.error("broo wirte error: ", error);
        showToast("Storage is full! Use smaller images or delete some items.", "error");
        return false;
    }
}

/* id */

function generateid() {
    return Date.now().toString(36) + Math.random().toString(36).slice(2, 7);
}