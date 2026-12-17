/* Navigation */

const navItems = document.querySelectorAll(".nav-item");
const tabs = document.querySelectorAll(".studio-tab");
navItems.forEach((item) => {
    item.addEventListener("click", () => {
        navItems.forEach((nav) => {
            nav.classList.remove("active");
        });
        tabs.forEach((tab) => {
            tab.classList.remove("active");
        });
        item.classList.add("active");
        const tabid = item.dataset.tab;
        const selectedtab = document.getElementById(tabid);
        selectedtab.classList.add("active");
    });
});