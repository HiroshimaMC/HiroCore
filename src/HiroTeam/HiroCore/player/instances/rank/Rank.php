<?php

namespace HiroTeam\HiroCore\player\instances\rank;

use HiroTeam\HiroCore\api\FactionAPI;
use HiroTeam\HiroCore\api\TranslateAPI;
use HiroTeam\HiroCore\player\HiPlayer;

class Rank {

	/**
	 * @param HiPlayer $player
	 * @param string $name
	 * @param string $nameFormat
	 * @param string $chatFormat
	 * @param array $permissions
	 * @param int|null $homesLimit
	 * @param int|null $rtpCooldown
	 */
	public function __construct(
		private HiPlayer $player,
		private string   $name,
		private string   $nameFormat,
		private string   $chatFormat,
		private array    $permissions,
		private ?int     $homesLimit,
		private ?int     $rtpCooldown
	) {
	}

	/**
	 * @return string
	 */
	public function getName(): string {
		return $this->name;
	}

	/**
	 * @return string[]
	 */
	public function getPermissions(): array {
		return $this->permissions;
	}

	/**
	 * @return null|int
	 */
	public function getHomesLimit(): ?int {
		return $this->homesLimit;
	}

	/**
	 * @return int|null
	 */
	public function getRtpCooldown(): ?int {
		return $this->rtpCooldown;
	}

	/**
	 * @return string
	 */
	public function getNameFormat(): string {
		$rankName = TranslateAPI::getTranslation($this->player->getLang(), "RANK_" . $this->name);
		return str_replace(
			["{rank}", "{line}", "{name}", "{fac_rank}", "{fac_name}", "{device}"],
			[$rankName, "\n", $this->player->getName(), $this->player->isInFaction() ? FactionAPI::rankToStars($this->player->getFactionRank()) : "", $this->player->isInFaction() ? $this->player->getFactionName() : "...", $this->player->getDevice()],
			$this->nameFormat
		);
	}

	/**
	 * @param string $message
	 * @return string
	 */
	public function getChatFormat(string $message): string {
		$rankName = TranslateAPI::getTranslation($this->player->getLang(), "RANK_" . $this->name);
		return str_replace(
			["{rank}", "{line}", "{name}", "{msg}", "{fac_rank}", "{fac_name}"],
			[$rankName, "\n", $this->player->getName(), $message, $this->player->isInFaction() ? FactionAPI::rankToStars($this->player->getFactionRank()) : "", $this->player->isInFaction() ? $this->player->getFactionName() : "..."],
			$this->chatFormat
		);
	}
}