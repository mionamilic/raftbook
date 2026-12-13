
const app = document.getElementById("app");

// Osnovna adresa REST API-ja
const API_URL = "http://127.0.0.1:8000/api";

// Dostupne stranice
const pages = [
    "home",
    "tours",
    "tour-details",
    "weather",
    "login",
    "register",
    "dashboard",
    "bookings",
    "profile",
    "admin"
];

// Stranice koje zahtijevaju prijavu
const protectedPages = [
    "dashboard",
    "bookings",
    "profile"
];

// Pamtimo izabranu turu
let selectedTour = Number(sessionStorage.getItem("selectedTour")) || 1;
let navigationVersion = 0;

// Postojece CSS klase za slike
const tourImages = {
    1: "rafting-image",
    2: "hiking-image",
    3: "canyoning-image"
};

// Preuzimamo JWT token
function getToken() {
    return sessionStorage.getItem("token");
}

// Preuzimamo prijavljenog korisnika
function getCurrentUser() {
    try {
        return JSON.parse(sessionStorage.getItem("user"));
    } catch {
        return null;
    }
}

// Cuvamo podatke za autentifikaciju
function saveAuth(token, user) {
    sessionStorage.setItem("token", token);
    sessionStorage.setItem("user", JSON.stringify(user));
}

// Brisemo podatke za autentifikaciju
function clearAuth() {
    sessionStorage.removeItem("token");
    sessionStorage.removeItem("user");
}

// Odjava
function logout() {
    clearAuth();
    updateNavbar();
    window.location.hash = "login";
}

// Provjeravamo postoji li token
function isLoggedIn() {
    return Boolean(getToken());
}

// Provjeravamo ulogu administratora
function isAdmin() {
    const user = getCurrentUser();

    return user && user.role === "admin";
}

// Zajednicka funkcija za REST API zahtjeve
async function apiRequest(endpoint, options = {}) {

    const headers = {
        "Content-Type": "application/json",
        ...options.headers
    };

    const token = getToken();

    // Saljemo JWT token uz zahtjev
    if (token) {
        headers.Authorization = `Bearer ${token}`;
    }

    let response;
    try {
        response = await fetch(
        `${API_URL}${endpoint}`,
        {
            ...options,
            headers: headers
        }
    );

    } catch {
        throw new Error("Cannot connect to the server.");
    }

    const result = await response.json().catch(() => null);

    // Neispravan ili istekao JWT token
    if (
        response.status === 401 &&
        endpoint !== "/login" &&
        endpoint !== "/register"
    ) {
        clearAuth();
        updateNavbar();
        window.location.hash = "login";

        throw new Error(
            "Your session has expired. Please log in."
        );
    }

    // Korisnik nema dozvolu
    if (response.status === 403) {
        throw new Error("Access denied.");
    }

    if (!response.ok) {
        throw new Error(
            result?.error || "Request failed."
        );
    }

    if (result === null) {
        throw new Error("Invalid server response.");
    }
    return result;
}

// Prilagodjavamo navigaciju statusu prijave
function updateNavbar() {
    const navbar = document.querySelector(".nav-links");

    if (!navbar) return;

    navbar.innerHTML = `
        <a href="#home">Home</a>
        <a href="#tours">Tours</a>
        <a href="#weather">Weather</a>
    `;

    if (isLoggedIn()) {

        const dashboardLink = document.createElement("a");
        dashboardLink.href = "#dashboard";

        dashboardLink.textContent = isAdmin()
            ? "Admin Dashboard"
            : "Dashboard";

        const bookingsLink = document.createElement("a");
        bookingsLink.href = "#bookings";

        bookingsLink.textContent = isAdmin()
            ? "All Bookings"
            : "My Bookings";

        const profileLink = document.createElement("a");
        profileLink.href = "#profile";
        profileLink.textContent = "Profile";

        const logoutLink = document.createElement("a");
        logoutLink.href = "#login";
        logoutLink.className = "register-link";
        logoutLink.textContent = "Logout";

        logoutLink.addEventListener("click", (event) => {
            event.preventDefault();
            logout();
        });

        navbar.append(
            dashboardLink,
            bookingsLink,
            profileLink,
            logoutLink
        );
                if (isAdmin()) {
            const adminLink = document.createElement("a");
            adminLink.href = "#admin";
            adminLink.textContent = "Admin Panel";

            navbar.insertBefore(adminLink, logoutLink);
        }

    } else {

        const loginLink = document.createElement("a");
        loginLink.href = "#login";
        loginLink.textContent = "Login";

        const registerLink = document.createElement("a");
        registerLink.href = "#register";
        registerLink.className = "register-link";
        registerLink.textContent = "Register";

        navbar.append(loginLink, registerLink);
    }
}

// Ucitavamo stranicu bez osvjezavanja aplikacije
async function navigate() {
    const version = ++navigationVersion;

    let pageId =
        window.location.hash.substring(1) || "home";

    if (!pages.includes(pageId)) {
        pageId = "home";
    }

    // Stitimo stranice koje zahtijevaju prijavu
    if (
        protectedPages.includes(pageId) &&
        !isLoggedIn()
    ) {
        window.location.hash = "login";
        return;
    }

    try {

        // Provjeravamo token prije ucitavanja zasticene stranice
        if (protectedPages.includes(pageId)) {
            const user = await apiRequest("/me");
            if (version !== navigationVersion) return;
            saveAuth(getToken(), user);
            updateNavbar();
        }
                // Admin stranica je dostupna samo administratoru.
        if (pageId === "admin" && !isAdmin()) {
            alert("Access denied.");
            window.location.hash = "dashboard";
            return;
        }
        const response = await fetch(
            `views/${pageId}.html`
        );

        if (!response.ok) {
            throw new Error("Could not load the page.");
        }

        const html = await response.text();

        if (version !== navigationVersion) return;
        app.innerHTML = html;

        await initializePage(pageId);

        if (version === navigationVersion) window.scrollTo(0, 0);

    } catch (error) {
        if (version !== navigationVersion) return;
        console.error(error);

        if (protectedPages.includes(pageId) && !isLoggedIn()) {
            return;
        }

        app.innerHTML = "<p>Unable to load this page.</p>";
    }
}

// Prikazujemo detalje izabrane ture
async function showTourDetails(tourId) {

    try {
        const tour = await apiRequest(`/tours/${tourId}`);

        const title = document.getElementById("detail-title");

        if (!title) return;

        title.textContent = tour.title;

        document.getElementById("detail-description")
            .textContent = tour.description;

        document.getElementById("detail-duration")
            .textContent = tour.duration;

        document.getElementById("detail-price")
            .textContent = `${tour.price} BAM`;

        document.getElementById("detail-location")
            .textContent = tour.location;

        const image = document.getElementById("detail-image");

        image.classList.remove(
            "rafting-image",
            "hiking-image",
            "canyoning-image"
        );

        const imageClass = tourImages[tour.category_id];

        if (imageClass) {
            image.classList.add(imageClass);
        }

    } catch (error) {
        console.error("Tour details error:", error);
        alert(error.message);
    }
}

// Povezujemo funkcije nakon ucitavanja stranice
async function initializePage(pageId) {
        if (pageId === "admin") {
        initializeAdmin();
    }
    // Stranica sa turama
    if (pageId === "tours") {
        await loadTourCards();
    }

    // Detalji ture
    if (pageId === "tour-details") {

        await showTourDetails(selectedTour);

        const bookButton = document.getElementById("book-button");

        if (bookButton) {

            bookButton.addEventListener("click", () => {

                if (!isLoggedIn()) {
                    alert("Please log in to book this adventure.");
                    window.location.hash = "login";
                    return;
                }

                createBooking(selectedTour);
            });
        }
    }

    // Stranica za prijavu
    if (pageId === "login") {

        const loginForm = document.getElementById("login-form");

        loginForm.addEventListener("submit", async (event) => {

            event.preventDefault();

            const email = document
                .getElementById("login-email")
                .value.trim();

            const password = document
                .getElementById("login-password")
                .value;

            try {

                const result = await apiRequest("/login", {
                    method: "POST",
                    body: JSON.stringify({
                        email: email,
                        password: password
                    })
                });

                // Cuvamo JWT token i podatke korisnika
                saveAuth(result.token, result.user);

                updateNavbar();

                alert(
                    "Welcome, " + result.user.full_name + "!"
                );

                window.location.hash = "dashboard";

            } catch (error) {
                console.error("Login error:", error);
                alert(error.message);
            }
        });
    }

    // Stranica za registraciju
    if (pageId === "register") {

        const registerForm = document
            .getElementById("register-form");

        registerForm.addEventListener("submit", async (event) => {

            event.preventDefault();

            const fullName = document
                .getElementById("register-name")
                .value.trim();

            const email = document
                .getElementById("register-email")
                .value.trim();

            const password = document
                .getElementById("register-password")
                .value;

            try {

                const result = await apiRequest("/register", {
                    method: "POST",
                    body: JSON.stringify({
                        full_name: fullName,
                        email: email,
                        password: password
                    })
                });

                alert(
                    result.message || "Registration successful!"
                );

                window.location.hash = "login";

            } catch (error) {
                console.error("Registration error:", error);
                alert(error.message);
            }
        });
    }

    // Kontrolna tabla
    if (pageId === "dashboard") {
        loadDashboard();
    }

    // Stranica sa rezervacijama
    if (pageId === "bookings") {
        await loadBookings();
    }

    // Stranica profila
    if (pageId === "profile") {
        await loadProfile();
    }

    // Stranica vremenske prognoze
    if (pageId === "weather") {
        await loadWeather();
    }
}

// Ucitavamo ture iz baze preko API-ja
async function loadTourCards() {

    const container = document.getElementById("tour-container");

    if (!container) return;

    try {

        const tourList = await apiRequest("/tours");

        if (!Array.isArray(tourList)) {
            throw new Error("Invalid tours data.");
        }

        container.innerHTML = "";


        tourList.forEach((tour) => {


            const card = document.createElement("div");
            card.className = "tour-card";

            const image = document.createElement("div");

            image.className =
                "tour-image " +
                (tourImages[tour.category_id] || "");

            const info = document.createElement("div");
            info.className = "tour-info";

            const title = document.createElement("h3");
            title.textContent = tour.title;

            const description = document.createElement("p");
            description.textContent = tour.description;

            const duration = document.createElement("p");
            const durationLabel = document.createElement("strong");

            durationLabel.textContent = "Duration: ";
            duration.append(durationLabel, tour.duration);

            const price = document.createElement("p");
            const priceLabel = document.createElement("strong");

            priceLabel.textContent = "Price: ";
            price.append(priceLabel, `${tour.price} BAM`);

            const button = document.createElement("a");

            button.href = "#tour-details";
            button.className = "tour-button";
            button.textContent = "View details";

            button.addEventListener("click", () => {
                selectedTour = tour.tour_id;
                sessionStorage.setItem("selectedTour", selectedTour);
            });

            info.append(
                title,
                description,
                duration,
                price,
                button
            );

            card.append(image, info);
            container.appendChild(card);
        });

    } catch (error) {
        console.error("Error loading tours:", error);
        container.textContent = "Unable to load adventures.";
    }
}

// Kreiranje rezervacije prijavljenog korisnika
function isValidBookingDate(value) {
    if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) return false;
    const date = new Date(value + "T00:00:00Z");
    return !Number.isNaN(date.getTime()) &&
        date.toISOString().slice(0, 10) === value;
}

async function createBooking(tourId) {

    const bookingDate = prompt(
        "Enter booking date (YYYY-MM-DD):"
    );

    if (!bookingDate) return;

    const participants = prompt(
        "Enter number of participants:",
        "1"
    );

    if (participants === null) return;

    if (
        !isValidBookingDate(bookingDate) ||
        !Number.isInteger(Number(participants)) ||
        Number(participants) < 1
    ) {
        alert("Please enter valid booking information.");
        return;
    }

    try {

        await apiRequest("/bookings", {
            method: "POST",
            body: JSON.stringify({
                tour_id: tourId,
                booking_date: bookingDate,
                participants: Number(participants)
            })
        });

        alert("Booking created successfully!");

        window.location.hash = "bookings";

    } catch (error) {
        alert(error.message);
    }
}

// Prikaz kontrolne table prema ulozi korisnika
function loadDashboard() {

    const user = getCurrentUser();

    if (!user) return;

    const container = document.getElementById("dashboard-content");

    if (!container) return;

    container.innerHTML = "";

    const title = document.createElement("h2");
    title.textContent = `Welcome, ${user.full_name}!`;

    const role = document.createElement("p");

    role.textContent = isAdmin()
        ? "Administrator Dashboard"
        : "Customer Dashboard";

    container.append(title, role);

    // Administrator ima pristup svim rezervacijama.
    const bookingsTitle = document.getElementById(
        "dashboard-bookings-title"
    );

    if (bookingsTitle) {
        bookingsTitle.textContent = isAdmin()
            ? "Manage All Bookings"
            : "My Bookings";
    }
}

// Ucitavamo rezervacije
async function loadBookings() {

    const container = document.getElementById("bookings-container");

    if (!container) return;

    try {

        const bookings = await apiRequest("/bookings");
        if (!Array.isArray(bookings)) throw new Error("Invalid bookings data.");

        container.innerHTML = "";

        if (bookings.length === 0) {
            container.textContent = "No bookings found.";
            return;
        }

        bookings.forEach((booking) => {

            const card = document.createElement("div");
            card.className = "tour-card";

            const info = document.createElement("div");
            info.className = "tour-info";

            const title = document.createElement("h3");
            title.textContent = `Booking #${booking.booking_id}`;

            const date = document.createElement("p");
            date.textContent = `Date: ${booking.booking_date}`;

            const participants = document.createElement("p");

            participants.textContent =
                `Participants: ${booking.participants}`;

            const status = document.createElement("p");
            status.textContent = `Status: ${booking.status}`;

            info.append(title, date, participants, status);

            if (isAdmin()) {

                const userId = document.createElement("p");

                userId.textContent =
                    `Customer ID: ${booking.user_id}`;

                info.appendChild(userId);

                const confirmButton = document.createElement("button");

                confirmButton.className = "tour-button";
                confirmButton.textContent = "Confirm";

                confirmButton.addEventListener("click", () => {
                    updateBookingStatus(
                        booking.booking_id,
                        "confirmed"
                    );
                });

                const cancelButton = document.createElement("button");

                cancelButton.className = "tour-button";
                cancelButton.textContent = "Cancel";

                cancelButton.addEventListener("click", () => {
                    updateBookingStatus(
                        booking.booking_id,
                        "cancelled"
                    );
                });

                info.append(confirmButton, cancelButton);
            }

            card.appendChild(info);
            container.appendChild(card);
        });

    } catch (error) {
        container.textContent = error.message;
    }
}

// Administrator mijenja status rezervacije
async function updateBookingStatus(bookingId, status) {

    try {

        await apiRequest(`/bookings/${bookingId}`, {
            method: "PATCH",
            body: JSON.stringify({
                status: status
            })
        });

        alert("Booking updated successfully.");

        await loadBookings();

    } catch (error) {
        alert(error.message);
    }
}

// Prikaz profila prijavljenog korisnika
async function loadProfile() {

    const container = document.getElementById("profile-content");

    if (!container) return;

    try {

        const user = getCurrentUser();
        if (!user) return;

        container.innerHTML = "";

        const name = document.createElement("p");
        name.textContent = `Full name: ${user.full_name}`;

        const email = document.createElement("p");
        email.textContent = `Email: ${user.email}`;

        const role = document.createElement("p");
        role.textContent = `Role: ${user.role}`;

        container.append(name, email, role);

    } catch (error) {
        container.textContent = error.message;
    }
}

// Ucitavamo vremenske podatke preko backenda
async function loadWeather() {

    const container = document.getElementById("weather-container");

    if (!container) return;

    try {

        const weather = await apiRequest("/weather");

        container.innerHTML = "";

        const fields = [
            `Location: ${weather.location}`,
            `Temperature: ${weather.temperature} °C`,
            `Humidity: ${weather.humidity}%`,
            `Precipitation: ${weather.precipitation} mm`,
            `Wind speed: ${weather.wind_speed} km/h`
        ];

        fields.forEach((field) => {

            const paragraph = document.createElement("p");
            paragraph.textContent = field;

            container.appendChild(paragraph);
        });

    } catch (error) {
        container.textContent = error.message;
    }
}
// Polja za dodavanje i izmjenu svakog entiteta.
const adminEntities = {
    tours: {
        id: "tour_id",
        create: ["category_id", "title", "description",
                 "price", "duration", "location"],
        edit: ["category_id", "title", "description",
               "price", "duration", "location"]
    },
    categories: {
        id: "category_id",
        create: ["name", "description"],
        edit: ["name", "description"]
    },
    users: {
        id: "user_id",
        create: ["full_name", "email", "password"],
        edit: ["full_name", "email"]
    },
    bookings: {
        id: "booking_id",
        create: ["tour_id", "booking_date", "participants"],
        edit: ["booking_date", "participants", "status"]
    },
    reviews: {
        id: "review_id",
        create: ["tour_id", "rating", "comment"],
        edit: ["rating", "comment"]
    }
};

// Pokrecemo administratorski panel.
function initializeAdmin() {
    if (!isAdmin()) return;

    const select = document.getElementById("admin-entity");
    const addButton = document.getElementById("admin-add");

    select.onchange = () => {
        document.getElementById("admin-form").innerHTML = "";
        loadAdminData();
    };

    addButton.onclick = () => showAdminForm();

    loadAdminData();
}

// Preuzimamo podatke iz baze preko API-ja.
async function loadAdminData() {
    const entity = document.getElementById("admin-entity").value;
    const container = document.getElementById("admin-container");

    container.textContent = "Loading...";

    try {
        const items = await apiRequest(`/${entity}`);

        if (document.getElementById("admin-entity")?.value !== entity) {
            return;
        }

        container.innerHTML = "";

        if (items.length === 0) {
            container.textContent = "No records found.";
            return;
        }

        items.forEach(item => {
            const card = document.createElement("div");
            card.className = "dashboard-card";

            // Prikazujemo podatke zapisa.
            Object.entries(item).forEach(([key, value]) => {
                if (key === "password_hash") return;

                const p = document.createElement("p");
                p.textContent = `${key}: ${value ?? ""}`;
                card.appendChild(p);
            });

            const edit = document.createElement("button");
            edit.textContent = "Edit";
            edit.onclick = () => showAdminForm(item);

            const remove = document.createElement("button");
            remove.textContent = "Delete";
            remove.onclick = () => deleteAdminItem(
                entity,
                item[adminEntities[entity].id]
            );

            card.append(edit, remove);
            container.appendChild(card);
        });

    } catch (error) {
        container.textContent = error.message;
    }
}

// Prikazujemo formu za dodavanje ili izmjenu.
function showAdminForm(item = null) {
    const entity = document.getElementById("admin-entity").value;
    const config = adminEntities[entity];
    const container = document.getElementById("admin-form");

    container.innerHTML = "";

    const form = document.createElement("form");
    const fields = item ? config.edit : config.create;

    fields.forEach(field => {
        const label = document.createElement("label");
        label.textContent = field.replaceAll("_", " ");
        label.htmlFor = `admin-${field}`;

        const input = document.createElement("input");

        input.id = `admin-${field}`;
        input.name = field;
        input.value = item?.[field] ?? "";

        if (field === "password") {
            input.type = "password";
            input.minLength = 8;
        } else if (field === "email") {
            input.type = "email";
        } else if (field === "booking_date") {
            input.type = "date";
        } else if (
            ["category_id", "tour_id", "price",
             "participants", "rating"].includes(field)
        ) {
            input.type = "number";
            input.min = field === "price" ? 0 : 1;
            input.step = field === "price" ? "0.01" : "1";

            if (field === "rating") input.max = 5;
        }

        input.required = !["description", "comment",
            "duration", "location"].includes(field);

        form.append(label, input);
    });

    const save = document.createElement("button");
    save.type = "submit";
    save.textContent = "Save";

    const cancel = document.createElement("button");
    cancel.type = "button";
    cancel.textContent = "Cancel";
    cancel.onclick = () => container.innerHTML = "";

    form.append(save, cancel);
    container.appendChild(form);

    // Saljemo podatke backendu.
    form.onsubmit = async event => {
        event.preventDefault();

        const data = Object.fromEntries(new FormData(form));

        // Brojcana polja pretvaramo u brojeve.
        ["category_id", "tour_id", "price",
         "participants", "rating"].forEach(field => {
            if (field in data) {
                data[field] = Number(data[field]);
            }
        });

        const endpoint = item
            ? `/${entity}/${item[config.id]}`
            : `/${entity}`;

        try {
            await apiRequest(endpoint, {
                method: item ? "PATCH" : "POST",
                body: JSON.stringify(data)
            });

            alert("Saved successfully.");
            container.innerHTML = "";
            await loadAdminData();

        } catch (error) {
            alert(error.message);
        }
    };
}

// Brisemo zapis nakon potvrde administratora.
async function deleteAdminItem(entity, id) {
    if (!confirm("Delete this record?")) return;

    try {
        await apiRequest(`/${entity}/${id}`, {
            method: "DELETE"
        });

        alert("Deleted successfully.");
        await loadAdminData();

    } catch (error) {
        alert(error.message);
    }
}
// Pratimo promjene hash putanje
window.addEventListener("hashchange", navigate);

// Pokrecemo aplikaciju
updateNavbar();
navigate();
