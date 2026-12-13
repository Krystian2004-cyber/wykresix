<?php

namespace App\Tests\Entity;

use App\Entity\Observation;
use App\Entity\User;
use App\Entity\Variable;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class CascadeDeleteTest extends KernelTestCase
{
    private EntityManagerInterface $em;

    protected function setUp(): void
    {
        $this->em = self::getContainer()->get(EntityManagerInterface::class);

        $schemaTool = new SchemaTool($this->em);
        $metadata = $this->em->getMetadataFactory()->getAllMetadata();
        $schemaTool->dropSchema($metadata);
        $schemaTool->createSchema($metadata);
    }

    public function testRemovingUserWithOrmRemovesVariablesAndObservations(): void
    {
        $user = $this->createUserWithData();

        $this->em->remove($user);
        $this->em->flush();

        $this->assertNoVariablesAndObservations();
    }

    public function testDeletingUserInDatabaseRemovesVariablesAndObservations(): void
    {
        $this->createUserWithData();
        $this->em->clear();

        $this->em->getConnection()->executeStatement('DELETE FROM user');

        $this->assertNoVariablesAndObservations();
    }

    private function createUserWithData(): User
    {
        $user = (new User())
            ->setEmail('test@example.com')
            ->setPassword('x')
            ->setRegisteredAt(new \DateTimeImmutable());

        $variable = (new Variable())->setName('Waga')->setUnit('kg');
        $user->addVariable($variable);

        $observation = (new Observation())
            ->setValue(70.5)
            ->setDate(new \DateTimeImmutable('2026-12-01'));
        $variable->addObservation($observation);

        $this->em->persist($user);
        $this->em->persist($variable);
        $this->em->persist($observation);
        $this->em->flush();

        return $user;
    }

    private function assertNoVariablesAndObservations(): void
    {
        $this->assertSame(0, $this->em->getRepository(Variable::class)->count());
        $this->assertSame(0, $this->em->getRepository(Observation::class)->count());
    }
}
