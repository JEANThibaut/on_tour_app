<?php

declare(strict_types=1);

namespace Tour\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'tour_teams')]
class TourTeam
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'Tour\Entity\Tour', inversedBy: 'tourTeams')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Tour $tour;

    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    #[ORM\Column(type: 'string', length: 7, nullable: true)]
    private ?string $color = null; // hex color like #FF5733

    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $createdAt;

    #[ORM\OneToMany(mappedBy: 'tourTeam', targetEntity: 'Tour\Entity\TourTeamMember', cascade: ['persist', 'remove'])]
    private Collection $tourTeamMembers;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
        $this->tourTeamMembers = new ArrayCollection();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTour(): Tour
    {
        return $this->tour;
    }

    public function setTour(Tour $tour): self
    {
        $this->tour = $tour;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(?string $color): self
    {
        $this->color = $color;
        return $this;
    }

    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }

    public function getTourTeamMembers(): Collection
    {
        return $this->tourTeamMembers;
    }
}
