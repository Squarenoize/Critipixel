<?php

namespace App\Doctrine\DataFixtures;

use App\Model\Entity\Tag;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class TagFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Game genres
        $tags = ['Action', 'Sport', 'Adventure', 'RPG', 'Simulation', 'Strategy', 'Puzzle', 'Shooter', 'Fighting', 'Racing'];
        // Créer 2 tags supplémentaires spécifiques pour les tests de filtrage
        $tags[] = 'TestFilteringTagNoGame';
        $tags[] = 'TestFilteringTagOn3Games';

        foreach ($tags as $tagName) {
            $tag = new Tag();
            $tag->setName($tagName);
            $manager->persist($tag);
        }

        $manager->flush();
    }
}
