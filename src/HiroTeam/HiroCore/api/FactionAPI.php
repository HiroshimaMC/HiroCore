<?php

namespace HiroTeam\HiroCore\api;

use HiroTeam\HiroCore\Loader;
use pocketmine\world\Position;
use pocketmine\promise\{Promise, PromiseResolver};
use pocketmine\Server;
use HiroTeam\HiroCore\commands\faction\subcommands\FTopCommand;
use HiroTeam\HiroCore\player\instances\faction\FHome;
use HiroTeam\HiroCore\player\HiPlayer;
use HiroTeam\HiroCore\utils\Format;

class FactionAPI {

	public const DEFAULT_POWER = 1000;
	public const MAX_PLAYERS = 5;
	public const MAX_HOME = 1;
	public const MAX_CLAIMS = 1;
	public const MAX_ALLIES = 3;

	public const RANK_MEMBER = "MEMBER";
	public const RANK_OFFICER = "OFFICER";
	public const RANK_LEADER = "LEADER";

	public const INVITATION_TIMEOUT = 30;

	/** @var array<string, FHome[]> */
	private static array $homes = [];

    private static array $allies = [];

	private static array $invitations = [];

	private static array $allyRequest = [];

	public static array $chats = [];

	private static array $claims = [];

	public static array $border = [];

	public static array $border_colors = ["Wilderness" => [255, 0, 180], "Own-Faction" => [0, 255, 0], "Allies" => [255, 255, 0], "Enemies" => [255, 0, 0]];

	public static function init(): void {
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeSelect('faction.claim.getAll', ['serverName' => Loader::SERVER_NAME], function (array $results) {
            foreach ($results as $claim) self::$claims[] = [
                "world" => $claim["world"],
                "chunkX" => $claim["chunkX"],
                "chunkZ" => $claim["chunkZ"],
                "factionName" => $claim["faction"],
            ];
        });
        $mysql->executeSelect('faction.home.getAll', ['serverName' => Loader::SERVER_NAME], function (array $results) {
            foreach ($results as $data) {
                if (!Server::getInstance()->getWorldManager()->loadWorld($data["worldName"])) {
                    //new SubmitQuerySqlite("DELETE FROM factions_homes WHERE worldName = '" . $data["worldName"] . "';");
                    continue;
                }

                if (!isset(self::$homes[$data["faction"]])) self::$homes[$data["faction"]] = [];
                self::$homes[$data["faction"]][] = new FHome($data["name"], $data["x"], $data["y"], $data["z"], $data["worldName"]);
            }
        });

        $mysql->executeSelect('faction.ally.getAll', [], function(array $results){
            self::$allies = $results;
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
			}, fn() => null);
	}

	/**
	 * @return Promise<int>
	 */
	public static function getNumberOfFactions(): Promise {
		$promise = new PromiseResolver();
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeSelect('faction.count', [], function (array $rows) use ($promise){
            $promise->resolve((int)$rows[0]["count"]);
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
		$page = max($page, 0);

        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeSelect('faction.get.topList', ['page' => $page], function (array $rows) use ($promise){
            $promise->resolve($rows);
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
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeGeneric('player.faction.update', [
            'factionName' => $factionName,
            'factionRank' => $factionRank,
            'xuid' => $player->getXuid()
        ]);
	}

	public static function updatePlayerFactionByXuid(string $xuid, ?string $factionName, ?string $factionRank): void {
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeGeneric('player.faction.update', [
            'factionName' => $factionName,
            'factionRank' => $factionRank,
            'xuid' => $xuid
        ]);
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
            $mysql = Loader::getInstance()->getMysql();
            $mysql->executeInsert('faction.add', [
                'name' => $factionName,
                'power' => self::DEFAULT_POWER,
                'maxAllies' => self::MAX_ALLIES,
                'maxPlayers' => self::MAX_PLAYERS,
                'maxHomes' => self::MAX_HOME,
                'maxClaims' => self::MAX_CLAIMS
            ], function () use ($mysql, $player, $factionName){
                $mysql->executeGeneric('player.faction.update', [
                    'xuid' => $player->getXuid(),
                    'factionName' => $factionName,
                    'factionRank' => self::RANK_LEADER
                ]);
                $player->sendTranslateMessage("FACTION_CREATED", ["name" => $factionName]);
                $player->setFactionName($factionName);
                $player->setFactionRank(self::RANK_LEADER);
                RankAPI::updatePlayerNametag($player);
            });
		}, fn() => null);
	}

	/**
	 * @param string $factionName
	 */
	public static function deleteFaction(string $factionName): void {
        foreach (self::$allies as $index => $ally){
            if (in_array($factionName, [$ally['faction1'], $ally['faction2']])){
                unset(self::$allies[$index]);
            }
        }
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeGeneric('faction.delete', ['factionName' => $factionName]);
        $mysql->executeGeneric('player.faction.delete');
	}

	/**
	 * @param string $factionName
	 * @return Promise<bool>
	 */
	public static function factionExists(string $factionName): Promise {
		$promise = new PromiseResolver();
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeSelect('faction.getByName', ['factionName' => $factionName], function (array $rows) use ($promise){
            $promise->resolve(!empty($rows));
        });
		return $promise->getPromise();
	}

	/**
	 * @param string $factionName
	 * @return Promise
	 */
	public static function getFaction(string $factionName): Promise {
		$promise = new PromiseResolver();
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeSelect('faction.getByName', ['factionName' => $factionName], function (array $rows) use ($promise){
            $promise->resolve($rows ? $rows[0] : null);
        });
		return $promise->getPromise();
	}

	/**
	 * @param string $factionName
	 * @return Promise
	 */
	public static function getFactionMembers(string $factionName): Promise {

        $mysql = Loader::getInstance()->getMysql();
        $promise = new PromiseResolver();
        $mysql->executeSelect('faction.get.factionMembers', ['factionName' => $factionName], function(array $rows) use ($promise) {
            $promise->resolve($rows);
        });
		return $promise->getPromise();
	}

	/**
	 * @param HiPlayer $player
	 */
	public static function leaveFaction(HiPlayer $player): void {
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
        $factionMembersPromise = self::getFactionMembers($faction['name']);
        $factionMembersPromise->onCompletion(function (array $results) use ($player, $faction) {
            foreach ($results as $member) {
                $target = Server::getInstance()->getPlayerByPrefix($member['username']);
                if (!$target instanceof HiPlayer) return;
                $target->sendTranslateMessage("FACTION_PLAYER_JOIN", ["player" => $player->getName()]);
            }
            $player->sendTranslateMessage("FACTION_INVITATION_ACCEPTED", ["faction" => $faction["name"]]);
            self::updatePlayerFaction($player, $faction["name"], self::RANK_MEMBER);
            self::clearPlayerInvitation($player);
        }, fn() => null);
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
			"world" => $player->getWorld()->getFolderName(),
			"chunkX" => $chunkX,
			"chunkZ" => $chunkZ,
			"factionName" => $player->getFactionName()
		];
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeGeneric('faction.claim.add', [
            'serverName' => Loader::SERVER_NAME,
            'faction' => $player->getFactionName(),
            'worldName' => $player->getWorld()->getFolderName(),
            'chunkX' => $chunkX,
            'chunkZ' => $chunkZ
            ]);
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
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeGeneric('faction.claim.del', [
            'serverName' => Loader::SERVER_NAME,
            'faction' => $player->getFactionName(),
            'chunkX' => $chunkX,
            'chunkZ' => $chunkZ
        ]);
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

    public static function isPlayerClaimFromPosition(HiPlayer $player, Position $position): bool{
        $chunkX = floor($position->getX() / 16);
        $chunkZ = floor($position->getZ() / 16);
        $targetClaim = self::getClaim($position->getWorld()->getFolderName(), $chunkX, $chunkZ);
        if ($targetClaim && $targetClaim['factionName'] !== $player->getFactionName()){
            return false;
        }
        return true;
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
		self::$homes[$faction][] = new FHome($home, $position->getX(), $position->getY(), $position->getZ(), $position->getWorld()->getFolderName());
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeGeneric('faction.home.add', [
            'serverName' => Loader::SERVER_NAME,
            'factionName' => $faction,
            'name' => $home,
            'worldName' => $position->getWorld()->getFolderName(),
            'x' => $position->getX(),
            'y' => $position->getY(),
            'z' => $position->getZ(),
        ]);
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
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeGeneric('faction.home.del', [
            'serverName' => Loader::SERVER_NAME,
            'faction' => $faction,
            'home' => $home
        ]);
	}


	public static function sendFactionMessage(HiPlayer $sender, string $message , $allyChat = false): void
    {
        if (!$allyChat){
            $message = TranslateAPI::getTranslation($sender->getLang(), 'FACTION_CHAT_PREFIX') . ' ' . $message;
        }
        self::getFactionMembers($sender->getFactionName())->onCompletion(function (?array $players) use ($sender, $message) {
            $players = $players ?? [];
            foreach ($players as $player) {
                $member = Server::getInstance()->getPlayerByPrefix($player['username']);
                if (!$member) continue;
                $member->sendMessage($message);
            }
        }, fn() => null);
	}

	public static function sendAlliesMessage(HiPlayer $sender, string $message): void {
        $message = TranslateAPI::getTranslation($sender->getLang(), 'FACTION_ALLY_PREFIX') . ' ' . $message;
        self::sendFactionMessage($sender, $message, true);
        $senderFaction = $sender->getFactionName();
        foreach (self::$allies as $ally){
            if (in_array($senderFaction, [$ally['faction1'], $ally['faction2']])){
                $targetFaction = $ally['faction1'] === $senderFaction ? $ally['faction2'] : $ally['faction1'];
                self::getFactionMembers($targetFaction)->onCompletion(function ($members) use ($message){
                    foreach ($members as $member) {
                        $target = Server::getInstance()->getPlayerByPrefix($member['username']);
                        if (!$target instanceof HiPlayer) return;
                        $target->sendMessage($message);
                    }
                }, fn() => null);
            }
        }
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

    public static function sendAllyRequest(HiPlayer $player, HiPlayer $target){
        self::$allyRequest[$target->getName()] = [
            'senderFaction' => $player->getFactionName(),
            'timeout' => time() + self::INVITATION_TIMEOUT
        ];
    }

    public static function acceptAllyRequest(HiPlayer $player): bool{
        $playerName = $player->getName();
        if (!isset(self::$allyRequest[$playerName])) return false;
        $request = self::$allyRequest[$playerName];
        if ($request['timeout'] < time()) {
            unset(self::$allyRequest[$playerName]);
            return false;
        }
        $mysql = Loader::getInstance()->getMysql();
        $newAlly = [
            'faction1' => $player->getFactionName(),
            'faction2' => $request['senderFaction'],
        ];
        $mysql->executeGeneric('faction.ally.add', $newAlly);
        self::$allies[] = $newAlly;
        self::getFactionMembers($newAlly['faction1'])->onCompletion(function($members) use ($newAlly){
            foreach ($members as $member) {
                $target = Server::getInstance()->getPlayerByPrefix($member['username']);
                if (!$target instanceof HiPlayer) return;
                $target->sendTranslateMessage("FACTION_ALLY_IS_CREATE", ["faction" => $newAlly['faction2']]);
            }
        }, fn() => null);
        self::getFactionMembers($newAlly['faction2'])->onCompletion(function($members) use ($newAlly){
            foreach ($members as $member) {
                $target = Server::getInstance()->getPlayerByPrefix($member['username']);
                if (!$target instanceof HiPlayer) return;
                $target->sendTranslateMessage("FACTION_ALLY_IS_CREATE", ["faction" => $newAlly['faction1']]);
            }
        }, fn() => null);
        return true;
    }

    public static function denyAllyRequest(HiPlayer $player){
        unset(self::$allyRequest[$player->getName()]);
    }

    public static function removeAlly(HiPlayer $player, string $targetFaction): bool{
        $senderFaction = $player->getFactionName();
        foreach (self::$allies as $index => $ally){
            $factions = [$ally['faction1'], $ally['faction2']];
            if (in_array($senderFaction, $factions) && in_array($targetFaction, $factions)){
                $mysql = Loader::getInstance()->getMysql();
                $mysql->executeGeneric('faction.ally.del', $ally);
                self::getFactionMembers($ally['faction1'])->onCompletion(function($members) use ($ally){
                    foreach ($members as $member) {
                        $target = Server::getInstance()->getPlayerByPrefix($member['username']);
                        if (!$target instanceof HiPlayer) return;
                        $target->sendTranslateMessage("FACTION_ALLY_IS_DEL", ["faction" => $ally['faction2']]);
                    }
                }, fn() => null);
                self::getFactionMembers($ally['faction2'])->onCompletion(function($members) use ($ally){
                    foreach ($members as $member) {
                        $target = Server::getInstance()->getPlayerByPrefix($member['username']);
                        if (!$target instanceof HiPlayer) return;
                        $target->sendTranslateMessage("FACTION_ALLY_IS_DEL", ["faction" => $ally['faction1']]);
                    }
                }, fn() => null);
                unset(self::$allies[$index]);
                return true;
            }
        }
        return false;
    }

    public static function isAlly(string $faction1, string $faction2){
        foreach (self::$allies as $ally){
            $factions = [$ally['faction1'], $ally['faction2']];
            if (in_array($faction1, $factions) && in_array($faction2, $factions)){
                return true;
            }
        }
        return false;
    }

    public static function getFactionAlly(string $faction): array
    {
        $allies = [];
        foreach (self::$allies as $ally){
            $factions = [$ally['faction1'], $ally['faction2']];
            if (in_array($faction, $factions)){
                $allies[] = $faction === $factions['faction1'] ? $factions['faction2'] : $factions['faction1'];
            }
        }
        return $allies;
    }

    public static function setDescription(string $factionName, string $description){
        $mysql = Loader::getInstance()->getMysql();
        $mysql->executeGeneric('faction.description', [
            'factionName' => $factionName,
            'description' => $description
        ]);
    }

}