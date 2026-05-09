<?php

declare(strict_types=1);

namespace User\Entity;

use Doctrine\ORM\Mapping as ORM;
use Structure\Entity\Structure;

#[ORM\Entity]
#[ORM\Table(name: 'users_structures')]
class UserStructure
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: 'integer')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'User\Entity\User', inversedBy: 'userStructures')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $user;

    #[ORM\ManyToOne(targetEntity: 'Structure\Entity\Structure', inversedBy: 'userStructures')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Structure $structure;

    #[ORM\Column(type: 'string', length: 50)]
    private string $role = 'member'; // admin | member

    #[ORM\Column(type: 'datetime')]
    private \DateTimeInterface $joinedAt;

    public function __construct()
    {
        $this->joinedAt = new \DateTime();
    }

    public function getId(): int
    {
        return $this->id;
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

    public function getStructure(): Structure
    {
        return $this->structure;
    }

    public function setStructure(Structure $structure): self
    {
        $this->structure = $structure;
        return $this;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function setRole(string $role): self
    {
        $this->role = $role;
        return $this;
    }

    public function getJoinedAt(): \DateTimeInterface
    {
        return $this->joinedAt;
    }
}
