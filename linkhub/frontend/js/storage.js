/* keys */
const KEYS = {
    users: "linkhub_users",
    session: "linkhub_session",
    links: "linkhub_links",
    products: "linkhub_products",
    posts: "linkhub_posts",
    orders: "linkhub_orders",
    theme: "linkhub_theme",
};

/* read w save */

function readdata(key, fallback) 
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
        return false;
    }
}

/* id */

function generateid() {
    return Date.now().toString(36) + Math.random().toString(36).slice(2, 7);
}

function getAll(key) {
    return readdata(key, []);
}

function addItem(key, item){
    const items = getAll(key);
    item.id = generateid();
    items.push(item);
    return writedata(key, items);
}

/* update */

function updateItem(key, id, changes) {
    const items = getAll(key);
    const updateItem = items.map((item) =>{
        if (item.id === id) {
            return { ...items, ...changes};
        }
        return item;
    });
    return writedata(key, updateItem);
}

/* delete hna ankmlo CRUD*/

function deleteItem(key, id) {
    const items = getAll(key);
    const filtereditems = items.filter((item) =>{
        return item.id !== id;
    });
    return writedata(key, filtereditems);
}
