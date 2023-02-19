<?php

namespace HiroTeam\HiroCore\player;

use pocketmine\player\GameMode;

interface BasePlayer {

	public function getXuid(): string;

	public function getName(): string;

	public function getDisplayName(): string;


	///////////////// ECONOMY /////////////////

	public function setMoney(int $amount): void;

	public function addMoney(int $amount): void;

	public function reduceMoney(int $amount): void;

	public function getMoney(): int;


	///////////////// KDR /////////////////

	public function setKills(int $amount): void;

	public function addKills(int $amount = 1): void;

	public function getKills(): int;

	public function setDeaths(int $amount): void;

	public function addDeaths(int $amount = 1): void;

	public function getDeaths(): int;


	///////////////// FACTION /////////////////

	public function setFactionName(string $name): void;

	public function getFactionName(): ?string;

	public function setFactionRank(string $rank): void;

	public function getFactionRank(): ?string;

	public function isInFaction(): bool;


	///////////////// LANG /////////////////

	public function setLang(string $lang): void;

	public function getLang(): string;

	public function sendTranslateMessage(string $key, array $params = []): void;

	public function sendTranslateTip(string $key, array $params = []): void;

	public function translate(string $key, array $params = []): string;

	///////////////// DEFAULTS /////////////////

	public function setGameMode(GameMode $gm): bool;
}