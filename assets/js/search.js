const search = document.getElementById("search");
const results = document.getElementById("results");
const autocomplete = document.getElementById("autocomplete");

search.addEventListener("input", () => {
    const q = search.value.trim();

    if (q.length === 0) {
        autocomplete.innerHTML = "";
        fetch("search.php")
            .then(res => res.text())
            .then(data => results.innerHTML = data);
        return;
    }

    fetch("autocomplete.php?q=" + encodeURIComponent(q))
        .then(res => res.text())
        .then(html => autocomplete.innerHTML = html);

    fetch("search.php?q=" + encodeURIComponent(q))
        .then(res => res.text())
        .then(data => results.innerHTML = data);
});

autocomplete.addEventListener("click", e => {
    if (e.target.classList.contains("suggestion")) {
        search.value = e.target.innerText;
        autocomplete.innerHTML = "";

        fetch("search.php?q=" + encodeURIComponent(search.value))
            .then(res => res.text())
            .then(data => results.innerHTML = data);
    }
});
