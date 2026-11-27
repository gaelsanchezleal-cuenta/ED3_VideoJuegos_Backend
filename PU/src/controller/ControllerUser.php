<?php
class ControllerUser extends Controller
{
    private static ?ControllerUser $instance = null;

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new ControllerUser();
        }
        return self::$instance;
    }

    public function __construct()
    {
        $this->repository = new RepositoryUser();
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
        if ($object->getId() < 0) throw new Exception("El id no puede ser negativo");
        if ($object->getName() === "") throw new Exception("El nombre no puede ser vacio");
        if ($object->getPhone() === "") throw new Exception("El telefono no puede ser vacio");
        if ($object->getEmail() === "") throw new Exception("El correo no puede ser vacio");
        if ($object->getPassword() === "") throw new Exception("La contraseña no puede ser vacia");
        return true;
    }

    public function main(): void
    {
        $this->requireAuth();
        $listUser = [];
        $errors = [];
        try {
            $listUser = $this->repository->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/MainUserView.php");
    }

    public function new(): void
    {
        $this->requireAuth();
        $titleDlg = "Agregar informacion de usuario";
        $tipoPassword = "password";
        $objUser = new User();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objUser->setId((int)($_POST["id"] ?? 0));
                $objUser->setName(trim($_POST["name"] ?? ""));
                $objUser->setPhone(trim($_POST["phone"] ?? ""));
                $objUser->setEmail(trim($_POST["email"] ?? ""));
                $objUser->setPassword($_POST["password"] ?? "");

                $this->validate($objUser);

                if ($objUser->getId() == 0) {
                    $passwordSeguro = password_hash($objUser->getPassword(), PASSWORD_DEFAULT);
                    $objUser->setPassword($passwordSeguro);
                }

                $this->repository->save($objUser);
                $this->redirect("./main");
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/dataUserView.php");
    }

    public function edit(): void
    {
        $this->requireAuth();
        $titleDlg = "Editar informacion de usuario";
        $tipoPassword = "hidden";
        $objUser = new User();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $objUser = $this->getRepository()->getById((int)$_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/user/dataUserView.php");
    }

    public function delete(): void
    {
        $this->requireAuth();
        $errors = [];
        try {
            if (!empty($_POST)) {
                $this->getRepository()->delete((int)$_POST["id"]);
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        $this->redirect("./main");
    }

    public function login(): void
    {
        $errors = [];
        $email = "";

        try {
            if (!empty($_POST)) {
                $email = trim($_POST["email"] ?? "");
                $password = $_POST["password"] ?? "";

                $user = $this->getRepository()->getByEmail($email);
                if ($user == null) {
                    throw new Exception("El correo no existe");
                }

                if (!password_verify($password, $user->getPassword())) {
                    throw new Exception("La contraseña es incorrecta");
                }

                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                $_SESSION["userName"] = $user->getName();
                $_SESSION["userEmail"] = $user->getEmail();
                $_SESSION["login"] = 1;

                $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
                $this->redirect("{$base}/");
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }

        require_once("./view/user/loginUserView.php");
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        session_destroy();

        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        $this->redirect("{$base}/");
    }
}