<?php

namespace HiroTeam\HiroCore\api;

use pocketmine\world\Position;
use pocketmine\promise\{Promise, PromiseResolver};
use pocketmine\Server;
use HiroTeam\HiroCore\commands\faction\subcommands\FTopCommand;
use HiroTeam\HiroCore\player\instances\faction\FHome;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\tasks\async\mysql\{FindManyMysql, FindOneMysql, SubmitQueryMysql};
use HiroTeam\HiroCore\tasks\async\sqlite\{FindManySqlite, SubmitQuerySqlite};
use HiroTeam\HiroCore\utils\Format;

class FactionAPI {

	public const DEFAULT_POWER = 1000;
	public const MAX_PLAYERS = 5;
	public const MAX_HOME = 1;
	public const MAX_CLAIMS = 1;

	public const RANK_MEMBER = "MEMBER";
	public const RANK_OFFICER = "OFFICER";
	public const RANK_LEADER = "LEADER";

	public const INVITATION_TIMEOUT = 30;

	/** @var array<string, FHome[]> */
	private static array $homes = [];

	private static array $invitations = [];

	public static array $chats = [];

	private static array $claims = [];

	public static array $border = [];

	public static array $border_colors = ["Wilderness" => [255, 0, 180], "Own-Faction" => [0, 255, 0], "Allies" => [255, 255, 0], "Enemies" => [255, 0, 0]];

	public static function init(): void {
		new FindManySqlite("SELECT * FROM factions_claims", function (?array $claims) {
			$claims = $claims ?? [];
			foreach ($claims as $claim) self::$claims[] = [
				"world" => $claim["world"],
				"chunkX" => $claim["chunkX"],
				"chunkZ" => $claim["chunkZ"],
				"factionName" => $claim["faction"],
			];
		});

		new FindManySqlite("SELECT * FROM factions_homes", function (?array $rows) {
			if (is_null($rows)) return;

			foreach ($rows as $data) {
				if (!Server::getInstance()->getWorldManager()->loadWorld($data["worldName"])) {
					new SubmitQuerySqlite("DELETE FROM factions_homes WHERE worldName = '" . $data["worldName"] . "';");
					continue;
				}

				if (!isset(self::$homes[$data["faction"]])) self::$homes[$data["faction"]] = [];
				self::$homes[$data["faction"]][] = new FHome($data["name"], $data["x"], $data["y"], $data["z"], $data["worldName"]);
			}
		});
	}

	/**
	 * @param HiPlayer $player
	 * @param string|null $factionName
	 * @param string|null $factionRank
	 */
	public static function initPlayer(HiPlayer $player, ?string $factionName, ?string $factionRank): void {
		if (!$factionRank || !$factionName) return;

		self::factionExists($factionName)->onCompletion(
			function (bool $exist) use ($player, $factionName, $factionRank) {
				if ($exist) {
					$player->setFactionName($factionName);
					$player->setFactionRank($factionRank);
					RankAPI::updatePlayerNametag($player);
					return;
				}

				new SubmitQueryMysql("UPDATE players SET faction_name=NULL, faction_rank=NULL WHERE xuid LIKE '" . $player->getXuid() . "';");
			}, fn() => null);
	}

	/**
	 * @return Promise<int>
	 */
	public static function getNumberOfFactions(): Promise {
		$promise = new PromiseResolver();
		new FindOneMysql("SELECT COUNT(*) AS count FROM factions;", function (array $result) use ($promise) {
			$promise->resolve((int)$result["count"]);
		});
		return $promise->getPromise();
	}

	/**
	 * @param int $page
	 * @return Promise
	 */
	public static function getTopFactionPerPage(int $page): Promise {
		$promise = new PromiseResolver();
		$page = ($page - 1) * FTopCommand::RECORD_PER_PAGE;
		$page = $page < 0 ? 0 : $page;
		new FindManyMysql("SELECT * FROM factions ORDER BY power DESC LIMIT " . $page . ", 10;", function (array $result) use ($promise) {
			$promise->resolve($result);
		});
		return $promise->getPromise();
	}

	/**
	 * @param HiPlayer $player
	 * @param string|null $factionName
	 * @param string|null $factionRank
	 */
	public static function updatePlayerFaction(HiPlayer $player, ?string $factionName, ?string $factionRank): void {
		$player->setFactionName($factionName);
		$player->setFactionRank($factionRank);
		RankAPI::updatePlayerNametag($player);
		new SubmitQueryMysql("UPDATE players SET faction_name='" . $factionName . "', faction_rank='" . $factionRank . "' WHERE xuid LIKE '" . $player->getXuid() . "';");
	}

	public static function updatePlayerFactionByXuid(string $xuid, ?string $factionName, ?string $factionRank): void {
		new SubmitQueryMysql("UPDATE players SET faction_name='" . $factionName . "', faction_rank='" . $factionRank . "' WHERE xuid LIKE '" . $xuid . "';");
	}

	/**
	 * @param string $factionName
	 * @param string $username
	 */
	public static function removePlayerFromFaction(string $factionName, string $username): void {
		self::getFactionMembers($factionName)->onCompletion(function (?array $members) use ($username) {
			$members = $members ?? [];
			foreach ($members as $member) {
				if ($member["username"] === $username) {
					unset($members[array_search($member, $members, true)]);
					$list = array_map(function (array $member) {
						return $member["username"];
					}, $members);
					new SubmitQueryMysql("UPDATE factions SET members='" . self::arrayToString($list) . "';");
					return;
				}
			}
		}, fn() => null);
	}

	/**
	 * @param HiPlayer $player
	 * @param string $factionName
	 */
	public static function createFaction(HiPlayer $player, string $factionName): void {
		self::factionExists($factionName)->onCompletion(function ($exist) use ($player, $factionName) {
			if ($exist) {
				$player->sendTranslateMessage("FACTION_ALREADY_EXIST", ["name" => $factionName]);
				return;
			}

			$factionName = Format::clean($factionName);
			if (strlen($factionName) === 0) {
				$player->sendTranslateMessage("FACTION_NAME_INVALID");
				return;
			}

			$members = self::arrayToString([$player->getName()]);
			new SubmitQueryMysql("INSERT INTO factions VALUES ('" . $factionName . "', '" . $members . "', NULL,'" . self::DEFAULT_POWER . "', 0, 0, NULL, '" . self::MAX_PLAYERS . "', '" . self::MAX_HOME . "','" . self::MAX_CLAIMS . "', '" . date("Y-m-d H:i:s") . "');");

			$player->sendTranslateMessage("FACTION_CREATED", ["name" => $factionName]);
			$player->setFactionName($factionName);
			$player->setFactionRank(self::RANK_LEADER);
			RankAPI::updatePlayerNametag($player);

			new SubmitQueryMysql("UPDATE players SET faction_name='" . $factionName . "', faction_rank='" . self::RANK_LEADER . "' WHERE xuid LIKE '" . $player->getXuid() . "';");
		}, fn() => null);
	}

	/**
	 * @param string $factionName
	 */
	public static function deleteFaction(string $factionName): void {
		new SubmitQueryMysql("DELETE FROM factions WHERE name LIKE '" . $factionName . "';");
		new SubmitQueryMysql("UPDATE players SET faction_name=NULL, faction_rank=NULL WHERE faction_name LIKE '" . $factionName . "';");
	}

	/**
	 * @param string $factionName
	 * @return Promise<bool>
	 */
	public static function factionExists(string $factionName): Promise {
		$promise = new PromiseResolver();

		new FindOneMysql("SELECT * FROM factions WHERE name LIKE '$factionName';", function (?array $result) use ($promise): void {
			$promise->resolve(!empty($result));
		});

		return $promise->getPromise();
	}

	/**
	 * @param string $factionName
	 * @return Promise
	 */
	public static function getFaction(string $factionName): Promise {
		$promise = new PromiseResolver();

		new FindOneMysql("SELECT * FROM factions WHERE name LIKE '$factionName';", function (?array $result) use ($promise): void {
			$promise->resolve($result);
		});

		return $promise->getPromise();
	}

	/**
	 * @param string $factionName
	 * @return Promise
	 */
	public static function getFactionMembers(string $factionName): Promise {
		$promise = new PromiseResolver();

		new FindManyMysql("SELECT username, faction_rank FROM players WHERE faction_name LIKE '$factionName';", function (array $results) use ($promise): void {
			$promise->resolve($results);
		});

		return $promise->getPromise();
	}

	/**
	 * @param HiPlayer $player
	 */
	public static function leaveFaction(HiPlayer $player): void {
		$factionName = $player->getFactionName();
		self::getFaction($factionName)->onCompletion(function (?array $faction) use ($player, $factionName) {
			if ($faction) {
				$members = self::stringToArray($faction["members"]);
				unset($members[array_search($player->getName(), $members, true)]);
				$members = self::arrayToString($members);
				new SubmitQueryMysql("UPDATE factions SET members='" . $members . "' WHERE name LIKE '" . $factionName . "';");
			}
		}, fn() => null);
		self::updatePlayerFaction($player, null, null);
	}

	/**
	 * @param HiPlayer $player
	 * @param string $targetName
	 */
	public static function sendInvitation(HiPlayer $player, string $targetName): void {
		$target = Server::getInstance()->getPlayerByPrefix($targetName);
		if (!$target instanceof HiPlayer) {
			$player->sendTranslateMessage("BASIC_EXCEPTION_PLAYER_NOT_CONNECTED", ["player" => $targetName]);
			return;
		}

		if ($target->getFactionName() !== null) {
			$player->sendTranslateMessage("FACTION_TARGET_ALREADY_IN_FACTION", ["player" => $target->getName()]);
			return;
		}

		self::$invitations[$target->getXuid()] = ["faction" => $player->getFactionName(), "sender" => $player->getName(), "timeout" => time() + self::INVITATION_TIMEOUT];
		$target->sendTranslateMessage("FACTION_INVITATION_RECEIVE", ["faction" => $player->getFactionName()]);
		$player->sendTranslateMessage("FACTION_INVITATION_SENT", ["player" => $target->getName()]);
	}

	/**
	 * @param HiPlayer $player
	 * @param array $faction
	 */
	public static function acceptInvitation(HiPlayer $player, array $faction): void {
		$members = self::stringToArray($faction["members"]);
		foreach ($members as $member) {
			$target = Server::getInstance()->getPlayerByPrefix($member);
			if (!$target instanceof HiPlayer) return;
			$target->sendTranslateMessage("FACTION_PLAYER_JOIN", ["player" => $player->getName()]);
		}

		$player->sendTranslateMessage("FACTION_INVITATION_ACCEPTED", ["faction" => $faction["name"]]);
		self::updatePlayerFaction($player, $faction["name"], self::RANK_MEMBER);
		$members[] = $player->getName();
		new SubmitQueryMysql("UPDATE factions SET members='" . self::arrayToString($members) . "' WHERE name LIKE '" . $faction["name"] . "';");
		self::clearPlayerInvitation($player);
	}

	/**
	 * @param HiPlayer $player
	 */
	public static function denyInvitation(HiPlayer $player): void {
		$invitation = self::$invitations[$player->getXuid()];
		if ($invitation) {
			/** @var HiPlayer $sender */
			$sender = Server::getInstance()->getPlayerByPrefix($invitation["sender"]);
			$sender?->sendTranslateMessage("FACTION_PLAYER_INVITATION_DENIED", ["player" => $player->getName()]);
		}

		$player->sendTranslateMessage("FACTION_INVITATION_DENIED", ["faction" => $invitation["faction"]]);
		self::clearPlayerInvitation($player);
	}

	/**
	 * @param HiPlayer $player
	 * @return array|null
	 */
	public static function getPlayerInvitation(HiPlayer $player): ?array {
		return self::$invitations[$player->getXuid()] ?? null;
	}

	/**
	 * @param HiPlayer $player
	 */
	public static function clearPlayerInvitation(HiPlayer $player): void {
		unset(self::$invitations[$player->getXuid()]);
	}

	/**
	 * @param HiPlayer $player
	 * @param int $chunkX
	 * @param int $chunkZ
	 */
	public static function addClaim(HiPlayer $player, int $chunkX, int $chunkZ): void {
		self::$claims[] = [
			"world" => $player->getWorld()->getDisplayName(),
			"chunkX" => $chunkX,
			"chunkZ" => $chunkZ,
			"factionName" => $player->getFactionName()
		];

		new SubmitQuerySqlite("INSERT INTO factions_claims VALUES (NULL, '" . $player->getFactionName() . "', '" . $chunkX . "', '" . $chunkZ . "', '" . $player->getWorld()->getDisplayName() . "');");
	}

	/**
	 * @param HiPlayer $player
	 * @param int $chunkX
	 * @param int $chunkZ
	 */
	public static function removeClaim(HiPlayer $player, int $chunkX, int $chunkZ): void {
		foreach (self::$claims as $key => $claim) {
			if ($claim["chunkX"] === $chunkX && $claim["chunkZ"] === $chunkZ && $claim["factionName"] === $player->getFactionName()) {
				unset(self::$claims[$key]);
				break;
			}
		}
		new SubmitQuerySqlite("DELETE FROM factions_claims WHERE chunkX='" . $chunkX . "' AND chunkZ='" . $chunkZ . "' AND faction='" . $player->getFactionName() . "';");
	}

	/**
	 * @param string $worldName
	 * @param int $chunkX
	 * @param int $chunkZ
	 * @return array|null
	 */
	public static function getClaim(string $worldName, int $chunkX, int $chunkZ): ?array {
		foreach (self::$claims as $claim) {
			if ($claim["world"] === $worldName && $claim["chunkX"] === $chunkX && $claim["chunkZ"] === $chunkZ) {
				return $claim;
			}
		}
		return null;
	}

	/**
	 * @param string $factionName
	 * @return array
	 */
	public static function getFactionClaims(string $factionName): array {
		$claims = [];
		foreach (self::$claims as $claim) {
			if ($claim["factionName"] === $factionName) $claims[] = $claim;
		}
		return $claims;
	}

	/**
	 * @param HiPlayer $player
	 * @param string $mode
	 */
	public static function updateChat(HiPlayer $player, string $mode): void {
		$mode = strtolower($mode);
		if ($mode === "global" && isset(self::$chats[$player->getXuid()])) {
			unset(self::$chats[$player->getXuid()]);
			return;
		}

		self::$chats[$player->getXuid()] = $mode;
	}

	/**
	 * @param string $faction
	 * @param string $home
	 * @return FHome|null
	 */
	public static function getHome(string $faction, string $home): ?FHome {
		$home = strtolower($home);
		if (!isset(self::$homes[$faction])) return null;
		foreach (self::$homes[$faction] as $fhome) {
			if ($fhome->getName() === $home) return $fhome;
		}
		return null;
	}

	/**
	 * @param string $faction
	 * @return array|FHome[]
	 */
	public static function getHomes(string $faction): array {
		if (!isset(self::$homes[$faction])) return [];
		return self::$homes[$faction];
	}

	/**
	 * @param string $faction
	 * @param string $home
	 * @param Position $position
	 */
	public static function setHome(string $faction, string $home, Position $position): void {
		if (!isset(self::$homes[$faction])) self::$homes[$faction] = [];
		self::$homes[$faction][] = new FHome($home, $position->getX(), $position->getY(), $position->getZ(), $position->getWorld()->getDisplayName());
		new SubmitQuerySqlite("INSERT INTO factions_homes VALUES (NULL, '" . $faction . "', '" . $home . "', '" . $position->getX() . "', '" . $position->getY() . "', '" . $position->getZ() . "', '" . $position->getWorld()->getDisplayName() . "');");
	}

	/**
	 * @param string $faction
	 * @param string $home
	 */
	public static function deleteHome(string $faction, string $home): void {
		if (!isset(self::$homes[$faction])) return;

		foreach (self::$homes[$faction] as $key => $fHome) {
			if (strtolower($fHome->getName()) === strtolower($home)) {
				unset(self::$homes[$faction][$key]);
				break;
			}
		}
		new SubmitQuerySqlite("DELETE FROM factions_homes WHERE faction='" . $faction . "' AND name='" . $home . "';");
	}


	public static function sendFactionMessage(HiPlayer $sender, string $message): void
    {
        self::getFactionMembers($sender->getFactionName())->onCompletion(function (?array $players) use ($sender, $message) {
            $players = $players ?? [];
            foreach ($players as $player) {
                $member = Server::getInstance()->getPlayerByPrefix($player['username']);
                if (!$member) continue;
                $member->sendMessage($message);
            }
        }, fn() => null);
	}

	public static function sendAlliesMessage(HiPlayer $sender, array $allies, string $message): void {
        //todo ally system
        self::sendFactionMessage($sender, $message);

		//Endpoint::getInstance()->send()->toServerType(HiroCoreMain::getInstance()->getType(), RequestIds::SEND_MESSAGE_TO_ALLIES, [
		//	"message" => $message,
		//	"faction" => $faction,
		//	"allies" => $allies
		//]);
	}

	/**
	 * @param string $rank
	 * @return string
	 */
	public static function rankToStars(string $rank): string {
		return match ($rank) {
			self::RANK_LEADER => "**",
			self::RANK_OFFICER => "*",
			default => "",
		};
	}

	/**
	 * @param array $members
	 * @return string
	 */
	public static function arrayToString(array $members): string {
		return implode(",", $members);
	}

	/**
	 * @param string $members
	 * @return array
	 */
	public static function stringToArray(string $members): array {
		return explode(",", $members);
	}
}