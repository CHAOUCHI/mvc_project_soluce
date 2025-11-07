<?php
class ProductModel
{

    private PDO $pdo;
    private PDOStatement $getProducts;
    private PDOStatement $getProduct;
    private PDOStatement $addProduct;
    private PDOStatement $delProduct;
    private PDOStatement $editProduct;

    function __construct()
    {
        $this->pdo = new PDO("mysql:host=bdd;dbname=app-database", "root", "root");
        $this->getProducts = $this->pdo->prepare("SELECT * FROM Produit LIMIT :limit");

        // SELECT WHERE id
        $this->getProduct = $this->pdo->prepare("SELECT * FROM Produit WHERE id = :id");
        $this->addProduct = $this->pdo->prepare("INSERT INTO Produit (name,price,image) VALUES (:name,:price,:image)");
        $this->delProduct = $this->pdo->prepare("DELETE FROM Produit WHERE id = :id");
        $this->editProduct = $this->pdo->prepare("UPDATE Produit SET name = :name, price = :price, image = :image WHERE id = :id");
    }

    public function getAll(int $limit = 50): array
    {
        $this->getProducts->bindValue("limit", $limit, PDO::PARAM_INT);
        $this->getProducts->execute();
        $rawProducts = $this->getProducts->fetchAll(PDO::FETCH_ASSOC);

        $products = [];

        foreach ($rawProducts as $rawProduct) {
            $products[] = new ProductEntity(
                $rawProduct["name"],
                $rawProduct["price"],
                $rawProduct["image"],
                $rawProduct["id"]
            );
        }
        return $products;
    }

    // Exerices :
    public function get(int $id): ProductEntity | NULL
    {
        // bindValue id ====> $id
        $this->getProduct->bindValue("id", $id);
        // execute
        $this->getProduct->execute();

        // fetc resultat
        $rawProduct = $this->getProduct->fetch(PDO::FETCH_ASSOC);
        if(!$rawProduct){
            return NULL;
        }
        // formater une Entité
        $productEntity = new ProductEntity(
            $rawProduct["name"],
            $rawProduct["price"],
            $rawProduct["image"],
            $rawProduct["id"]
        );

        // return
        return $productEntity;
    }

    public function add(string $name, float $price, string $image): void
    {
        $this->addProduct->bindValue("name", $name);
        $this->addProduct->bindValue("price", $price,PDO::PARAM_INT);
        $this->addProduct->bindValue("image", $image);

        $this->addProduct->execute();
    }

    public function del(int $id): void {

        $this->delProduct->bindValue("id", $id);
        $this->delProduct->execute();
    }

    public function edit(
        int $id,
        string $name = NULL,
        float $price = NULL,
        string $image = NULL
    ): ProductEntity | NULL {
        // Si il existe
        $originalProduct = $this->get($id);
        if($originalProduct == NULL){
            return NULL;
        }

        // je le modifie UPDATE
        $this->editProduct->bindValue("id",$id);
        $this->editProduct->bindValue("name",$name ?? $originalProduct->getName());
        $this->editProduct->bindValue("price",$price ?? $originalProduct->getPrice());
        $this->editProduct->bindValue("image",$image ?? $originalProduct->getImage());

        $this->editProduct->execute();

        // Je fournis la nouvelle valeur
        return $this->get($id);
    }
}
class ProductEntity
{
    // Champs SQL
    private $name;
    private $price;
    private $image;
    private $id;

    // Logique métier
    private const NAME_MIN_LENGTH = 3;
    private const PRICE_MIN = 0;
    private const DEFAULT_IMG_URL = "/public/images/default.png";

    function __construct(string $name, float $price, string $image, int $id = NULL)
    {
        $this->setName($name);
        $this->setPrice($price);
        $this->setImage($image);
        $this->id = $id;
    }


    // Setters
    public function setName(string $name)
    {
        if (strlen($name) < $this::NAME_MIN_LENGTH) {
            throw new Error("Name is too short minimum 
            length is " . $this::NAME_MIN_LENGTH);
        }
        $this->name = $name;
    }
    public function setPrice(float $price)
    {
        if ($price < 0) {
            throw new Error("Price is too short minimum price is " . $this::PRICE_MIN);
        }
        $this->price = $price;
    }
    public function setImage(string $image)
    {
        if (strlen($image) <= 0) {
            $this->image = $this::DEFAULT_IMG_URL;
        }
        $this->image = $image;
    }

    // Getters
    public function getName(): string
    {
        return $this->name;
    }
    public function getPrice(): float
    {
        return $this->price;
    }
    public function getImage(): string
    {
        return $this->image;
    }
    public function getId(): int
    {
        return $this->id;
    }
}
