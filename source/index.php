<?php
echo "Hello, World";
$mysqli = new mysqli("db:3306", "jak0109", "secret", "jak0109db");
$result = $mysqli->query("SELECT * FROM Customers");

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
<img src="HNI_0056.JPG"/>
<img src="thisisrg.png" width="69" height="80"/>

<?php
$mysqli->close();
?>