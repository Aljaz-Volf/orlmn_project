function addScorer(type) {
    let select = type === 'home' ? home_players : away_players;
    let list = type === 'home' ? home_goals : away_goals;
    let arr  = type === 'home' ? homeGoals : awayGoals;

    let playerId = select.value;
    let playerName = select.options[select.selectedIndex].text;

    arr.push(playerId);

    let li = document.createElement('li');
    li.textContent = playerName;
    li.onclick = () => {
        let index = [...list.children].indexOf(li);
        arr.splice(index, 1);
        li.remove();
        updateHidden();
    };

    list.appendChild(li);
    updateHidden();
}

function updateHidden() {
    document.getElementById('home_scorers').value = homeGoals.join(',');
    document.getElementById('away_scorers').value = awayGoals.join(',');
}
