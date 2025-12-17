<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Khmer Date Display</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 text-center">

<?php
// Get current date
$dayEn   = date("l");
$dayNum  = date("j");
$monthEn = date("n");
$year    = date("Y");

// English day → Khmer day
$khmerDays = [
    "Monday"    => "ថ្ងៃច័ន្ទ",
    "Tuesday"   => "ថ្ងៃអង្គារ",
    "Wednesday" => "ថ្ងៃពុធ",
    "Thursday"  => "ថ្ងៃព្រហស្បតិ៍",
    "Friday"    => "ថ្ងៃសុក្រ",
    "Saturday"  => "ថ្ងៃសៅរ៍",
    "Sunday"    => "ថ្ងៃអាទិត្យ"
];

// Month number → Khmer month
$khmerMonths = [
    1  => "មករា",
    2  => "កុម្ភៈ",
    3  => "មីនា",
    4  => "មេសា",
    5  => "ឧសភា",
    6  => "មិថុនា",
    7  => "កក្កដា",
    8  => "សីហា",
    9  => "កញ្ញា",
    10 => "តុលា",
    11 => "វិច្ឆិកា",
    12 => "ធ្នូ"
];

// Final Khmer date text
$khmerDate = $khmerDays[$dayEn] . " ទី" . $dayNum . " ខែ" . $khmerMonths[$monthEn] . " ឆ្នាំ" . $year;

// Choose color by day
$colors = [
    "Monday"    => "bg-primary",
    "Tuesday"   => "bg-info",
    "Wednesday" => "bg-success",
    "Thursday"  => "bg-secondary",
    "Friday"    => "bg-warning text-dark",
    "Saturday"  => "bg-danger",
    "Sunday"    => "bg-dark"
];

$bgClass = $colors[$dayEn];

echo "<h1 class='text-light p-5 rounded-5 shadow $bgClass'>$khmerDate</h1>";
?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
