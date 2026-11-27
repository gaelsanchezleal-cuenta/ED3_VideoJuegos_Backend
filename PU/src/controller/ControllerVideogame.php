<?php
class ControllerVideogame extends Controller
{
    private static ?ControllerVideogame $instance = null;
    private RepositoryVideogame $videogameRepository;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new ControllerVideogame();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->videogameRepository = new RepositoryVideogame();
        $this->repository = $this->videogameRepository;
    }

    private function redirect(string $url): void
    {
        if (!headers_sent()) {
            header("Location: {$url}");
            exit();
        }
        echo "<script>window.location.href = '{$url}';</script>";
        exit();
    }

    protected function validate($object): bool
    {
        if ($object->getId() < 0) {
            throw new Exception("El id no puede ser negativo");
        }
        if (trim($object->getTitle()) === "") {
            throw new Exception("El título no puede estar vacío");
        }
        if (trim($object->getPlatform()) === "") {
            throw new Exception("La plataforma no puede estar vacía");
        }
        if (trim($object->getGenre()) === "") {
            throw new Exception("El género no puede estar vacío");
        }
        if ($object->getStock() < 0) {
            throw new Exception("El stock no puede ser negativo");
        }
        if (!is_finite($object->getPrice()) || $object->getPrice() < 0) {
            throw new Exception("El precio debe ser un número no negativo");
        }
        return true;
    }

    public function catalog(): void
    {
        $listVideogame = [];
        $errors = [];
        try {
            $listVideogame = $this->repository->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/videogame/catalogVideogameView.php");
    }

    public function main(): void
    {
        $this->requireAuth();
        $listVideogame = [];
        $errors = [];
        try {
            $listVideogame = $this->repository->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/videogame/MainVideogameView.php");
    }

    public function new(): void
    {
        $this->requireAuth();
        $titleDlg = "Agregar videojuego";
        $objVideogame = new Videogame();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $this->populateFromPost($objVideogame);
                if ($objVideogame->getId() !== 0) {
                    throw new Exception("Un videojuego nuevo debe tener id 0");
                }
                $this->validate($objVideogame);
                if (!$this->videogameRepository->create($objVideogame)) {
                    throw new Exception("No se pudo guardar el videojuego");
                }
                $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
                $this->redirect("{$base}/inventario/main");
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }

        require_once("./view/videogame/dataVideogameView.php");
    }

    public function edit(): void
    {
        $this->requireAuth();
        $titleDlg = "Editar videojuego";
        $objVideogame = new Videogame();
        $errors = [];

        try {
            if (array_key_exists("title", $_POST)) {
                $this->populateFromPost($objVideogame);
                $this->validate($objVideogame);
                if (!$this->videogameRepository->update($objVideogame)) {
                    throw new Exception("No se pudo actualizar el videojuego");
                }
                $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
                $this->redirect("{$base}/inventario/main");
            }

            if (isset($_POST["id"])) {
                $id = filter_var($_POST["id"], FILTER_VALIDATE_INT);
                if ($id === false || $id < 0) {
                    throw new Exception("El id debe ser un entero no negativo");
                }
                $objVideogame = $this->videogameRepository->findById($id);
                if ($objVideogame === null) {
                    throw new Exception("No se encontró el videojuego solicitado");
                }
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }

        require_once("./view/videogame/dataVideogameView.php");
    }

    public function delete(): void
    {
        $this->requireAuth();
        $errors = [];

        try {
            $id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
            if ($id === false || $id === null || $id < 0) {
                throw new Exception("El id debe ser un entero no negativo");
            }
            if (!$this->getRepository()->delete($id)) {
                throw new Exception("No se pudo eliminar el videojuego");
            }
            $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
            $this->redirect("{$base}/inventario/main");
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }

        $listVideogame = [];
        try {
            $listVideogame = $this->repository->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/videogame/MainVideogameView.php");
    }

    private function populateFromPost(Videogame $object): void
    {
        $id = filter_var($_POST["id"] ?? "0", FILTER_VALIDATE_INT);
        $stock = filter_var($_POST["stock"] ?? null, FILTER_VALIDATE_INT);
        $price = $_POST["price"] ?? null;

        if ($id === false) {
            throw new Exception("El id debe ser un entero");
        }
        if ($stock === false || $stock === null) {
            throw new Exception("El stock debe ser un entero");
        }
        if (!is_scalar($price) || !is_numeric((string)$price) || !is_finite((float)$price)) {
            throw new Exception("El precio debe ser numérico");
        }

        foreach (["title", "platform", "genre"] as $field) {
            if (!isset($_POST[$field]) || !is_scalar($_POST[$field])) {
                throw new Exception("El campo {$field} es obligatorio");
            }
        }

        $object->setId($id);
        $object->setTitle(trim((string)$_POST["title"]));
        $object->setPlatform(trim((string)$_POST["platform"]));
        $object->setGenre(trim((string)$_POST["genre"]));
        $object->setStock($stock);
        $object->setPrice((float)$price);
    }
}