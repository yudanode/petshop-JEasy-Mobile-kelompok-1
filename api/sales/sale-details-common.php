<?php
/**
 * Helper bersama untuk perhitungan detail penjualan.
 * File ini dipanggil oleh endpoint di folder api/sales.
 */

function petshop_recalculate_sale(PDO $pdo, int $saleId): array
{
    $sumStmt = $pdo->prepare("
        SELECT COALESCE(SUM(subtotal), 0)
        FROM sale_details
        WHERE sale_id = ?
    ");
    $sumStmt->execute([$saleId]);
    $total = round((float) $sumStmt->fetchColumn(), 2);

    $saleStmt = $pdo->prepare("
        SELECT discount
        FROM sales
        WHERE sale_id = ?
    ");
    $saleStmt->execute([$saleId]);
    $sale = $saleStmt->fetch(PDO::FETCH_ASSOC);

    $discount = $sale ? (float) $sale['discount'] : 0;
    $discount = max(0, min($discount, $total));
    $grandTotal = max(0, round($total - $discount, 2));

    $update = $pdo->prepare("
        UPDATE sales
        SET total_amount = ?, discount = ?, grand_total = ?
        WHERE sale_id = ?
    ");
    $update->execute([$total, $discount, $grandTotal, $saleId]);

    return [
        'total_amount' => $total,
        'discount' => $discount,
        'grand_total' => $grandTotal
    ];
}
