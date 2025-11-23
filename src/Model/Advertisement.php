<?php
namespace App\Model;

use App\Service\Config;

class Advertisement
{
    private ?int $id = null;
    private ?string $title = null;
    private ?string $description = null;
    private ?string $url = null;
    private ?string $imageUrl = null;
    private ?int $active = 1;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): Advertisement
    {
        $this->id = $id;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): Advertisement
    {
        $this->title = $title;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): Advertisement
    {
        $this->description = $description;

        return $this;
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    public function setUrl(?string $url): Advertisement
    {
        $this->url = $url;

        return $this;
    }

    public function getImageUrl(): ?string
    {
        return $this->imageUrl;
    }

    public function setImageUrl(?string $imageUrl): Advertisement
    {
        $this->imageUrl = $imageUrl;

        return $this;
    }

    public function getActive(): ?int
    {
        return $this->active;
    }

    public function setActive(?int $active): Advertisement
    {
        $this->active = $active;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->active === 1;
    }

    public static function fromArray($array): Advertisement
    {
        $advertisement = new self();
        $advertisement->fill($array);

        return $advertisement;
    }

    public function fill($array): Advertisement
    {
        if (isset($array['id']) && ! $this->getId()) {
            $this->setId($array['id']);
        }
        if (isset($array['title'])) {
            $this->setTitle($array['title']);
        }
        if (isset($array['description'])) {
            $this->setDescription($array['description']);
        }
        if (isset($array['url'])) {
            $this->setUrl($array['url']);
        }
        if (isset($array['image_url'])) {
            $this->setImageUrl($array['image_url']);
        }
        if (isset($array['active'])) {
            $this->setActive((int)$array['active']);
        }

        return $this;
    }

    public static function findAll(): array
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = 'SELECT * FROM advertisement ORDER BY id DESC';
        $statement = $pdo->prepare($sql);
        $statement->execute();

        $advertisements = [];
        $advertisementsArray = $statement->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($advertisementsArray as $advertisementArray) {
            $advertisements[] = self::fromArray($advertisementArray);
        }

        return $advertisements;
    }

    public static function findActive(): array
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = 'SELECT * FROM advertisement WHERE active = 1 ORDER BY id DESC';
        $statement = $pdo->prepare($sql);
        $statement->execute();

        $advertisements = [];
        $advertisementsArray = $statement->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($advertisementsArray as $advertisementArray) {
            $advertisements[] = self::fromArray($advertisementArray);
        }

        return $advertisements;
    }

    public static function find($id): ?Advertisement
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = 'SELECT * FROM advertisement WHERE id = :id';
        $statement = $pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        $advertisementArray = $statement->fetch(\PDO::FETCH_ASSOC);
        if (! $advertisementArray) {
            return null;
        }
        $advertisement = Advertisement::fromArray($advertisementArray);

        return $advertisement;
    }

    public function save(): void
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        if (! $this->getId()) {
            $sql = "INSERT INTO advertisement (title, description, url, image_url, active) VALUES (:title, :description, :url, :image_url, :active)";
            $statement = $pdo->prepare($sql);
            $statement->execute([
                'title' => $this->getTitle(),
                'description' => $this->getDescription(),
                'url' => $this->getUrl(),
                'image_url' => $this->getImageUrl(),
                'active' => $this->getActive(),
            ]);

            $this->setId($pdo->lastInsertId());
        } else {
            $sql = "UPDATE advertisement SET title = :title, description = :description, url = :url, image_url = :image_url, active = :active WHERE id = :id";
            $statement = $pdo->prepare($sql);
            $statement->execute([
                ':title' => $this->getTitle(),
                ':description' => $this->getDescription(),
                ':url' => $this->getUrl(),
                ':image_url' => $this->getImageUrl(),
                ':active' => $this->getActive(),
                ':id' => $this->getId(),
            ]);
        }
    }

    public function delete(): void
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = "DELETE FROM advertisement WHERE id = :id";
        $statement = $pdo->prepare($sql);
        $statement->execute([
            ':id' => $this->getId(),
        ]);

        $this->setId(null);
        $this->setTitle(null);
        $this->setDescription(null);
        $this->setUrl(null);
        $this->setImageUrl(null);
        $this->setActive(null);
    }
}

