    </main>

    <footer class="text-center text-secondary py-4 mt-5 border-top">
        <p class="mb-0">© 2026 ITUniversity · Gestion du matériel</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const bouton = document.getElementById("theme-toggle");
        const icone = bouton.querySelector("i");

        bouton.addEventListener("click", function() {
            const theme = document.documentElement.getAttribute("data-bs-theme");

            if (theme === "light") {
                document.documentElement.setAttribute("data-bs-theme", "dark");
                icone.classList.remove("bi-sun");
                icone.classList.add("bi-moon");
            } else {
                document.documentElement.setAttribute("data-bs-theme", "light");
                icone.classList.remove("bi-moon");
                icone.classList.add("bi-sun");
            }
        });
    </script>
</body>
</html>