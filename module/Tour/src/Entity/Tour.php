<?php

declare(strict_types=1);

namespace Tour\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Structure\Entity\Structure;

#[ORM\Entity]
#[ORM\Table(name: 'tours')]
class Tour
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'Structure\Entity\Structure')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Structure $structure;

    #[ORM\Column(type: 'string', length: 255)]
    private string $name;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $startDate = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $endDate = null;

    #[ORM\Column(type: 'string', length: 50, options: ['default' => 'planned'])]
    private string $status = 'planned'; // planned | ongoing | completed | cancelled

    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $createdAt;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $updatedAt = null;

    #[ORM\OneToMany(mappedBy: 'tour', targetEntity: 'Tour\Entity\TourTeam', cascade: ['persist', 'remove'])]
    private Collection $tourTeams;

    #[ORM\OneToMany(mappedBy: 'tour', targetEntity: 'Tour\Entity\TourMember', cascade: ['persist', 'remove'])]
    private Collection $tourMembers;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
        $this->tourTeams = new ArrayCollection();
        $this->tourMembers = new ArrayCollection();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getStructure(): Structure
    {
        return $this->structure;
    }

    public function setStructure(Structure $structure): self
    {
        $this->structure = $structure;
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }

    public function getStartDate(): ?\DateTimeInterface
    {
        return $this->startDate;
    }

    public function setStartDate(?\DateTimeInterface $startDate): self
    {
        $this->startDate = $startDate;
        return $this;
    }

    public function getEndDate(): ?\DateTimeInterface
    {
        return $this->endDate;
    }

    public function setEndDate(?\DateTimeInterface $endDate): self
    {
        $this->endDate = $endDate;
        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeInterface $updatedAt): self
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    public function getTourTeams(): Collection
    {
        return $this->tourTeams;
    }

    public function getTourMembers(): Collection
    {
        return $this->tourMembers;
    }
}
