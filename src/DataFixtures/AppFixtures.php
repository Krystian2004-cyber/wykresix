<?php

namespace App\DataFixtures;

use App\Entity\Observation;
use App\Entity\User;
use App\Entity\Variable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public const PASSWORD = 'haslo123';

    /** name, unit, base value, max deviation */
    private const VARIABLES = [
        ['Waga', 'kg', 75, 2],
        ['Temperatura', '°C', 36.6, 0.5],
        ['Sen', 'h', 7, 1.5],
    ];

    private const DAYS = 90;

    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        mt_srand(42);

        foreach (['jan@example.com', 'anna@example.com'] as $email) {
            $user = (new User())
                ->setEmail($email)
                ->setRegisteredAt(new \DateTimeImmutable('today -100 days'));
            $user->setPassword($this->passwordHasher->hashPassword($user, self::PASSWORD));
            $manager->persist($user);

            foreach (self::VARIABLES as [$name, $unit, $base, $deviation]) {
                $variable = (new Variable())->setName($name)->setUnit($unit);
                $user->addVariable($variable);
                $manager->persist($variable);

                for ($day = self::DAYS - 1; $day >= 0; --$day) {
                    $observation = (new Observation())
                        ->setDate(new \DateTimeImmutable("today -$day days"))
                        ->setValue(round($base + mt_rand(-100, 100) / 100 * $deviation, 1));
                    $variable->addObservation($observation);
                    $manager->persist($observation);
                }
            }
        }

        $manager->flush();
    }
}
