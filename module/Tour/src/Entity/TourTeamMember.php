<?php

declare(strict_types=1);

namespace Tour\Entity;

use Doctrine\ORM\Mapping as ORM;
use User\Entity\User;

#[ORM\Entity]
#[ORM\Table(name: 'tour_team_members')]
class TourTeamMember
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'Tour\Entity\TourTeam', inversedBy: 'tourTeamMembers')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private TourTeam $tourTeam;

    #[ORM\ManyToOne(targetEntity: 'User\Entity\User')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $user;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $role = null; // libre : "guitariste", "sonorisateur", "chauffeur"...

    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $addedAt;

    public function __construct()
    {
        $this->addedAt = new \DateTime();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTourTeam(): TourTeam
    {
        return $this->tourTeam;
    }

    public function setTourTeam(TourTeam $tourTeam): self
    {
        $this->tourTeam = $tourTeam;
        return $this;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        return $this;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(?string $role): self
    {
        $this->role = $role;
        return $this;
    }

    public function getAddedAt(): \DateTimeInterface
    {
        return $this->addedAt;
    }
}
