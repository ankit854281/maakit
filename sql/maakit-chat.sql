-- Isolated guest chat. Run once before exposing chat.php.
CREATE TABLE IF NOT EXISTS mkchat_people (
 id CHAR(32) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
 name VARCHAR(50) NOT NULL,
 origin CHAR(64) CHARACTER SET ascii NOT NULL,
 seen DATETIME NOT NULL,
 INDEX(seen), INDEX(origin,seen)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS mkchat_rooms (
 id CHAR(32) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
 a CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
 b CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
 accepted TINYINT NOT NULL DEFAULT 0,
 touched DATETIME NOT NULL,
 FOREIGN KEY(a) REFERENCES mkchat_people(id) ON DELETE CASCADE,
 FOREIGN KEY(b) REFERENCES mkchat_people(id) ON DELETE CASCADE,
 INDEX(touched)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS mkchat_messages (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 room CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
 sender CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
 body VARCHAR(1000) NOT NULL,
 created DATETIME NOT NULL,
 FOREIGN KEY(room) REFERENCES mkchat_rooms(id) ON DELETE CASCADE,
 INDEX(room,id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS mkchat_blocks (
 owner CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
 peer CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
 PRIMARY KEY(owner,peer),
 FOREIGN KEY(owner) REFERENCES mkchat_people(id) ON DELETE CASCADE,
 FOREIGN KEY(peer) REFERENCES mkchat_people(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- V4 optional, ephemeral room metadata. Safe to apply to an existing installation.
CREATE TABLE IF NOT EXISTS mkchat_state (
 room CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
 person CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
 delivered BIGINT UNSIGNED NOT NULL DEFAULT 0,
 read_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
 typing_until DATETIME NULL,
 PRIMARY KEY(room,person),
 FOREIGN KEY(room) REFERENCES mkchat_rooms(id) ON DELETE CASCADE,
 FOREIGN KEY(person) REFERENCES mkchat_people(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS mkchat_reactions (
 message_id BIGINT UNSIGNED NOT NULL,
 person CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
 emoji VARCHAR(16) NOT NULL,
 PRIMARY KEY(message_id,person),
 FOREIGN KEY(message_id) REFERENCES mkchat_messages(id) ON DELETE CASCADE,
 FOREIGN KEY(person) REFERENCES mkchat_people(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
