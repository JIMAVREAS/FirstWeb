<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Έλεγχος αν λήφθηκαν δεδομένα από τη φόρμα
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars($_POST["name"]); // Όνομα υποψηφίου
    $grades = $_POST["grades"]; // Πίνακας βαθμών

    // Υπολογισμός του μέσου όρου
    $sum = array_sum($grades);
    $average = $sum / count($grades);

    // Δημιουργία συμβολοσειράς βαθμών
    $gradesString = implode(", ", $grades);

    // Έλεγχος αν ο υποψήφιος πέρασε
    $status = ($average > 60) ? "ΕΠΙΤΥΧΙΑ" : "ΑΠΟΤΥΧΙΑ";

    // Εμφάνιση αποτελεσμάτων
    echo "<h2>Υποψήφιος: $name</h2>";
    echo "<p>Βαθμοί: $gradesString</p>";
    echo "<p>Μέσος όρος: $average</p>";
    echo "<p>Κατάσταση: <strong>$status</strong></p>";

    // Αποθήκευση των δεδομένων στο αρχείο
    $filePath = "myvals.txt";
    $data = "Υποψήφιος: $name, Βαθμοί: $gradesString, Μέσος όρος: $average, Κατάσταση: $status\n";

    // Χρήση file_put_contents 
    if (file_put_contents($filePath, $data, FILE_APPEND | LOCK_EX)) {   //για να αποκλείσει  το αρχείο κατά την εγγραφή, αποτρέποντας προβλήματα ταυτόχρονης πρόσβασης από πολλούς χρήστες
        echo "<p>Τα δεδομένα αποθηκεύτηκαν στο $filePath</p>";
    } else {
        echo "<p>Σφάλμα: Δεν ήταν δυνατή η εγγραφή στο αρχείο.</p>";
    }
} else {
    echo "<p>Δεν λήφθηκαν δεδομένα!</p>";
}
?>
