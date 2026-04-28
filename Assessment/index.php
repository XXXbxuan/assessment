<?php
$table1Data = [];
$valueMap = [];

$fileName = "Table_Input.csv";

//Table1
if (($file = fopen($fileName, "r")) !== false) {
    fgetcsv($file);

    while (($row = fgetcsv($file)) !== false) {
        $index = trim($row[0]);
        $value = (int) trim($row[1]);

        $table1Data[] = [
            "index" => $index,
            "value" => $value
        ];

        $valueMap[$index] = $value;
    }

    fclose($file);
}

//Table2
$alpha = $valueMap["A5"] + $valueMap["A20"];
$beta = $valueMap["A15"] / $valueMap["A7"];
$charlie = $valueMap["A13"] * $valueMap["A12"];

$table2Data = [
    [
        "category" => "Alpha",
        "value" => $alpha
    ],
    [
        "category" => "Beta",
        "value" => $beta
    ],
    [
        "category" => "Charlie",
        "value" => $charlie
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Output & Processing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Table Output & Processing</h1>

    <h2>Table 1</h2>
    <table>
        <thead>
            <tr>
                <th>Index #</th>
                <th>Value</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($table1Data as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["index"]); ?></td>
                    <td><?php echo htmlspecialchars($row["value"]); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Table 2</h2>
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Value</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($table2Data as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["category"]); ?></td>
                    <td><?php echo htmlspecialchars($row["value"]); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>