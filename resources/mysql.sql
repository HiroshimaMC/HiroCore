-- #!mysql
-- #{ init
    -- #{ factions
CREATE TABLE  IF NOT EXISTS factions
(
    name        VARCHAR(255) PRIMARY KEY,
    description TEXT DEFAULT NULL,
    power       INTEGER,
    kills       INTEGER DEFAULT 0,
    deaths      INTEGER DEFAULT 0,
    maxAllies  INTEGER,
    maxPlayers INTEGER,
    maxHomes   INTEGER,
    maxClaims  INTEGER,
    createdAt   DATETIME DEFAULT CURRENT_TIMESTAMP
);
    -- #}
    -- #{ allies
CREATE TABLE IF NOT EXISTS allies
(
    id       INT AUTO_INCREMENT,
    faction1 VARCHAR(255) NOT NULL,
    faction2 VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (faction1) REFERENCES factions (name) ON DELETE CASCADE,
    FOREIGN KEY (faction2) REFERENCES factions (name) ON DELETE CASCADE
);
    -- #}
    -- #{ players
CREATE TABLE IF NOT EXISTS players
(
    xuid             VARCHAR(255) NOT NULL PRIMARY KEY,
    uuid             VARCHAR(255),
    username         VARCHAR(255),
    lang             VARCHAR(10),
    money            BIGINT DEFAULT 1000,
    kills            INTEGER DEFAULT 0,
    deaths           INTEGER DEFAULT 0,
    `rank`           VARCHAR(255),
    factionName     VARCHAR(255) DEFAULT NULL,
    factionRank     VARCHAR(30)  DEFAULT NULL,
    inventory        TEXT DEFAULT NULL,
    armorInventory   TEXT DEFAULT NULL,
    ecInventory      TEXT DEFAULT NULL,
    offHandInventory TEXT DEFAULT NULL,
    kitCooldown      INTEGER DEFAULT 0,
    createdAt        DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (factionName) REFERENCES factions (name) ON DELETE SET NULL
);
    -- #}
    -- #{ players.ip
CREATE TABLE IF NOT EXISTS ip (
    id INTEGER PRIMARY KEY AUTO_INCREMENT,
    xuid VARCHAR(255) NOT NULL,
    ip VARCHAR(255),
    FOREIGN KEY (xuid) REFERENCES players(xuid),
    CONSTRAINT playerUniqueIp UNIQUE (xuid, ip)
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
INSERT INTO factions (name, power, maxAllies, maxPlayers, maxHomes, maxClaims)
VALUES (:name, :power, :maxAllies, :maxPlayers, :maxHomes, :maxClaims);
    -- #}
    -- #{   delete
    -- #    :factionName string
DELETE FROM factions WHERE name LIKE :factionName;
    -- #}
    -- #{   get.factionMembers
    -- #    :factionName string
SELECT username, factionRank
FROM players
WHERE players.factionName LIKE :factionName;
    -- #}

    -- #{   get.topList
    -- #    :page int
SELECT f.*, GROUP_CONCAT(p.username SEPARATOR ', ') AS members
FROM factions f
JOIN players p ON f.name = p.factionName
GROUP BY f.name
LIMIT :page, 10;
    -- #}
    -- #{   getByName
    -- #    :factionName string
SELECT *
FROM factions
WHERE name LIKE :factionName;
    -- #}
    -- #{   count
SELECT COUNT(*) AS count FROM factions;
    -- #}
-- #}

-- #{   player
    -- #{   add
    -- #    :xuid string
    -- #    :uuid string
    -- #    :username string
    -- #    :lang string
    -- #    :playerRank string
INSERT INTO players (xuid, uuid, username, lang, `rank`)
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
UPDATE players SET
                   lang = :lang,
                   money = :money,
                   kills = :kills,
                   deaths = :deaths,
                   factionName = :factionName,
                   factionRank = :factionRank,
                   inventory = :inventory,
                   armorInventory = :armorInventory,
                   ecInventory = :ecInventory,
                   offHandInventory = :offHandInventory
WHERE xuid LIKE :xuid;
    -- #}

    -- #{   addIp
    -- #    :xuid string
    -- #    :ip string
INSERT INTO ip VALUE (null, :xuid, :ip) ;
    -- #}
    -- #{   getByXuid
    -- #    :xuid string
SELECT * FROM players WHERE xuid LIKE :xuid;
    -- #}
    -- #{   faction.update
    -- #    :factionName ?string
    -- #    :factionRank ?string
    -- #    :xuid string
UPDATE players SET factionName = :factionName, factionRank = :factionRank WHERE xuid LIKE :xuid;
    -- #}
    -- #{   faction.delete
UPDATE players SET factionName=NULL, factionRank=NULL WHERE factionName IS NULL;
    -- #}
    -- #{   money.update
    -- #    :money int
    -- #    :xuid string
UPDATE players SET money=:money WHERE xuid LIKE :xuid;
    -- #}
    -- #{   rank.update
    -- #    :xuid string
    -- #    :playerRank ?string
UPDATE players SET `rank` = :playerRank WHERE xuid = :xuid;
    -- #}
    -- #{   kit.cooldown.update
    -- #    :xuid string
    -- #    :cooldown int
UPDATE players SET kitCooldown = :cooldown WHERE xuid LIKE :xuid;
    -- #}
-- #}