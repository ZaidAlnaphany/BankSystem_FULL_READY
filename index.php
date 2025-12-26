<?php
session_start();
include "config/db.php";
$accounts=$conn->query("SELECT * FROM accounts");
$msg=$_SESSION['msg']??""; session_unset();
include "includes/header.php";
if($msg) echo "<p>$msg</p>";
?>
<div class="box">
    <h3>إضافة حساب</h3>
    <form action="add_account.php" method="post">
        <input name="name" placeholder="الاسم" required>
        <input type="number" name="balance" placeholder="الرصيد" required>
        <button>إضافة</button>
    </form>
</div>

<div class="box">
    <h3>تحويل أموال</h3>
    <!-- هنا أضفنا onsubmit ليستدعي دالة التأكيد -->
    <form action="transfer.php" method="post" onsubmit="return confirmTransfer()">
        <select name="from">
            <?php while($a=$accounts->fetch_assoc()): ?>
                <option value="<?= $a['id']?>"><?= $a['name']?></option>
            <?php endwhile; ?>
        </select>

        <?php $accounts->data_seek(0); ?>
        <select name="to">
            <?php while($a=$accounts->fetch_assoc()): ?>
                <option value="<?= $a['id']?>"><?= $a['name']?></option>
            <?php endwhile; ?>
        </select>

        <input type="number" name="amount" placeholder="المبلغ" required>
        <button>تحويل</button>
    </form>

    <hr>
    <div class="box">
        <h3>قائمة الحسابات الحالية</h3>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>رقم الحساب</th>
                <th>الاسم</th>
                <th>الرصيد</th>
            </tr>
            <?php
            $accounts->data_seek(0);
            while($a = $accounts->fetch_assoc()):
                ?>
                <tr>
                    <td><?= $a['id'] ?></td>
                    <td><?= htmlspecialchars($a['name']) ?></td>
                    <td><?= number_format($a['balance'], 2) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<!-- ربط ملف الجافاسكربت الخارجي -->
<script src="assets/js/confirm.js"></script>

<?php include "includes/footer.php"; ?>
