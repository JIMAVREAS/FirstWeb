<?php
// Σύνδεση με τη βάση δεδομένων 
$conn = mysqli_connect("localhost", "root", "", "homepage");

// Έλεγχος σύνδεσης
if (!$conn) {
    die("Σφάλμα σύνδεσης: " . mysqli_connect_error());
}

// Λήψη δεδομένων από τη φόρμα
$gender = $_POST['gender'];
$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$dob = $_POST['dob'];
$category = $_POST['category'];
$size = $_POST['size'];
$color = $_POST['color'];
$quantity = $_POST['quantity'];
$address = $_POST['address'];
$city = $_POST['city'];
$zipCode = $_POST['zipCode'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$password = $_POST['password']; 
$terms = isset($_POST['terms']) ? 1 : 0;

// Δημιουργία SQL ερωτήματος 
$sql = "INSERT INTO orders (gender, firstName, lastName, dob, category, size, color, quantity, address, city, zipCode, phone, email, password, terms) 
        VALUES ('$gender', '$firstName', '$lastName', '$dob', '$category', '$size', '$color', '$quantity', '$address', '$city', '$zipCode', '$phone', '$email', '$password', '$terms')";

// Εκτέλεση SQL εντολής
if (mysqli_query($conn, $sql)) {
    echo "Η παραγγελία καταχωρήθηκε!";
} else {
    echo "Σφάλμα: " . mysqli_error($conn);
}

// Κλείσιμο σύνδεσης
mysqli_close($conn);
?>

