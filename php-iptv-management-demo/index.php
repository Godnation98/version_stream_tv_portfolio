<?php
$customers = [
[
"name" => "John Smith",
"plan" => "Monthly",
"status" => "Active"
],
[
"name" => "David James",
"plan" => "Yearly",
"status" => "Active"
],
[
"name" => "Michael Brown",
"plan" => "Monthly",
"status" => "Expired"
]
];

$total = count($customers);
$active = 0;
$expired = 0;

foreach ($customers as $customer) {
if ($customer["status"] === "Active") {
$active++;
} else {
$expired++;
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>VERSION STREAM TV Dashboard</title>

<style>
body {
font-family: Arial, sans-serif;
background: #101827;
color: white;
margin: 0;
padding: 30px;
}

h1 { color: #c6a45c; }

.cards {
display: flex;
gap: 15px;
flex-wrap: wrap;
}

.card {
background: #1e293b;
padding: 22px;
border-radius: 10px;
flex: 1;
min-width: 130px;
}

table {
width: 100%;
margin-top: 25px;
border-collapse: collapse;
background: #1e293b;
}

th, td {
padding: 14px;
text-align: left;
border-bottom: 1px solid #334155;
}

.active { color: #4ade80; }
.expired { color: #f87171; }
</style>
</head>

<body>

<h1>VERSION STREAM TV</h1>
<p>IPTV Management Demonstration Dashboard</p>

<div class="cards">
<div class="card">
<h3>Total Customers</h3>
<h2><?= $total ?></h2>
</div>

<div class="card">
<h3>Active Subscriptions</h3>
<h2><?= $active ?></h2>
</div>

<div class="card">
<h3>Expired Subscriptions</h3>
<h2><?= $expired ?></h2>
</div>
</div>

<h2>Customer Management</h2>

<table>
<tr>
<th>Customer</th>
<th>Plan</th>
<th>Status</th>
</tr>

<?php foreach ($customers as $customer): ?>
<tr>
<td><?= htmlspecialchars($customer["name"]) ?></td>
<td><?= htmlspecialchars($customer["plan"]) ?></td>
<td class="<?= strtolower($customer["status"]) ?>">
<?= htmlspecialchars($customer["status"]) ?>
</td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
