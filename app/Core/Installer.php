<?php

namespace App\Core;

use App\Models\Category;
use App\Repositories\CategoryRepository;
use App\Repositories\ItemRepository;
use App\Repositories\UserRepository;
use PDO;
use PDOException;

/**
 * Creates the tables from database/schema.sql and inserts starter data.
 * Safe to run on every deploy: tables use IF NOT EXISTS and seeding only happens once.
 */
final class Installer
{
    public function __construct(private PDO $pdo)
    {
    }

    /** Try to create the database itself (works locally, silently skipped on hosts that forbid it). */
    public static function ensureDatabaseExists(array $config): void
    {
        $name = preg_replace('/[^A-Za-z0-9_]/', '', (string) $config['database']);

        try {
            Database::createPdo($config, false)
                ->exec("CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        } catch (PDOException) {
            // No permission or no server yet - the real connection attempt will report the problem.
        }
    }

    public function createSchema(bool $fresh = false): void
    {
        if ($fresh) {
            $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
            foreach (['order_items', 'orders', 'items', 'categories', 'users'] as $table) {
                $this->pdo->exec("DROP TABLE IF EXISTS `{$table}`");
            }
            $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
        }

        $sql = file_get_contents(database_path('schema.sql'));
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
            $this->pdo->exec($statement);
        }
    }

    /** @return array{categories:int, demo:bool} */
    public function seed(bool $withDemoData = true): array
    {
        $categories = new CategoryRepository($this->pdo);
        $users      = new UserRepository($this->pdo);
        $items      = new ItemRepository($this->pdo);

        $addedCategories = 0;
        if ($categories->count() === 0) {
            foreach (self::CATEGORIES as $name => $slug) {
                $categories->create($name, $slug);
                $addedCategories++;
            }
        }

        $demo = false;
        if ($withDemoData && $users->count() === 0) {
            $this->seedDemo($users, $items, $categories);
            $demo = true;
        }

        return ['categories' => $addedCategories, 'demo' => $demo];
    }

    private function seedDemo(UserRepository $users, ItemRepository $items, CategoryRepository $categories): void
    {
        $maria = $users->create('Maria Santos', 'demo@pawmart.test', password_hash('Password123', PASSWORD_DEFAULT));
        $juan  = $users->create('Juan dela Cruz', 'juan@pawmart.test', password_hash('Password123', PASSWORD_DEFAULT));

        $slugToId = [];
        /** @var Category $c */
        foreach ($categories->all() as $c) {
            $slugToId[$c->getSlug()] = $c->getId();
        }

        foreach (self::DEMO_ITEMS as [$owner, $slug, $name, $description, $price, $stock]) {
            $items->create([
                'user_id'     => $owner === 'maria' ? $maria : $juan,
                'category_id' => $slugToId[$slug],
                'name'        => $name,
                'description' => $description,
                'price'       => $price,
                'stock'       => $stock,
                'image'       => null,
                'status'      => 'available',
            ]);
        }
    }

    private const CATEGORIES = [
        'Dogs'                => 'dogs',
        'Cats'                => 'cats',
        'Fish & Aquatics'     => 'fish-aquatics',
        'Birds'               => 'birds',
        'Small Pets'          => 'small-pets',
        'Health & Grooming'   => 'health-grooming',
    ];

    /** owner, category slug, name, description, price (PHP), stock */
    private const DEMO_ITEMS = [
        ['maria', 'dogs', 'Chicken & Rice Dry Dog Food 5kg', 'Complete adult dog food with real chicken, brown rice and added omega-3 for a shiny coat. Resealable bag keeps kibble crunchy.', 1450.00, 25],
        ['maria', 'dogs', 'Rubber Chew Bone - Large', 'Tough natural-rubber chew toy that helps clean teeth and keeps strong chewers busy. Dishwasher safe.', 320.00, 40],
        ['juan',  'dogs', 'Adjustable Reflective Dog Leash 1.5m', 'Padded handle, reflective stitching for night walks, and a rust-proof clip. Fits small to medium dogs.', 289.00, 30],
        ['maria', 'dogs', 'Orthopedic Pet Bed - Medium', 'Memory-foam base with a washable cover. Gentle support for senior dogs and joint-sore pups.', 1899.00, 8],
        ['maria', 'cats', 'Tuna Flavour Cat Food 1.2kg', 'Balanced dry food for adult cats with taurine for eye and heart health. Cats go wild for it.', 680.00, 35],
        ['juan',  'cats', 'Clumping Cat Litter 10L', 'Low-dust, fast-clumping, odour-locking litter. Gentle on paws and easy to scoop.', 420.00, 50],
        ['juan',  'cats', 'Tall Cat Scratching Post', 'Sisal-wrapped 60cm post with a plush perch on top. Sturdy base that will not wobble.', 990.00, 12],
        ['maria', 'fish-aquatics', 'Tropical Fish Flakes 100g', 'Colour-enhancing flakes for guppies, tetras and other community fish. Floats for easy feeding.', 150.00, 60],
        ['juan',  'fish-aquatics', 'Mini Aquarium Air Pump', 'Whisper-quiet pump for tanks up to 60L. Includes tubing and an air stone.', 540.00, 15],
        ['maria', 'birds', 'Premium Parakeet Seed Mix 1kg', 'A varied seed blend with millet and dried fruit pieces. Fortified with vitamins for bright plumage.', 260.00, 28],
        ['juan',  'birds', 'Natural Wood Bird Perch Set', 'Set of 3 textured perches in different diameters to keep little feet strong.', 210.00, 20],
        ['maria', 'small-pets', 'Timothy Hay for Rabbits 500g', 'Fresh, fibre-rich timothy hay for rabbits, guinea pigs and chinchillas. Supports healthy digestion.', 175.00, 45],
        ['juan',  'small-pets', 'Silent Hamster Exercise Wheel', 'Whisper-quiet 20cm wheel with a solid running surface that protects tiny feet.', 380.00, 18],
        ['maria', 'health-grooming', 'Oatmeal Pet Shampoo 500ml', 'Soothing, soap-free shampoo for sensitive skin. Safe for dogs and cats, with a mild coconut scent.', 345.00, 32],
        ['juan',  'health-grooming', 'Slicker Brush for Long Coats', 'Self-cleaning brush with fine bent bristles that glide through tangles and loose fur.', 275.00, 22],
    ];
}
