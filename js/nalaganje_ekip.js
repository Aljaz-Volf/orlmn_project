document.addEventListener("DOMContentLoaded", () => {

    const leagueSelect = document.getElementById("liga");
    const domaciSelect = document.getElementById("domaci");
    const gostiSelect = document.getElementById("gosti");

    // Load teams by league
    leagueSelect.addEventListener("change", () => {
        let izbranaLiga = leagueSelect.value;

        fetch("../php/get_teams.php?league=" + izbranaLiga)
            .then(res => res.json())
            .then(teams => {

                domaciSelect.innerHTML = "";
                gostiSelect.innerHTML = "";

                teams.forEach(t => {
                    domaciSelect.innerHTML += `<option value="${t.team_id}">${t.ime}</option>`;
                    gostiSelect.innerHTML += `<option value="${t.team_id}">${t.ime}</option>`;
                });

                // Ensure disabling logic works immediately
                applyDisableRules();
            });
    });

    // Apply disabling rules based on current selections
    function applyDisableRules() {
        let home = domaciSelect.value;
        let away = gostiSelect.value;

        // Reset all options
        Array.from(domaciSelect.options).forEach(opt => opt.disabled = false);
        Array.from(gostiSelect.options).forEach(opt => opt.disabled = false);

        // Disable selected home in guest list
        if (home) {
            Array.from(gostiSelect.options).forEach(opt => {
                opt.disabled = (opt.value === home);
            });
        }

        // Disable selected guest in home list
        if (away) {
            Array.from(domaciSelect.options).forEach(opt => {
                opt.disabled = (opt.value === away);
            });
        }
    }

    // Re-apply disable rules on every change
    domaciSelect.addEventListener("change", applyDisableRules);
    gostiSelect.addEventListener("change", applyDisableRules);
});
