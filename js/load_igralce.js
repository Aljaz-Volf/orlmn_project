let homeGoals = [];
let awayGoals = [];

function loadPlayers(teamId, targetSelect) {
    fetch('../php/get_players.php?team_id=' + teamId)
        .then(res => res.json())
        .then(players => {
            targetSelect.innerHTML = '';
            players.forEach(p => {
                let opt = document.createElement('option');
                opt.value = p.id;
                opt.textContent = p.name;
                targetSelect.appendChild(opt);
            });
        });
}

document.getElementById('domaci').addEventListener('change', function () {
    loadPlayers(this.value, document.getElementById('home_players'));
});

document.getElementById('gosti').addEventListener('change', function () {
    loadPlayers(this.value, document.getElementById('away_players'));
});
