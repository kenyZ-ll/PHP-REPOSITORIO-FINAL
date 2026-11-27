<?php
require_once __DIR__ . "/Producto.php";
require_once __DIR__ . "/../config.php";

/*
 * Acceso a datos con BD ProductosDB y patrón Singleton.
 * Un único objeto para la clase.
 * Las columnas de la tabla (CODIGO, NOMBRE...) se renombran con alias
 * en minúsculas para que FETCH_CLASS las asigne a la clase Producto.
 */
class AccesoDatos
{
    private static $modelo = null;
    private $dbh = null;

    private const CAMPOS = "CODIGO AS codigo, NOMBRE AS nombre, STOCK AS stock, STOCK_MIN AS stock_min, PRECIO AS precio";

    public static function getModelo()
    {
        if (self::$modelo == null) {
            self::$modelo = new AccesoDatos();
        }
        return self::$modelo;
    }

    // Constructor privado (patrón Singleton)
    private function __construct()
    {
        try {
            $dsn = "mysql:host=" . SERVER_DB . ";dbname=" . DATABASE . ";charset=utf8mb4";
            $this->dbh = new PDO($dsn, DB_USER, DB_PASSWD);
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Error de conexión " . $e->getMessage();
            exit();
        }
    }

    // Cierro la conexión
    public static function closeModelo()
    {
        if (self::$modelo != null) {
            self::$modelo->dbh = null;
            self::$modelo = null;
        }
    }

    // Devuelve un array de objetos Producto
    public function getProductos(): array
    {
        $tprod = [];
        $stmt = $this->dbh->prepare("SELECT " . self::CAMPOS . " FROM Productos ORDER BY CODIGO");
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Producto');
        if ($stmt->execute()) {
            while ($prod = $stmt->fetch()) {
                $tprod[] = $prod;
            }
        }
        return $tprod;
    }

    // Devuelve un producto o false
    public function getProducto(int $codigo)
    {
        $prod = false;
        $stmt = $this->dbh->prepare("SELECT " . self::CAMPOS . " FROM Productos WHERE CODIGO = :codigo");
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Producto');
        $stmt->bindValue(':codigo', $codigo, PDO::PARAM_INT);
        if ($stmt->execute()) {
            if ($obj = $stmt->fetch()) {
                $prod = $obj;
            }
        }
        return $prod;
    }

    // UPDATE
    public function modProducto($prod): bool
    {
        $stmt = $this->dbh->prepare(
            "UPDATE Productos SET NOMBRE = :nombre, STOCK = :stock, STOCK_MIN = :stock_min, PRECIO = :precio
             WHERE CODIGO = :codigo"
        );
        $stmt->bindValue(':codigo', $prod->codigo, PDO::PARAM_INT);
        $stmt->bindValue(':nombre', $prod->nombre);
        $stmt->bindValue(':stock', $prod->stock, PDO::PARAM_INT);
        $stmt->bindValue(':stock_min', $prod->stock_min, PDO::PARAM_INT);
        $stmt->bindValue(':precio', $prod->precio);
        $stmt->execute();
        // rowCount es 0 si no se cambió ningún dato, por eso se acepta >= 0
        return $stmt->rowCount() >= 0;
    }

    // INSERT
    public function addProducto($prod): bool
    {
        $stmt = $this->dbh->prepare(
            "INSERT INTO Productos (CODIGO, NOMBRE, STOCK, STOCK_MIN, PRECIO) VALUES (?,?,?,?,?)"
        );
        $stmt->execute([$prod->codigo, $prod->nombre, $prod->stock, $prod->stock_min, $prod->precio]);
        return $stmt->rowCount() == 1;
    }

    // DELETE
    public function borrarProducto(int $codigo): bool
    {
        $stmt = $this->dbh->prepare("DELETE FROM Productos WHERE CODIGO = :codigo");
        $stmt->bindValue(':codigo', $codigo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() == 1;
    }

    // Evito que se pueda clonar el objeto (SINGLETON)
    public function __clone()
    {
        trigger_error('La clonación no está permitida', E_USER_ERROR);
    }
}
