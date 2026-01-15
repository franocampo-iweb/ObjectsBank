<?php
include "includes/header.php";
include "class/Account.php";
include "class/Customer.php";

$account1 = new Account("20985746", "Checking", 3500);
$account2 = new Account("20985747", "Savings", -2450);
$account3 = new Account("20985803", "Fund", 5000);
$account4 = new Account("20985820", "Time Deposit", 12000);

$accounts = [$account1, $account2, $account3, $account4];


$customer = new Customer("Fran", "Ocampo", $accounts);
?>

<div class="bank">
    <img src="img/logo.png" alt="Bank Logo">
    <h2><?php echo $customer->getFullName(); ?></h2>

    <table>
        <tr>
            <th>Account Number</th>
            <th>Account Type</th>
            <th>Balance</th>
        </tr>

        <?php foreach ($customer->accounts as $account): ?>
        <tr>
            <td><?php echo $account->accountNumber; ?></td>
            <td><?php echo $account->accountType; ?></td>

            <?php if ($account->balance >= 0): ?>
                <td class="credit">₱<?php echo number_format($account->balance, 2); ?></td>
            <?php else: ?>
                <td class="overdrawn">₱<?php echo number_format($account->balance, 2); ?></td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include "includes/footer.php"; ?>
