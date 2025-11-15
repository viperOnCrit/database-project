<?php
$mysqli = new mysqli("db:3306", "jak0109", "secret", "jak0109db");


?>

<textarea id="inputCommands" name="inputCommands" style="width:600px; height:600px; vertical-align:top; box-sizing:border-box; resize:vertical, horizontal;"></textarea>
<br>
<input type="submit" value="Submit">
<br>
<label for="error log">error log </label>

<?php 

$result = $mysqli->query("SELECT * FROM Customers"); # change this to use the text area and be updated when the submit button is used
?>
<table>
	<tr>
		<?php
		while ($F = $result->fetch_field()) {
			echo "<th>" . $F->name . "</th>";
		}
		?>
	</tr>
	<?php
	while ($row = $result->fetch_row()) {
		echo "<tr>";
		for ($i = 0; $i < sizeof($row); $i++) {
			echo "<td>" . $row[$i] . "</td>";
		}
		echo "</tr>";
	}
	?>
</table>

<?php
$mysqli->close();
?>