<?php

namespace App\DataFixtures;

use App\Factory\AuthorFactory;
use App\Factory\BookFactory;
use App\Factory\CommentFactory;
use App\Factory\EditorFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        AuthorFactory::createMany(20);
        EditorFactory::createMany(22);
        UserFactory::createMany(12);
        BookFactory::createMany(90);
        CommentFactory::createMany(200);

//        $manager->flush();
    }
}
