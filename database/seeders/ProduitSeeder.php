<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produit;

class ProduitSeeder extends Seeder
{
    public function run(): void
    {
        $produits = [
            [
                'nom'         => 'Coupe 4 Parfums',
                'description' => 'Une coupe somptueuse avec 4 boules : fraise, menthe chocolat, vanille et cookie dough. Surmontée de chantilly, copeaux de chocolat et une cerise rouge.',
                'prix'        => 3500,
                'image'       => 'coupe-4-parfums.jpg',
                'categorie'   => 'coupe',
                'toppings'    => ['Fraise', 'Menthe choco', 'Vanille', 'Cookie dough', 'Chantilly', 'Cerise'],
                'coup_de_coeur' => true,
            ],
            [
                'nom'         => 'Banana Caramel Royale',
                'description' => 'Un sundae luxueux à la vanille et caramel, nappé de sauce chocolat chaude, garni de noix de pécan et couronné d\'une banane fraîche.',
                'prix'        => 4000,
                'image'       => 'banana-caramel.jpg',
                'categorie'   => 'coupe',
                'toppings'    => ['Vanille', 'Caramel', 'Sauce chocolat', 'Noix de pécan', 'Banane', 'Cerise'],
                'coup_de_coeur' => false,
            ],
            [
                'nom'         => 'Triple Chocolat Intense',
                'description' => 'Trois boules de glace chocolat noir dans une coupe en cristal, nappées de sauce fondante et parsemées de copeaux. Pour les vrais chocophiles.',
                'prix'        => 3200,
                'image'       => 'triple-chocolat.jpg',
                'categorie'   => 'sundae',
                'toppings'    => ['Chocolat noir x3', 'Sauce fondante', 'Copeaux cacao', 'Feuille menthe'],
                'coup_de_coeur' => false,
            ],
            [
                'nom'         => 'Cône Oreo Explosion',
                'description' => 'Un cône gaufré spectaculaire garni de glace vanille et chocolat, entouré de biscuits Oreo entiers, nappé de sauce chocolat.',
                'prix'        => 2800,
                'image'       => 'cone-oreo.jpg',
                'categorie'   => 'cone',
                'toppings'    => ['Glace vanille', 'Glace chocolat', 'Oreo entiers', 'Sauce chocolat'],
                'coup_de_coeur' => true,
            ],
            [
                'nom'         => 'Soft Chocolat Premium',
                'description' => 'La glace soft au chocolat en version premium : une spirale parfaite de crème chocolatée, généreusement parsemée d\'éclats de chocolat noir.',
                'prix'        => 2200,
                'image'       => 'soft-chocolat.jpg',
                'categorie'   => 'cone',
                'toppings'    => ['Soft chocolat', 'Éclats chocolat noir', 'Sauce coulante', 'Cône gaufré'],
                'coup_de_coeur' => false,
            ],
            [
                'nom'         => 'Coupe Chocolat Cerise',
                'description' => 'Une coupe élégante de deux boules de glace chocolat, décorée de chantilly, de miettes de brownie, d\'une gaufrette roulée et d\'une cerise rouge.',
                'prix'        => 3000,
                'image'       => 'coupe-choco-cerise.jpg',
                'categorie'   => 'coupe',
                'toppings'    => ['Chocolat x2', 'Chantilly', 'Miettes brownie', 'Gaufrette', 'Cerise'],
                'coup_de_coeur' => false,
            ],
            [
                'nom'         => 'Sundae Myrtille & Mûre',
                'description' => 'Une verrine raffinée : glace vanille et myrtille mélangées en swirl violet, garnies de myrtilles fraîches et mûres, avec un coulis maison intense.',
                'prix'        => 3500,
                'image'       => 'sundae-myrtille.jpg',
                'categorie'   => 'sundae',
                'toppings'    => ['Glace myrtille', 'Glace vanille', 'Myrtilles fraîches', 'Mûres', 'Coulis violet'],
                'coup_de_coeur' => true,
            ],
            [
                'nom'         => 'Coupe Fraise Passion',
                'description' => 'Une coupe généreuse de glace fraise onctueuse et crème vanille, surmontée de fraises fraîches coupées et d\'un coulis de fraise maison brillant.',
                'prix'        => 3200,
                'image'       => 'coupe-fraise.jpg',
                'categorie'   => 'coupe',
                'toppings'    => ['Glace fraise', 'Glace vanille', 'Fraises fraîches', 'Coulis fraise', 'Chantilly rose'],
                'coup_de_coeur' => false,
            ],
            [
                'nom'         => 'Méga Sundae Tour',
                'description' => 'Le summum de la gourmandise ! Une tour spectaculaire de 8+ boules multicolores nappées de sauce chocolat, noix caramélisées, sprinkles et cerise au sommet.',
                'prix'        => 6500,
                'image'       => 'mega-sundae.jpg',
                'categorie'   => 'special',
                'toppings'    => ['8 boules assorties', 'Sauce chocolat', 'Noix caramélisées', 'Sprinkles', 'Chantilly', 'Cerise'],
                'coup_de_coeur' => true,
            ],
        ];

        foreach ($produits as $p) {
            Produit::create($p);
        }
    }
}
