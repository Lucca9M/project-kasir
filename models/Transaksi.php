<?php
class Transaksi {
    private $conn;
    private $table_trx = "transaksi";
    private $table_detail = "detail_transaksi";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($userId, $total, $items) {
        try {
            // Mulai Transaction
            $this->conn->beginTransaction();

            // 1. Insert Header Transaksi
            $no_transaksi = "TRX-" . time();
            $query = "INSERT INTO " . $this->table_trx . " (no_transaksi, user_id, total_bayar) VALUES (:no_trx, :uid, :total)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":no_trx", $no_transaksi);
            $stmt->bindParam(":uid", $userId);
            $stmt->bindParam(":total", $total);
            $stmt->execute();
            
            $transaksiId = $this->conn->lastInsertId();

            // 2. Insert Detail Transaksi & Kurangi Stok
            $queryDetail = "INSERT INTO " . $this->table_detail . " (transaksi_id, produk_id, jumlah, subtotal) VALUES (:tid, :pid, :qty, :sub)";
            $stmtDetail = $this->conn->prepare($queryDetail);

            $queryStok = "UPDATE produk SET stok = stok - :qty WHERE id = :pid";
            $stmtStok = $this->conn->prepare($queryStok);

            foreach ($items as $item) {
                // Insert Detail
                $stmtDetail->bindParam(":tid", $transaksiId);
                $stmtDetail->bindParam(":pid", $item['id']);
                $stmtDetail->bindParam(":qty", $item['qty']);
                $stmtDetail->bindParam(":sub", $item['subtotal']);
                $stmtDetail->execute();

                // Update Stok
                $stmtStok->bindParam(":qty", $item['qty']);
                $stmtStok->bindParam(":pid", $item['id']);
                $stmtStok->execute();
            }

            // Commit jika semua sukses
            $this->conn->commit();
            return ["status" => true, "no_transaksi" => $no_transaksi];

        } catch (Exception $e) {
            $this->conn->rollBack();
            return ["status" => false, "message" => $e->getMessage()];
        }
    }
}
?>
