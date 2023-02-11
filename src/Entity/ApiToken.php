<?php

namespace App\Entity;

use App\Repository\ApiTokenRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use SweetSallyBe\Helpers\Entity\AbstractEntity;

#[ORM\Entity(repositoryClass: ApiTokenRepository::class)]
class ApiToken extends AbstractEntity
{
    #[ORM\Column(length: 255)]
    private ?string $token = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $expiresAt = null;

    #[ORM\ManyToOne(inversedBy: 'apiTokens')]
    private ?User $user = null;

    public function __construct(User $user)
    {
        parent::__construct();
        $this->generateToken();
        $this->user = $user;
        $this->setExpiresAt(new \DateTime('+3 year'));
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(string $token): self
    {
        $this->token = $token;

        return $this;
    }

    public function getExpiresAt(): ?\DateTimeInterface
    {
        return $this->expiresAt;
    }

    public function setExpiresAt(\DateTimeInterface $expiresAt): self
    {
        $this->expiresAt = $expiresAt;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;

        return $this;
    }

    private function generateToken(): string
    {
        $this->setToken(bin2hex(random_bytes(64)) . '-' . time());
        return $this->token;
    }
}
