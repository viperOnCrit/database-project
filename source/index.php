<?php
$mysqli = new mysqli("db:3306", "jak0109", "secret", "jak0109db");
if ($mysqli->connect_errno) {
	echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
	exit;
}

$commands = isset($_POST['inputCommands']) ? trim($_POST['inputCommands']) : '';
?>

<header style="background:#f8f9fa;padding:12px 16px;border-bottom:1px solid #ddd;margin-bottom:12px;">
	<h1 style="margin:0;font-size:20px;">Joey Katz's Database Project</h1>
	<div style="color:#666;font-size:13px;">Execute SQL from the textarea below.</div>
</header>

<form method="post">
Commands: <textarea id="inputCommands" name="inputCommands" style="width:600px; height:600px; vertical-align:top; box-sizing:border-box; resize:vertical, horizontal;"><?php echo htmlspecialchars($commands); ?></textarea>
<br>
<input type="submit" value="Submit">
</form>
<br>

<?php
if ($commands !== '') {
	// Basic safety: prevent accidental DROP (optional)
	if (stripos($commands, 'DROP') !== false) {
		echo "<div style='color:darkred'>Refusing to run queries containing DROP.</div>";
	} else {
		// Support multiple statements and single statements
		if ($mysqli->multi_query($commands)) {
			do {
				$result = $mysqli->store_result();
				if ($result instanceof mysqli_result) {
					$num_rows = $result->num_rows;
					echo "<div>Rows returned: " . $num_rows . "</div>\n";
					echo "<table border=1 cellpadding=4 cellspacing=0 style='border-collapse:collapse;margin-bottom:12px;'>\n";
					// header
					echo "<tr>";
					while ($F = $result->fetch_field()) {
						echo "<th>" . htmlspecialchars($F->name) . "</th>";
					}
					echo "</tr>\n";
					// rows
					while ($row = $result->fetch_row()) {
						echo "<tr>";
						for ($i = 0; $i < count($row); $i++) {
							echo "<td>" . htmlspecialchars($row[$i]) . "</td>";
						}
						echo "</tr>\n";
					}
					echo "</table>\n";

					$result->free();
				} else {
					// Non-select statement (INSERT/UPDATE/DELETE)
					if ($mysqli->affected_rows >= 0) {
						echo "<div>Query OK. Affected rows: " . $mysqli->affected_rows . "</div>";
					}
				}
			} while ($mysqli->more_results() && $mysqli->next_result());
			if ($mysqli->errno) {
				echo "<div style='color:darkred'>MySQL error: " . htmlspecialchars($mysqli->error) . "</div>";
			}
		} else {
			echo "<div style='color:darkred'>MySQL error: " . htmlspecialchars($mysqli->error) . "</div>";
		}
	}
}

$mysqli->close();
?>