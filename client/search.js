const search = document.getElementById("client-search");
const results = document.getElementById("client-results");
const autocomplete = document.getElementById("client-autocomplete");

search.addEventListener("input", () => {
    const q = search.value.trim();

    if (q.length === 0) {
        autocomplete.innerHTML = "";
        fetch("search.php")
            .then(res => res.text())
            .then(html => results.innerHTML = html);
        return;
    }

    fetch("../public/autocomplete.php?q=" + encodeURIComponent(q))
        .then(res => res.text())
        .then(html => autocomplete.innerHTML = html);

    fetch("search.php?q=" + encodeURIComponent(q))
        .then(res => res.text())
        .then(html => results.innerHTML = html);
});

autocomplete.addEventListener("click", e => {
    if (e.target.classList.contains("suggestion")) {
        search.value = e.target.innerText;
        autocomplete.innerHTML = "";

        fetch("search.php?q=" + encodeURIComponent(search.value))
            .then(res => res.text())
            .then(html => results.innerHTML = html);
    }
});
