<?php
// Σύνδεση με τη βάση δεδομένων
$conn = mysqli_connect("localhost", "root", "", "homepage");

// Έλεγχος σύνδεσης
if (!$conn) {
    die("Σφάλμα σύνδεσης: " . mysqli_connect_error());
}

// Λήψη email από τη φόρμα
$email = $_POST['email'];

// Έλεγχος αν το email δεν είναι κενό
if (!empty($email)) {
    // SQL ερώτημα για αναζήτηση παραγγελιών με βάση το email
    $sql = "SELECT * FROM orders WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    // Αν υπάρχουν παραγγελίες, εμφάνισή τους
    if (mysqli_num_rows($result) > 0) {
        echo "<h2>Οι Παραγγελίες σας</h2>";
        echo "<table border='1'>
                <tr>
                    <th>Όνομα</th>
                    <th>Επώνυμο</th>
                    <th>Κατηγορία</th>
                    <th>Ποσότητα</th>
                    <th>Χρώμα</th>
                </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>".$row['firstname']."</td>
                    <td>".$row['lastname']."</td>
                    <td>".$row['category']."</td>
                    <td>".$row['quantity']."</td>
                    <td>".$row['color']."</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Δεν βρέθηκαν παραγγελίες για αυτό το email.</p>";
    }
} else {
    echo "<p>Παρακαλώ εισάγετε email.</p>";
}

// Κλείσιμο σύνδεσης
mysqli_close($conn);
?>
