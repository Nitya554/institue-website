// Sidebar Active Menu
const menuItems = document.querySelectorAll(".sidebar ul li");

menuItems.forEach(item => {
    item.addEventListener("click", function () {
        menuItems.forEach(i => i.classList.remove("active"));
        this.classList.add("active");
    });
});

// Welcome Message
window.addEventListener("load", () => {
    setTimeout(() => {
        alert("🎓 Welcome to Brainwave Student Dashboard!");
    }, 500);
});

// Card Hover Animation
const cards = document.querySelectorAll(".card");

cards.forEach(card => {
    card.addEventListener("mouseenter", () => {
        card.style.transform = "translateY(-8px) scale(1.03)";
    });

    card.addEventListener("mouseleave", () => {
        card.style.transform = "translateY(0) scale(1)";
    });
});

// Notification Icon
const bell = document.querySelector(".fa-bell");

if (bell) {
    bell.addEventListener("click", () => {
        alert("📢 No new notifications.");
    });
}

// Search Box
const searchBox = document.querySelector(".search input");

if (searchBox) {
    searchBox.addEventListener("keyup", function () {
        console.log("Searching for:", this.value);
    });
}

// Progress Animation
const progressBars = document.querySelectorAll("progress");

progressBars.forEach(bar => {
    let value = bar.value;
    bar.value = 0;

    let i = 0;

    let interval = setInterval(() => {
        if (i >= value) {
            clearInterval(interval);
        } else {
            i++;
            bar.value = i;
        }
    }, 15);
});