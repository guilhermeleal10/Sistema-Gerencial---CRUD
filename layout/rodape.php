            </main>
        </div>
    </div>

    <script>
        document.querySelectorAll("[data-table-search]").forEach(function(input) {
            input.addEventListener("input", function() {
                var table = document.querySelector(input.dataset.tableSearch);
                var counter = input.dataset.counter ? document.querySelector(input.dataset.counter) : null;

                if (!table) {
                    return;
                }

                var rows = table.querySelectorAll("tbody tr");
                var term = input.value.toLowerCase();
                var total = 0;

                rows.forEach(function(row) {
                    var show = row.innerText.toLowerCase().includes(term);
                    row.style.display = show ? "" : "none";

                    if (show) {
                        total++;
                    }
                });

                if (counter) {
                    counter.innerText = total;
                }
            });
        });
    </script>
</body>

</html>
