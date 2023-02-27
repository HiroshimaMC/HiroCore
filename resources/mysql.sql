-- #!mysql
-- #{ init
    -- #{ faction
CREATE TABLE IF NOT EXISTS faction
(
    name        VARCHAR(255) PRIMARY KEY,
    description TEXT     DEFAULT NULL,
    power       INTEGER,
    kills       INTEGER  DEFAULT 0,
    deaths      INTEGER  DEFAULT 0,
    maxAllies   INTEGER,
    maxPlayers  INTEGER,
    maxHomes    INTEGER,
    maxClaims   INTEGER,
    createdAt   DATETIME DEFAULT CURRENT_TIMESTAMP
);
    -- #}
    -- #{ faction.ally
CREATE TABLE IF NOT EXISTS ally
(
    id       INT AUTO_INCREMENT,
    faction1 VARCHAR(255) NOT NULL,
    faction2 VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (faction1) REFERENCES faction (name) ON DELETE CASCADE,
    FOREIGN KEY (faction2) REFERENCES faction (name) ON DELETE CASCADE,
    CONSTRAINT allyUniqFaction1  UNIQUE (faction1, faction2),
    CONSTRAINT allyUniqFaction2  UNIQUE (faction2, faction1)
);
    -- #}
    -- #{ faction.home
CREATE TABLE IF NOT EXISTS factionHome
(
    id         INTEGER PRIMARY KEY AUTO_INCREMENT,
    faction    VARCHAR(255),
    name       VARCHAR(255),
    x          DECIMAL(10, 2),
    y          DECIMAL(10, 2),
    z          DECIMAL(10, 2),
    worldName  VARCHAR(255),
    serverName VARCHAR(255),
    FOREIGN KEY (faction) REFERENCES faction (name) ON DELETE CASCADE,
    CONSTRAINT factionUniqueHomeName UNIQUE (faction, name)
);
    -- #}
    -- #{ faction.claim
CREATE TABLE IF NOT EXISTS factionClaim
(
    id         INTEGER PRIMARY KEY AUTO_INCREMENT,
    faction    VARCHAR(255),
    chunkX     INTEGER,
    chunkZ     INTEGER,
    world      VARCHAR(255),
    serverName VARCHAR(255),
    FOREIGN KEY (faction) REFERENCES faction (name) ON DELETE CASCADE,
    CONSTRAINT uniqueClaim UNIQUE (chunkX, chunkZ, serverName)
);
    -- #}
    -- #{ player
CREATE TABLE IF NOT EXISTS player
(
    xuid             VARCHAR(255) PRIMARY KEY,
    uuid             VARCHAR(255),
    username         VARCHAR(255),
    lang             VARCHAR(10),
    money            BIGINT       DEFAULT 1000,
    kills            INTEGER      DEFAULT 0,
    deaths           INTEGER      DEFAULT 0,
    `rank`           VARCHAR(255),
    factionName      VARCHAR(255) DEFAULT NULL,
    factionRank      VARCHAR(30)  DEFAULT NULL,
    inventory        TEXT         DEFAULT NULL,
    armorInventory   TEXT         DEFAULT NULL,
    ecInventory      TEXT         DEFAULT NULL,
    offHandInventory TEXT         DEFAULT NULL,
    kitCooldown      INTEGER      DEFAULT 0,
    createdAt        DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (factionName) REFERENCES faction (name) ON DELETE SET NULL
);
    -- #}
    -- #{ player.ip
CREATE TABLE IF NOT EXISTS ip
(
    id   INTEGER PRIMARY KEY AUTO_INCREMENT,
    xuid VARCHAR(255) NOT NULL,
    ip   VARCHAR(255),
    FOREIGN KEY (xuid) REFERENCES player (xuid),
    CONSTRAINT playerUniqueIp UNIQUE (xuid, ip)
);
    -- #}
    -- #{ player.home
CREATE TABLE IF NOT EXISTS home
(
    id         INTEGER PRIMARY KEY AUTO_INCREMENT,
    xuid       VARCHAR(255) NOT NULL,
    name       VARCHAR(255),
    x          DECIMAL(10, 2),
    y          DECIMAL(10, 2),
    z          DECIMAL(10, 2),
    worldName  VARCHAR(255),
    serverName VARCHAR(255),
    FOREIGN KEY (xuid) REFERENCES player (xuid),
    CONSTRAINT playerUniqueHomeName UNIQUE (xuid, name)
);
    -- #}
-- #}

-- #{   faction
    -- #{   add
    -- #    :name string
    -- #    :power int
    -- #    :maxAllies int
    -- #    :maxPlayers int
    -- #    :maxHomes int
    -- #    :maxClaims int
INSERT INTO faction (name, power, maxAllies, maxPlayers, maxHomes, maxClaims)
VALUES (:name, :power, :maxAllies, :maxPlayers, :maxHomes, :maxClaims);
    -- #}
    -- #{   delete
    -- #    :factionName string
DELETE FROM faction WHERE name LIKE :factionName;
    -- #}
    -- #{   get.factionMembers
    -- #    :factionName string
SELECT username, factionRank
FROM player
WHERE player.factionName LIKE :factionName;
    -- #}

    -- #{   get.topList
    -- #    :page int
SELECT f.*, GROUP_CONCAT(p.username SEPARATOR ', ') AS members
FROM faction f
         JOIN player p ON f.name = p.factionName
GROUP BY f.name
LIMIT :page, 10;
    -- #}
    -- #{   getByName
    -- #    :factionName string
SELECT *
FROM faction
WHERE name LIKE :factionName;
    -- #}
    -- #{   count
SELECT COUNT(*) AS count FROM faction;
    -- #}
    -- #{   description
    -- #    :description string
    -- #    :factionName string
UPDATE faction
SET description = :description
WHERE name = :factionName;
    -- #}
    -- #{   claim.getAll
    -- #    :serverName string
SELECT * FROM factionClaim WHERE serverName = :serverName;
    -- #}
    -- #{   claim.add
    -- #    :serverName string
    -- #    :faction string
    -- #    :worldName string
    -- #    :chunkX int
    -- #    :chunkZ int
INSERT INTO factionClaim
VALUES (NULL,
        :faction,
        :chunkX,
        :chunkZ,
        :worldName,
        :serverName);
    -- #}
    -- #{   claim.del
    -- #    :faction string
    -- #    :serverName string
    -- #    :chunkX int
    -- #    :chunkZ int
DELETE
FROM factionClaim
WHERE chunkX = :chunkX
  AND chunkZ = :chunkZ
  AND faction = :faction
  AND serverName = :serverName;
    -- #}
    -- #{   home.del
    -- #    :serverName string
    -- #    :faction string
    -- #    :home string
DELETE
FROM factionHome
WHERE faction = :faction
  AND name = :home
  AND serverName = :serverName;
    -- #}
    -- #{   home.add
    -- #    :serverName string
    -- #    :factionName string
    -- #    :name string
    -- #    :worldName string
    -- #    :x float
    -- #    :y float
    -- #    :z float
INSERT INTO factionHome
VALUES (NULL, :factionName, :name, :x, :y, :z, :worldName, :serverName);
    -- #}
    -- #{   home.getAll
    -- #    :serverName string
SELECT * FROM factionHome WHERE serverName = :serverName;
    -- #}
    -- #{   ally.getAll
SELECT faction1, faction2 FROM ally;
    -- #}
    -- #{   ally.add
    -- #    :faction1 string
    -- #    :faction2 string
INSERT INTO ally VALUES (NULL, :faction1, :faction2);
    -- #}
    -- #{   ally.del
    -- #    :faction1 string
    -- #    :faction2 string
DELETE FROM ally WHERE faction1 = :faction1 AND faction2 = :faction2;
    -- #}
-- #}

-- #{   player
    -- #{   add
    -- #    :xuid string
    -- #    :uuid string
    -- #    :username string
    -- #    :lang string
    -- #    :playerRank string
INSERT INTO player (xuid, uuid, username, lang, `rank`)
VALUES (:xuid, :uuid, :username, :lang, :playerRank);
    -- #}

    -- #{   save
    -- #    :xuid string
    -- #    :lang string
    -- #    :money int
    -- #    :kills int
    -- #    :deaths int
    -- #    :factionName ?string
    -- #    :factionRank ?string
    -- #    :inventory string
    -- #    :armorInventory string
    -- #    :ecInventory string
    -- #    :offHandInventory string
UPDATE player
SET lang             = :lang,
    money            = :money,
    kills            = :kills,
    deaths           = :deaths,
    factionName      = :factionName,
    factionRank      = :factionRank,
    inventory        = :inventory,
    armorInventory   = :armorInventory,
    ecInventory      = :ecInventory,
    offHandInventory = :offHandInventory
WHERE xuid LIKE :xuid;
    -- #}

    -- #{   addIp
    -- #    :xuid string
    -- #    :ip string
INSERT INTO ip VALUE (NULL, :xuid, :ip);
    -- #}
    -- #{   getByXuid
    -- #    :xuid string
SELECT *
FROM player
WHERE xuid LIKE :xuid;
    -- #}
    -- #{   faction.update
    -- #    :factionName ?string
    -- #    :factionRank ?string
    -- #    :xuid string
UPDATE player
SET factionName = :factionName,
    factionRank = :factionRank
WHERE xuid LIKE :xuid;
    -- #}
    -- #{   faction.delete
UPDATE player
SET factionName=NULL,
    factionRank=NULL
WHERE factionName IS NULL;
    -- #}
    -- #{   money.update
    -- #    :money int
    -- #    :xuid string
UPDATE player
SET money=:money
WHERE xuid LIKE :xuid;
    -- #}
    -- #{   rank.update
    -- #    :xuid string
    -- #    :playerRank ?string
UPDATE player
SET `rank` = :playerRank
WHERE xuid = :xuid;
    -- #}
    -- #{   kit.cooldown.update
    -- #    :xuid string
    -- #    :cooldown int
UPDATE player
SET kitCooldown = :cooldown
WHERE xuid LIKE :xuid;
    -- #}
    -- #{   home.get
    -- #    :homeName string
    -- #    :playerName string
SELECT h.id as id, name, x, y, z, worldName, serverName
FROM home h
         JOIN player p ON h.xuid = p.xuid
WHERE p.username LIKE :playerName
AND h.name LIKE :homeName;

    -- #}
    -- #{   home.getAllByPlayer
    -- #    :playerName string
SELECT h.id as id, name, x, y, z, worldName, serverName
FROM home h
         JOIN player p ON h.xuid = p.xuid
WHERE p.username LIKE :playerName;
    -- #}
    -- #{   home.del
    -- #    :playerName string
    -- #    :homeName string
    -- #    :serverName string
DELETE
FROM home h
WHERE h.xuid LIKE (SELECT p.xuid FROM player p WHERE p.username = :playerName)
  AND name LIKE :homeName
  AND serverName LIKE :serverName;
    -- #}
    -- #{   home.add
    -- #    :homeName string
    -- #    :serverName string
    -- #    :worldName string
    -- #    :xuid string
    -- #    :x float
    -- #    :y float
    -- #    :z float
INSERT INTO home
VALUES (NULL, :xuid, :homeName, :x, :y, :z, :worldName, :serverName);
    -- #}
-- #}