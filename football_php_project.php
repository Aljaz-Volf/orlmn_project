<?php
/*
Complete PHP + MySQL starter project for a football website.
Includes:
1. League Table Page
2. Scorers List Page
3. Admin CRUD for Matches & Goals
4. Database Schema (SQL)

File structure (all in this document for convenience):
- config.php
- db.sql
- league_table.php
- scorers.php
- admin/
    - matches_list.php
    - match_add.php
    - goals_add.php
*/

?>

/* ==========================
   config.php
========================== */
<?php
$pdo = new PDO("mysql:host=localhost;dbname=football;charset=utf8", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
?>

/* ==========================
   db.sql (run this in phpMyAdmin)
========================== */
-- Leagues
CREATE TABLE leagues (
    league_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL
);

-- Teams
CREATE TABLE teams (
    team_id INT PRIMARY KEY AUTO_INCREMENT,
    league_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    FOREIGN KEY (league_id) REFERENCES leagues(league_id)
);

-- Players
CREATE TABLE players (
    player_id INT PRIMARY KEY AUTO_INCREMENT,
    team_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    FOREIGN KEY (team_id) REFERENCES teams(team_id)
);

-- Matches
CREATE TABLE matches (
    match_id INT PRIMARY KEY AUTO_INCREMENT,
    league_id INT NOT NULL,
    match_date DATE NOT NULL,
    home_team_id INT NOT NULL,
    away_team_id INT NOT NULL,
    home_goals INT DEFAULT 0,
    away_goals INT DEFAULT 0,
    FOREIGN KEY (league_id) REFERENCES leagues(league_id),
    FOREIGN KEY (home_team_id) REFERENCES teams(team_id),
    FOREIGN KEY (away_team_id) REFERENCES teams(team_id)
);

-- Goals
CREATE TABLE goals (
    goal_id INT PRIMARY KEY AUTO_INCREMENT,
    match_id INT NOT NULL,
    scorer_id INT NOT NULL,
    minute TINYINT,
    FOREIGN KEY (match_id) REFERENCES matches(match_id),
    FOREIGN KEY (scorer_id) REFERENCES players(player_id)
);

/* ==========================
   league_table.php
========================== */
<?php
require 'config.php';
$leagueId = 1;
$query = $pdo->prepare("SELECT 
    t.team_id,
    t.name,
    SUM(CASE WHEN m.home_team_id = t.team_id OR m.away_team_id = t.team_id THEN 1 ELSE 0 END) AS played,
    SUM(CASE WHEN (m.home_team_id = t.team_id AND m.home_goals > m.away_goals) OR 
                  (m.away_team_id = t.team_id AND m.away_goals > m.home_goals)
             THEN 1 ELSE 0 END) AS wins,
    SUM(CASE WHEN m.home_goals = m.away_goals THEN 1 ELSE 0 END) AS draws,
    SUM(CASE WHEN (m.home_team_id = t.team_id AND m.home_goals < m.away_goals) OR 
                  (m.away_team_id = t.team_id AND m.away_goals < m.home_goals)
             THEN 1 ELSE 0 END) AS losses,
    SUM(CASE WHEN m.home_team_id = t.team_id THEN m.home_goals ELSE m.away_goals END) AS goals_for,
    SUM(CASE WHEN m.home_team_id = t.team_id THEN m.away_goals ELSE m.home_goals END) AS goals_against
FROM teams t
JOIN matches m ON t.team_id IN (m.home_team_id, m.away_team_id)
WHERE t.league_id = :lid
GROUP BY t.team_id
ORDER BY wins*3 + draws DESC, (goals_for - goals_against) DESC;");
$query->execute(['lid' => $leagueId]);
$rows = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<html>
<body>
<h1>League Table</h1>
<table border="1" cellpadding="5">
<tr><th>Team</th><th>P</th><th>W</th><th>D</th><th>L</th><th>GF</th><th>GA</th><th>GD</th><th>Pts</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= $r['name'] ?></td>
<td><?= $r['played'] ?></td>
<td><?= $r['wins'] ?></td>
<td><?= $r['draws'] ?></td>
<td><?= $r['losses'] ?></td>
<td><?= $r['goals_for'] ?></td>
<td><?= $r['goals_against'] ?></td>
<td><?= $r['goals_for'] - $r['goals_against'] ?></td>
<td><?= $r['wins']*3 + $r['draws'] ?></td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>

/* ==========================
   scorers.php (Top Scorer List)
========================== */
<?php
require 'config.php';
$rows = $pdo->query("SELECT p.name, t.name AS team, COUNT(g.goal_id) AS goals
    FROM players p
    LEFT JOIN goals g ON p.player_id = g.scorer_id
    JOIN teams t ON t.team_id = p.team_id
    GROUP BY p.player_id
    ORDER BY goals DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<html>
<body>
<h1>Top Scorers</h1>
<table border="1" cellpadding="5">
<tr><th>Player</th><th>Team</th><th>Goals</th></tr>
<?php foreach ($rows as $r): ?>
<tr>
<td><?= $r['name'] ?></td>
<td><?= $r['team'] ?></td>
<td><?= $r['goals'] ?></td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>

/* ==========================
   admin/matches_list.php
========================== */
<?php
require '../config.php';
$matches = $pdo->query("SELECT m.*, ht.name AS home_team, at.name AS away_team
FROM matches m
JOIN teams ht ON m.home_team_id = ht.team_id
JOIN teams at ON m.away_team_id = at.team_id
ORDER BY match_date DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<html><body>
<h1>Matches</h1>
<a href="match_add.php">Add Match</a>
<table border="1" cellpadding="5">
<tr><th>Date</th><th>Home</th><th>Score</th><th>Away</th><th>Goals</th></tr>
<?php foreach ($matches as $m): ?>
<tr>
<td><?= $m['match_date'] ?></td>
<td><?= $m['home_team'] ?></td>
<td><?= $m['home_goals'] ?> - <?= $m['away_goals'] ?></td>
<td><?= $m['away_team'] ?></td>
<td><a href="goals_add.php?match=<?= $m['match_id'] ?>">Add Goals</a></td>
</tr>
<?php endforeach; ?>
</table>
</body></html>

/* ==========================
   admin/match_add.php
========================== */
<?php
require '../config.php';
if ($_POST) {
    $stmt = $pdo->prepare("INSERT INTO matches (league_id, match_date, home_team_id, away_team_id, home_goals, away_goals)
        VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['league_id'],
        $_POST['match_date'],
        $_POST['home_team'],
        $_POST['away_team'],
        $_POST['home_goals'],
        $_POST['away_goals']
    ]);
    echo "Match added.";
}
$teams = $pdo->query("SELECT * FROM teams")->fetchAll(PDO::FETCH_ASSOC);
?>
<html><body>
<h1>Add Match</h1>
<form method="post">
League ID: <input name="league_id"><br><br>
Date: <input type="date" name="match_date"><br><br>
Home Team: <select name="home_team">
<?php foreach ($teams as $t): ?>
<option value="<?= $t['team_id'] ?>"><?= $t['name'] ?></option>
<?php endforeach; ?></select><br><br>
Away Team: <select name="away_team">
<?php foreach ($teams as $t): ?>
<option value="<?= $t['team_id'] ?>"><?= $t['name'] ?></option>
<?php endforeach; ?></select><br><br>
Home Goals: <input name="home_goals"><br><br>
Away Goals: <input name="away_goals"><br><br>
<button>Add Match</button>
</form>
</body></html>

/* ==========================
   admin/goals_add.php
========================== */
<?php
require '../config.php';
$matchId = $_GET['match'];
if ($_POST) {
    $stmt = $pdo->prepare("INSERT INTO goals (match_id, scorer_id, minute) VALUES (?, ?, ?)");
    $stmt->execute([$matchId, $_POST['player_id'], $_POST['minute']]);
    echo "Goal added!";
}
$players = $pdo->query("SELECT * FROM players")->fetchAll(PDO::FETCH_ASSOC);
?>
<html><body>
<h1>Add Goal</h1>
<form method="post">
Player: <select name="player_id">
<?php foreach ($players as $p): ?>
<option value="<?= $p['player_id'] ?>"><?= $p['name'] ?></option>
<?php endforeach; ?></select><br><br>
Minute: <input name="minute"><br><br>
<button>Add Goal</button>
</form>
</body></html>
