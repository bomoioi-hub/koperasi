<?php
/**
 * Kelas Database
 * Mengelola koneksi database menggunakan PDO dengan Singleton Pattern.
 * Menggunakan Prepared Statement untuk mencegah SQL Injection.
 */

class Database
{
    /** Kedalaman transaksi bersarang */
    private int $transactionDepth = 0;

    // Instance tunggal (Singleton)
    private static ?Database $instance = null;

    // Objek PDO
    private PDO $pdo;

    /**
     * Constructor privat — mencegah instantiasi langsung dari luar kelas.
     * Membangun koneksi PDO dengan opsi keamanan terbaik.
     */
    private function __construct()
    {
        // Bangun DSN (Data Source Name)
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        // Opsi PDO untuk keamanan dan performa
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // Lempar exception jika error
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // Hasil sebagai array asosiatif
            PDO::ATTR_EMULATE_PREPARES   => false,                     // Gunakan prepared statement native
            PDO::ATTR_PERSISTENT         => false,                     // Tidak persistent untuk keamanan
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Catat error ke log tanpa membocorkan detail ke pengguna
            error_log('[Database Error] ' . $e->getMessage());
            die(json_encode([
                'status'  => 'error',
                'message' => 'Koneksi database gagal. Hubungi administrator.'
            ]));
        }
    }

    /**
     * Mendapatkan instance tunggal Database (Singleton).
     * Jika belum ada, buat instance baru.
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Mendapatkan objek PDO untuk operasi manual jika diperlukan.
     */
    public function getPDO(): PDO
    {
        return $this->pdo;
    }

    /**
     * Menjalankan query SELECT dan mengembalikan semua baris.
     *
     * @param string $sql    Query SQL dengan placeholder (?)
     * @param array  $params Parameter untuk prepared statement
     * @return array         Array hasil query
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        $stmt = $this->prepare($sql, $params);
        return $stmt->fetchAll();
    }

    /**
     * Menjalankan query SELECT dan mengembalikan satu baris.
     *
     * @param string $sql    Query SQL dengan placeholder
     * @param array  $params Parameter untuk prepared statement
     * @return array|false   Satu baris hasil atau false jika tidak ditemukan
     */
    public function fetchOne(string $sql, array $params = []): array|false
    {
        $stmt = $this->prepare($sql, $params);
        return $stmt->fetch();
    }

    /**
     * Menjalankan query non-SELECT (INSERT, UPDATE, DELETE).
     *
     * @param string $sql    Query SQL
     * @param array  $params Parameter untuk prepared statement
     * @return int           Jumlah baris yang terpengaruh
     */
    public function execute(string $sql, array $params = []): int
    {
        $stmt = $this->prepare($sql, $params);
        return $stmt->rowCount();
    }

    /**
     * Menjalankan INSERT dan mengembalikan ID terakhir yang disisipkan.
     *
     * @param string $sql    Query INSERT
     * @param array  $params Parameter untuk prepared statement
     * @return string        ID terakhir yang disisipkan
     */
    public function insert(string $sql, array $params = []): string
    {
        $this->prepare($sql, $params);
        return $this->pdo->lastInsertId();
    }

    /**
     * Menghitung jumlah baris dari query COUNT.
     *
     * @param string $sql    Query SQL dengan COUNT(*)
     * @param array  $params Parameter untuk prepared statement
     * @return int           Jumlah baris
     */
    public function count(string $sql, array $params = []): int
    {
        $stmt = $this->prepare($sql, $params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Menyiapkan dan menjalankan prepared statement.
     * Metode internal yang digunakan oleh metode publik lainnya.
     */
    private function prepare(string $sql, array $params = []): PDOStatement
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log('[Query Error] ' . $e->getMessage() . ' | SQL: ' . $sql);
            throw new RuntimeException('Terjadi kesalahan pada query database.');
        }
    }

    // ============================================================
    // MANAJEMEN TRANSAKSI DATABASE
    // ============================================================

    /** Memulai transaksi database */
    public function beginTransaction(): void
    {
        // Transaksi bersarang (controller + model) dihitung; hanya yang terluar dibuka di PDO
        if ($this->transactionDepth === 0 && !$this->pdo->inTransaction()) {
            $this->pdo->beginTransaction();
        }
        $this->transactionDepth++;
    }

    /** Mengonfirmasi (commit) transaksi database */
    public function commit(): void
    {
        if ($this->transactionDepth > 0) {
            $this->transactionDepth--;
        }
        if ($this->transactionDepth === 0 && $this->pdo->inTransaction()) {
            $this->pdo->commit();
        }
    }

    /** Membatalkan (rollback) transaksi database */
    public function rollback(): void
    {
        // Pembatalan di level mana pun membatalkan seluruh transaksi
        $this->transactionDepth = 0;
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }

    /** Memeriksa apakah transaksi sedang aktif */
    public function inTransaction(): bool
    {
        return $this->pdo->inTransaction();
    }

    // Mencegah kloning instance (Singleton)
    private function __clone() {}
}
