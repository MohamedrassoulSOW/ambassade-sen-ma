<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\Appointment;
use App\Entity\AppointmentReason;
use App\Entity\TimeSlot;
use App\Exception\SlotUnavailableException;
use App\Service\AppointmentBooker;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class AppointmentBookerTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->entityManager->getConfiguration()->setUseSchemaEditorApi(true);
        $tool = new SchemaTool($this->entityManager);
        $metadata = $this->entityManager->getMetadataFactory()->getAllMetadata();
        $tool->dropSchema($metadata);
        $tool->createSchema($metadata);
    }

    public function testASlotCannotBeBookedTwice(): void
    {
        $reason = new AppointmentReason();
        $reason->setName('Passeport');
        $reason->setSlug('passeport');
        $reason->setDescription('Dépôt');
        $reason->setInstructions('Apporter une pièce d’identité.');
        $reason->setDocumentsToBring('Pièce d’identité');

        $slot = new TimeSlot();
        $slot->setStartsAt(new \DateTimeImmutable('+3 days 09:00'));
        $slot->setEndsAt(new \DateTimeImmutable('+3 days 09:30'));
        $this->entityManager->persist($reason);
        $this->entityManager->persist($slot);
        $this->entityManager->flush();

        $booker = self::getContainer()->get(AppointmentBooker::class);
        $booker->book($this->appointment($reason, $slot, 'awa@example.com'));

        $this->expectException(SlotUnavailableException::class);
        $booker->book($this->appointment($reason, $slot, 'moussa@example.com'));
    }

    private function appointment(AppointmentReason $reason, TimeSlot $slot, string $email): Appointment
    {
        $appointment = new Appointment();
        $appointment->setReason($reason);
        $appointment->setSlot($slot);
        $appointment->setFirstName('Awa');
        $appointment->setLastName('Diop');
        $appointment->setEmail($email);
        $appointment->setPhone('+212600000000');
        $appointment->setPrivacyAccepted(true);

        return $appointment;
    }
}
