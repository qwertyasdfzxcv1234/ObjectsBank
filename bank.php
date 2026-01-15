
<?php
include 'includes/header.php';
include 'classes/Account.php';
include 'classes/Customer.php';

$accounts = [
    new Account("20489446", "Checking", -20),  
    new Account("20148896", "Savings", 380),
    new Account("20123234", "Payroll", 15000),
    new Account("20534321", "Investment", 50000)
];

$customer = new Customer("Ivy", "Stone", $accounts);
?>
<html>
    <head>
         <meta charset="UTF-8">
         <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="css/styles.css" rel="stylesheet">
</head>
<body>
    <h1>Name : <?php echo $customer->fullname(); ?> </h1>
<div class="bank-container">

    <table>
        <tr>
            <th>Account Number</th>
            <th>Account Type</th>
            <th>Balance (₱)</th>
        </tr>
        <?php foreach ($customer->acc() as $account): ?>
            <tr>
                <td><?php echo $account->getAccNum(); ?></td>
                <td><?php echo $account->getAccType(); ?></td>
                <?php if ($account->getBalance() >= 0): ?>
                    <td class="credit"><?php echo "₱" . number_format($account->getBalance(), 2); ?></td>
                <?php else: ?>
                    <td class="overdrawn"><?php echo "₱" . number_format($account->getBalance(), 2); ?></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
<?php include 'includes/footer.php'; ?>
