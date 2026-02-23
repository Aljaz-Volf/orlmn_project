<form method="POST" action="save_match.php">

    <!-- LIGA -->
    <label>Liga</label>
    <select name="liga" id="liga" required>
        <option value="">Izberi ligo</option>
        <option value="A">Liga A</option>
        <option value="B">Liga B</option>
    </select>

    <!-- DOMAČA EKIPA -->
    <label>Domača ekipa</label>
    <select name="domaca_ekipa" id="domaca_ekipa" required></select>

    <!-- GOSTUJOČA EKIPA -->
    <label>Gostujoča ekipa</label>
    <select name="gostujoca_ekipa" id="gostujoca_ekipa" required></select>

    <!-- REZULTAT -->
    <label>Rezultat</label>
    <input type="number" name="gol_domaci" min="0" required>
    :
    <input type="number" name="gol_gosti" min="0" required>

    <hr>

    <!-- DOMAČI STRELCI -->
    <h3>Domači strelci</h3>
    <select id="domaci_igralci"></select>
    <button type="button" onclick="addGoal('domaci')">+ Gol</button>
    <ul id="domaci_goli"></ul>

    <!-- GOSTI STRELCI -->
    <h3>Gostujoči strelci</h3>
    <select id="gosti_igralci"></select>
    <button type="button" onclick="addGoal('gosti')">+ Gol</button>
    <ul id="gosti_goli"></ul>

    <!-- SKRITI INPUTI -->
    <input type="hidden" name="domaci_strelci" id="domaci_strelci">
    <input type="hidden" name="gosti_strelci" id="gosti_strelci">

    <br><br>
    <button type="submit">Shrani tekmo</button>
</form>

<script>
let domaciGoals = [];
let gostiGoals = [];

const ligaSelect = document.getElementById('liga');
const domacaEkipa = document.getElementById('domaca_ekipa');
const gostujocaEkipa = document.getElementById('gostujoca_ekipa');

ligaSelect.addEventListener('change', () => {
    fetch('get_teams.php?liga=' + ligaSelect.value)
        .then(r => r.json())
        .then(teams => {
            domacaEkipa.innerHTML = '<option value="">Izberi</option>';
            gostujocaEkipa.innerHTML = '<option value="">Izberi</option>';
            teams.forEach(t => {
                domacaEkipa.innerHTML += `<option value="${t.id}">${t.name}</option>`;
                gostujocaEkipa.innerHTML += `<option value="${t.id}">${t.name}</option>`;
            });
        });
});

domacaEkipa.addEventListener('change', () => {
    loadPlayers(domacaEkipa.value, 'domaci_igralci');
});

gostujocaEkipa.addEventListener('change', () => {
    loadPlayers(gostujocaEkipa.value, 'gosti_igralci');
});

function loadPlayers(teamId, selectId) {
    fetch('get_players.php?team_id=' + teamId)
        .then(r => r.json())
        .then(players => {
            const select = document.getElementById(selectId);
            select.innerHTML = '<option value="">Izberi igralca</option>';
            players.forEach(p => {
                select.innerHTML += `<option value="${p.id}">${p.name}</option>`;
            });
        });
}

function addGoal(type) {
    const select = document.getElementById(type === 'domaci' ? 'domaci_igralci' : 'gosti_igralci');
    if (!select.value) return alert('Izberi igralca');

    const arr = type === 'domaci' ? domaciGoals : gostiGoals;
    arr.push(select.value);

    renderGoals(type);
    updateHidden();
}

function renderGoals(type) {
    const ul = document.getElementById(type === 'domaci' ? 'domaci_goli' : 'gosti_goli');
    const arr = type === 'domaci' ? domaciGoals : gostiGoals;
    ul.innerHTML = '';

    arr.forEach((pid, index) => {
        const name = document.querySelector(`option[value="${pid}"]`).text;
        ul.innerHTML += `<li>${name} <button type="button" onclick="removeGoal('${type}', ${index})">x</button></li>`;
    });
}

function removeGoal(type, index) {
    const arr = type === 'domaci' ? domaciGoals : gostiGoals;
    arr.splice(index, 1);
    renderGoals(type);
    updateHidden();
}

function updateHidden() {
    document.getElementById('domaci_strelci').value = JSON.stringify(domaciGoals);
    document.getElementById('gosti_strelci').value = JSON.stringify(gostiGoals);
}
</script>
