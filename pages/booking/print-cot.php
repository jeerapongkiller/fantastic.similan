<?php
require_once 'controllers/Booking.php';

$bookObj = new Booking();

$bo_id = !empty($_GET['id']) ? (int) $_GET['id'] : 0;
$get_date = !empty($_GET['date']) && is_string($_GET['date']) ? $_GET['date'] : '';
$date_obj = DateTime::createFromFormat('!Y-m-d', $get_date);
$travel_date = $date_obj && $date_obj->format('Y-m-d') === $get_date ? $get_date : '';

$receipts = $bo_id > 0 || $travel_date != '' ? $bookObj->show_cot_receipts($travel_date, $bo_id) : array();

// Lines left blank to be filled in by hand
$blank_subjects = array('National Park Fee', 'Transfer Fee', 'Change Date Trip Fee', 'ETC');
?>
<div class="cot__toolbar">
    <?php if (!empty($receipts)) { ?>
        <button type="button" id="cot-print">พิมพ์ <?php echo count($receipts); ?> ใบ</button>
    <?php } else { ?>
        ไม่พบรายการ Cash on tour (หรือ booking ถูกยกเลิก / ลบ)
    <?php } ?>
</div>

<?php foreach ($receipts as $receipt) { ?>
    <section class="cot__receipt">
        <h1>FANTASTIC SIMILAN TRAVEL</h1>
        <h2>BALANCE RECEIPT</h2>

        <div class="cot__field">
            <span>NAME :</span>
            <strong><?php echo htmlspecialchars((string) $receipt['cus_name'], ENT_QUOTES, 'UTF-8'); ?></strong>
        </div>
        <div class="cot__field">
            <span>DATE :</span>
            <strong><?php echo date('d/m/Y', strtotime($receipt['travel_date'])); ?></strong>
        </div>
        <div class="cot__ref">
            Booking: <?php echo htmlspecialchars((string) $receipt['book_full'], ENT_QUOTES, 'UTF-8'); ?>
            <?php if (!empty($receipt['voucher_no_agent'])) { ?>
                | Voucher: <?php echo htmlspecialchars($receipt['voucher_no_agent'], ENT_QUOTES, 'UTF-8'); ?>
            <?php } ?>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="cot__no">NO.</th>
                    <th>SUBJECT</th>
                    <th class="cot__amount">AMOUNT (THB)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="cot__no">1</td>
                    <td>Cash on Tour</td>
                    <td class="cot__amount"><?php echo number_format($receipt['cot'], 2); ?></td>
                </tr>
                <?php foreach ($blank_subjects as $key => $subject) { ?>
                    <tr>
                        <td class="cot__no"><?php echo $key + 2; ?></td>
                        <td><?php echo $subject; ?></td>
                        <td class="cot__amount"></td>
                    </tr>
                <?php } ?>
                <tr class="cot__total">
                    <td colspan="2">TOTAL</td>
                    <td class="cot__amount"></td>
                </tr>
            </tbody>
        </table>

        <div class="cot__notice">PLEASE CHECK THE INFORMATION CAREFULLY BEFORE MAKING THE PAYMENT.</div>
        <div class="cot__remark">*REMARK: ALL PAYMENTS HAVE ALREADY BEEN PRE-PAID IN FULL BY FANTASTIC SIMILAN TRAVEL.</div>
        <div class="cot__thanks">THANK YOU</div>
    </section>
<?php } ?>
